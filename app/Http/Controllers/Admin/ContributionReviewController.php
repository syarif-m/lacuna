<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contribution;
use App\Models\ContributionImage;
use App\Models\MysteryCase;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Models\Explanation;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class ContributionReviewController extends Controller
{
    /**
     * Display a pending Case submission.
     */
   
/**
 * Display a pending contribution for review.
 */
    public function show(int $contribution)
    {
        $submission = Contribution::with([
            'submitter',
            'caseData',
            'explanationData',
            'targetCase',
            'tags',
            'images',
            'sources',
        ])->findOrFail($contribution);

        abort_unless(
            $submission->current_status === 'PENDING',
            404
        );

        // Explanation submissions use a dedicated review page.
        if ($submission->contribution_type === 'EXPLANATION_CREATE') {

            abort_unless(
                $submission->explanationData
                && $submission->targetCase,
                404
            );

            return view(
                'admin.contributions.explanation-show',
                compact('submission')
            );
        }

        // Existing Case review workflow remains unchanged.
        abort_unless(
            $submission->contribution_type === 'CASE_CREATE'
            && $submission->caseData,
            404
        );

        $caseData = $submission->caseData;

        $verificationStatus = Tag::where(
            'id',
            $caseData->suggested_verification_status_tag_id
        )
            ->where('tag_kind', 'VERIFICATION_STATUS')
            ->first();

        $explanationStatus = Tag::where(
            'id',
            $caseData->suggested_explanation_status_tag_id
        )
            ->where('tag_kind', 'EXPLANATION_STATUS')
            ->first();

        return view('admin.contributions.show', compact(
            'submission',
            'verificationStatus',
            'explanationStatus'
        ));
    }


    /**
     * Display a privately stored contribution image.
     */
    public function image(int $contribution, int $image)
    {
        $submission = Contribution::query()
            ->whereKey($contribution)
            ->where('contribution_type', 'CASE_CREATE')
            ->where('current_status', 'PENDING')
            ->firstOrFail();

        $contributionImage = ContributionImage::query()
            ->where('contribution_id', $submission->id)
            ->findOrFail($image);

        $disk = Storage::disk('local');
        $path = $contributionImage->temporary_image_path;

        abort_unless($disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

        private function lockPendingCase(int $id)
    {
        $submission = \App\Models\Contribution::query()
            ->whereKey($id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($submission->contribution_type !== 'CASE_CREATE') {
            throw (new ModelNotFoundException())
                ->setModel(\App\Models\Contribution::class, [$id]);
        }

        if ($submission->current_status !== 'PENDING') {
            throw ValidationException::withMessages([
                'review' => 'This submission has already been reviewed.',
            ]);
        }

        return $submission->load([
            'caseData',
            'submitter',
            'tags',
            'images',
            'sources',
        ]);
    }

        private function lockPendingExplanation(int $id)
        {
            $submission = Contribution::query()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($submission->contribution_type !== 'EXPLANATION_CREATE') {
                throw (new ModelNotFoundException())
                    ->setModel(Contribution::class, [$id]);
            }

            if ($submission->current_status !== 'PENDING') {
                throw ValidationException::withMessages([
                    'review' => 'This submission has already been reviewed.',
                ]);
            }

            return $submission->load([
                'explanationData',
                'submitter',
                'targetCase',
                'sources',
            ]);
        }


        public function approve(Request $request, int $contribution)
    {
        $validated = $request->validate([
            'review_note' => 'nullable|string|max:5000',
        ]);
        // Route Explanation approvals to the dedicated workflow.
        if (
            Contribution::whereKey($contribution)->value('contribution_type')
            === 'EXPLANATION_CREATE'
        ) {
            return $this->approveExplanation(
                $contribution,
                $validated
            );
        }

        $publicPaths = [];
        $privatePaths = [];

        try {
            $case = DB::transaction(function () use (
                $contribution,
                $validated,
                &$publicPaths,
                &$privatePaths
            ) {
                $submission = $this->lockPendingCase($contribution);

                $data = $submission->caseData;

                if (!$data) {
                    throw ValidationException::withMessages([
                        'review' => 'The submission has no Case data.',
                    ]);
                }

                // Verify that both suggested status tags are valid.
                $verificationStatus = Tag::query()
                    ->whereKey($data->suggested_verification_status_tag_id)
                    ->where('tag_kind', 'VERIFICATION_STATUS')
                    ->firstOrFail();

                $explanationStatus = Tag::query()
                    ->whereKey($data->suggested_explanation_status_tag_id)
                    ->where('tag_kind', 'EXPLANATION_STATUS')
                    ->firstOrFail();

                // Generate a unique Case slug.
                $baseSlug = Str::slug($data->proposed_title) ?: 'case';
                $slug = $baseSlug;
                $suffix = 2;

                while (MysteryCase::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $suffix;
                    $suffix++;
                }

                // Create the published Case.
                $case = MysteryCase::create([
                    'created_by' => $submission->submitted_by,
                    'verification_status_tag_id' => $verificationStatus->id,
                    'explanation_status_tag_id' => $explanationStatus->id,

                    'title' => $data->proposed_title,
                    'slug' => $slug,
                    'short_description' => $data->proposed_summary,
                    'central_mystery' => $data->central_mystery,
                    'overview_content' => $data->overview_content,

                    'publication_status' => 'PUBLISHED',
                    'published_at' => now(),
                ]);

                // Attach the selected classification tags.
                $case->tags()->sync($submission->tags->modelKeys());
                // Attach submitted sources to the published Case.
                $sourceAttachments = $submission->sources
                    ->mapWithKeys(function ($source) {
                        return [
                            $source->id => [
                                'relevance_note' => $source->pivot->relevance_note,
                            ],
                        ];
                    })
                    ->all();

if (!empty($sourceAttachments)) {
    $case->sources()->syncWithoutDetaching($sourceAttachments);
}

                // Move submitted images from private to public storage.
                $privateDisk = Storage::disk('local');
                $publicDisk = Storage::disk('public');

                foreach ($submission->images as $image) {

                    $sourcePath = $image->temporary_image_path;

                    if (!$privateDisk->exists($sourcePath)) {
                        throw new RuntimeException(
                            'A submitted image is missing from private storage.'
                        );
                    }

                    $extension = strtolower(
                        pathinfo($sourcePath, PATHINFO_EXTENSION)
                    );

                    if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                        $extension = 'jpg';
                    }

                    $destinationPath = 'cases/' . $case->id . '/'
                        . Str::uuid() . '.' . $extension;

                    // Track the destination even if writing fails partially.
                    $publicPaths[] = $destinationPath;

                    $stream = $privateDisk->readStream($sourcePath);

                    if (!is_resource($stream)) {
                        throw new RuntimeException(
                            'Unable to read a submitted image.'
                        );
                    }

                    try {
                        $written = $publicDisk->writeStream(
                            $destinationPath,
                            $stream
                        );
                    } finally {
                        fclose($stream);
                    }

                    if (!$written) {
                        throw new RuntimeException(
                            'Unable to publish a submitted image.'
                        );
                    }

                    // Create the public Case image record.
                    $case->images()->create([
                        'source_id' => $image->source_id,
                        'image_path' => $destinationPath,
                        'alt_text' => $image->alt_text,
                        'caption' => $image->caption,
                        'context_description' => $image->context_description,
                        'sort_order' => $image->sort_order,
                    ]);

                    $privatePaths[] = $sourcePath;
                }

                // Update the original contribution.
                $submission->update([
                    'current_status' => 'APPROVED',
                ]);

                // Record the administrative decision.
                $submission->reviews()->create([
                    'reviewer_id' => Auth::id(),
                    'decision' => 'APPROVED',
                    'editorial_action' => 'CREATE',
                    'review_note' => $validated['review_note'] ?? null,
                    'reviewed_at' => now(),
                ]);

                return $case;
            }, 3);

        } catch (ValidationException | ModelNotFoundException $exception) {

            Storage::disk('public')->delete($publicPaths);

            throw $exception;

        } catch (Throwable $exception) {

            // Remove files copied to public storage if the DB transaction fails.
            Storage::disk('public')->delete($publicPaths);

            report($exception);

            return back()->withErrors([
                'review' => 'The Case could not be published. Please check the submission and try again.',
            ]);
        }

        // Remove private copies only after the database transaction succeeds.
        if (!empty($privatePaths)) {
            Storage::disk('local')->delete($privatePaths);
        }

        return redirect()
            ->route('admin.dashboard')
            ->with(
                'success',
                'The Case "' . $case->title . '" has been approved and published.'
            );
    }

        /**
         * Approve and publish an Explanation contribution.
         */
        private function approveExplanation(
            int $contribution,
            array $validated
        ) {
            $explanation = DB::transaction(function () use (
                $contribution,
                $validated
            ) {

                $submission = $this->lockPendingExplanation($contribution);

                $data = $submission->explanationData;

                if (!$data) {
                    throw ValidationException::withMessages([
                        'review' => 'The submission has no Explanation data.',
                    ]);
                }

                // Lock the target Case to prevent concurrent replacement.
                $case = MysteryCase::query()
                    ->whereKey($submission->target_case_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $case->publication_status !== 'PUBLISHED'
                    || $case->published_at === null
                ) {
                    throw ValidationException::withMessages([
                        'review' => 'The target Case is no longer published.',
                    ]);
                }

                // Check whether this Case already has an active Explanation.
                $hasActiveExplanation = Explanation::query()
                    ->where('case_id', $case->id)
                    ->where('publication_status', 'ACTIVE')
                    ->exists();

                // Supersede the previous active Explanation, if any.
                if ($hasActiveExplanation) {
                    Explanation::query()
                        ->where('case_id', $case->id)
                        ->where('publication_status', 'ACTIVE')
                        ->update([
                            'publication_status' => 'SUPERSEDED',
                            'updated_at' => now(),
                        ]);
                }

                // Create the curated Explanation.
                $explanation = $case->explanations()->create([
                    'curated_by_admin_id' => Auth::id(),
                    'title' => $data->proposed_title,
                    'body' => $data->proposed_body,
                    'publication_status' => 'ACTIVE',
                    'published_at' => now(),
                ]);

                // Attach only Sources submitted for this Explanation.
                $sourceAttachments = $submission->sources
                    ->filter(function ($source) {
                        return $source->pivot->section_type === 'EXPLANATION';
                    })
                    ->mapWithKeys(function ($source) {
                        return [
                            $source->id => [
                                'relevance_note' => $source->pivot->relevance_note,
                            ],
                        ];
                    })
                    ->all();

                if (!empty($sourceAttachments)) {
                    $explanation->sources()->syncWithoutDetaching(
                        $sourceAttachments
                    );
                }

                // Update the original contribution.
                $submission->update([
                    'current_status' => 'APPROVED',
                ]);

                // Record the editorial decision.
                $submission->reviews()->create([
                    'reviewer_id' => Auth::id(),
                    'decision' => 'APPROVED',
                    'editorial_action' => $hasActiveExplanation
                        ? 'REPLACE'
                        : 'CREATE',
                    'resulting_explanation_id' => $explanation->id,
                    'review_note' => $validated['review_note'] ?? null,
                    'reviewed_at' => now(),
                ]);

                return $explanation;

            }, 3);

            return redirect()
                ->route('admin.dashboard')
                ->with(
                    'success',
                    'The Explanation "' . $explanation->title
                    . '" has been approved and published.'
                );
        }


        public function reject(Request $request, int $contribution)
    {
        $validated = $request->validate([
            'review_note' => 'required|string|min:5|max:5000',
        ]);
        if (
            Contribution::whereKey($contribution)->value('contribution_type')
            === 'EXPLANATION_CREATE'
        ) {
            return $this->rejectExplanation(
                $contribution,
                $validated
            );
        }
        

        DB::transaction(function () use ($contribution, $validated) {

            $submission = $this->lockPendingCase($contribution);

            // Update the contribution status.
            $submission->update([
                'current_status' => 'REJECTED',
            ]);

            // Record the rejection and its reason.
            $submission->reviews()->create([
                'reviewer_id' => Auth::id(),
                'decision' => 'REJECTED',
                'editorial_action' => null,
                'review_note' => $validated['review_note'],
                'reviewed_at' => now(),
            ]);

        }, 3);

        return redirect()
            ->route('admin.dashboard')
            ->with(
                'success',
                'The submission has been rejected.'
            );
    }

            private function rejectExplanation(
                int $contribution,
                array $validated
            ) {
                DB::transaction(function () use ($contribution, $validated) {

                    $submission = $this->lockPendingExplanation($contribution);

                    $submission->update([
                        'current_status' => 'REJECTED',
                    ]);

                    $submission->reviews()->create([
                        'reviewer_id' => Auth::id(),
                        'decision' => 'REJECTED',
                        'editorial_action' => null,
                        'resulting_explanation_id' => null,
                        'review_note' => $validated['review_note'],
                        'reviewed_at' => now(),
                    ]);

                }, 3);

                return redirect()
                    ->route('admin.dashboard')
                    ->with(
                        'success',
                        'The Explanation submission has been rejected.'
                    );
            }


}