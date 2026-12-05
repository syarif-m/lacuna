<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Explanation;
use App\Models\MysteryCase;
use App\Models\Source;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CaseManagementController extends Controller
{
    public function index(Request $request)
    {
        $allowedStatuses = ['DRAFT', 'PUBLISHED', 'UNPUBLISHED', 'ARCHIVED'];

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in($allowedStatuses)],
        ]);

        $query = MysteryCase::query()
            ->with(['verificationStatus', 'explanationStatus'])
            ->withCount(['theories', 'explanations', 'sources']);

        if (!empty($validated['search'])) {
            $search = trim($validated['search']);

            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', '%' . $search . '%')
                    ->orWhere('slug', 'like', '%' . $search . '%');
            });
        }

        if (!empty($validated['status'])) {
            $query->where('publication_status', $validated['status']);
        }

        $cases = $query
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $statusCounts = MysteryCase::query()
            ->select('publication_status', DB::raw('COUNT(*) as total'))
            ->groupBy('publication_status')
            ->pluck('total', 'publication_status');

        return view('admin.cases.index', compact(
            'cases',
            'statusCounts',
            'allowedStatuses'
        ));
    }

    public function edit(MysteryCase $case)
    {
        $case->load([
            'tags',
            'verificationStatus',
            'explanationStatus',
            'sources',
            'images',
            'explanations' => function ($query) {
                $query->with(['sources', 'curator'])
                    ->orderByDesc('published_at')
                    ->orderByDesc('id');
            },
        ]);

        $activeExplanation = $case->explanations
            ->firstWhere('publication_status', 'ACTIVE');

        $supersededExplanations = $case->explanations
            ->where('publication_status', 'SUPERSEDED');

        $classificationTags = Tag::query()
            ->where('tag_kind', 'CLASSIFICATION')
            ->orderBy('name')
            ->get();

        $verificationStatuses = Tag::query()
            ->where('tag_kind', 'VERIFICATION_STATUS')
            ->orderBy('name')
            ->get();

        $explanationStatuses = Tag::query()
            ->where('tag_kind', 'EXPLANATION_STATUS')
            ->orderBy('name')
            ->get();

        $allSources = Source::query()
            ->orderBy('title')
            ->get();

        return view('admin.cases.edit', compact(
            'case',
            'activeExplanation',
            'supersededExplanations',
            'classificationTags',
            'verificationStatuses',
            'explanationStatuses',
            'allSources'
        ));
    }

    public function update(Request $request, MysteryCase $case)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cases', 'slug')->ignore($case->id),
            ],
            'short_description' => ['required', 'string', 'max:255'],
            'central_mystery' => ['required', 'string', 'max:10000'],
            'overview_content' => ['nullable', 'string', 'max:100000'],
            'verification_status_tag_id' => [
                'required',
                Rule::exists('tags', 'id')->where(fn ($query) =>
                    $query->where('tag_kind', 'VERIFICATION_STATUS')
                ),
            ],
            'explanation_status_tag_id' => [
                'required',
                Rule::exists('tags', 'id')->where(fn ($query) =>
                    $query->where('tag_kind', 'EXPLANATION_STATUS')
                ),
            ],
            'tag_ids' => ['nullable', 'array'],
            'tag_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('tags', 'id')->where(fn ($query) =>
                    $query->where('tag_kind', 'CLASSIFICATION')
                ),
            ],
            'source_ids' => ['nullable', 'array'],
            'source_ids.*' => ['integer', 'distinct', Rule::exists('sources', 'id')],
            'source_relevance' => ['nullable', 'array'],
            'source_relevance.*' => ['nullable', 'string', 'max:5000'],
            'editorial_note' => ['nullable', 'string', 'max:5000'],
        ]);

        $sourceIds = collect($validated['source_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        DB::transaction(function () use ($case, $validated, $sourceIds, $request) {
            $lockedCase = MysteryCase::query()
                ->whereKey($case->id)
                ->lockForUpdate()
                ->firstOrFail();

            $before = [
                'title' => $lockedCase->title,
                'slug' => $lockedCase->slug,
                'short_description' => $lockedCase->short_description,
                'central_mystery' => $lockedCase->central_mystery,
                'overview_content' => $lockedCase->overview_content,
                'verification_status_tag_id' => $lockedCase->verification_status_tag_id,
                'explanation_status_tag_id' => $lockedCase->explanation_status_tag_id,
                'tag_ids' => $lockedCase->tags()->pluck('tags.id')->all(),
                'source_ids' => $lockedCase->sources()->pluck('sources.id')->all(),
            ];

            $lockedCase->fill([
                'title' => $validated['title'],
                'slug' => $validated['slug'],
                'short_description' => $validated['short_description'],
                'central_mystery' => $validated['central_mystery'],
                'overview_content' => $validated['overview_content'] ?? null,
                'verification_status_tag_id' => $validated['verification_status_tag_id'],
                'explanation_status_tag_id' => $validated['explanation_status_tag_id'],
            ]);
            $lockedCase->save();

            $lockedCase->tags()->sync($validated['tag_ids'] ?? []);

            $sourceSync = [];
            foreach ($sourceIds as $sourceId) {
                $sourceSync[$sourceId] = [
                    'relevance_note' => data_get(
                        $validated,
                        'source_relevance.' . $sourceId
                    ),
                ];
            }
            $lockedCase->sources()->sync($sourceSync);

            $after = [
                'title' => $lockedCase->title,
                'slug' => $lockedCase->slug,
                'short_description' => $lockedCase->short_description,
                'central_mystery' => $lockedCase->central_mystery,
                'overview_content' => $lockedCase->overview_content,
                'verification_status_tag_id' => $lockedCase->verification_status_tag_id,
                'explanation_status_tag_id' => $lockedCase->explanation_status_tag_id,
                'tag_ids' => $lockedCase->tags()->pluck('tags.id')->all(),
                'source_ids' => $lockedCase->sources()->pluck('sources.id')->all(),
            ];

            AuditLog::create([
                'actor_user_id' => $request->user()->id,
                'action_type' => 'CASE_UPDATED',
                'target_type' => 'CASE',
                'target_id' => $lockedCase->id,
                'reason' => $validated['editorial_note'] ?? null,
                'details_json' => [
                    'before' => $before,
                    'after' => $after,
                ],
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.cases.edit', $case)
            ->with('success', 'Case details and editorial content have been updated.');
    }

    public function updateExplanation(Request $request, MysteryCase $case, Explanation $explanation)
    {
        abort_unless((int) $explanation->case_id === (int) $case->id, 404);
        abort_unless($explanation->publication_status === 'ACTIVE', 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'min:10', 'max:100000'],
            'source_ids' => ['nullable', 'array'],
            'source_ids.*' => ['integer', 'distinct', Rule::exists('sources', 'id')],
            'source_relevance' => ['nullable', 'array'],
            'source_relevance.*' => ['nullable', 'string', 'max:5000'],
            'editorial_note' => ['nullable', 'string', 'max:5000'],
        ]);

        $sourceIds = collect($validated['source_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        DB::transaction(function () use ($request, $case, $explanation, $validated, $sourceIds) {
            $lockedExplanation = Explanation::query()
                ->whereKey($explanation->id)
                ->lockForUpdate()
                ->firstOrFail();

            $existingSourceNotes = $lockedExplanation->sources()
                ->pluck('explanation_sources.relevance_note', 'sources.id');

            $before = [
                'title' => $lockedExplanation->title,
                'body' => $lockedExplanation->body,
                'source_ids' => $lockedExplanation->sources()->pluck('sources.id')->all(),
            ];

            $lockedExplanation->update([
                'title' => $validated['title'],
                'body' => $validated['body'],
            ]);

            $sourceSync = [];
            foreach ($sourceIds as $sourceId) {
                $sourceSync[$sourceId] = [
                    'relevance_note' => data_get(
                        $validated,
                        'source_relevance.' . $sourceId,
                        $existingSourceNotes->get($sourceId)
                    ),
                ];
            }
            $lockedExplanation->sources()->sync($sourceSync);

            $after = [
                'title' => $lockedExplanation->title,
                'body' => $lockedExplanation->body,
                'source_ids' => $lockedExplanation->sources()->pluck('sources.id')->all(),
            ];

            AuditLog::create([
                'actor_user_id' => $request->user()->id,
                'action_type' => 'CASE_EXPLANATION_UPDATED',
                'target_type' => 'EXPLANATION',
                'target_id' => $lockedExplanation->id,
                'reason' => $validated['editorial_note'] ?? null,
                'details_json' => [
                    'case_id' => $case->id,
                    'before' => $before,
                    'after' => $after,
                ],
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.cases.edit', $case)
            ->with('success', 'Active explanation has been updated.');
    }

    public function archive(Request $request, MysteryCase $case)
    {
        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($request, $case, $validated) {
            $lockedCase = MysteryCase::query()
                ->whereKey($case->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if($lockedCase->publication_status === 'ARCHIVED', 409);

            $previousStatus = $lockedCase->publication_status;
            $lockedCase->update(['publication_status' => 'ARCHIVED']);

            AuditLog::create([
                'actor_user_id' => $request->user()->id,
                'action_type' => 'CASE_ARCHIVED',
                'target_type' => 'CASE',
                'target_id' => $lockedCase->id,
                'reason' => $validated['reason'] ?? null,
                'details_json' => [
                    'previous_publication_status' => $previousStatus,
                ],
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.cases.index')
            ->with('success', 'Case has been archived and is no longer publicly visible.');
    }

    public function restore(Request $request, MysteryCase $case)
    {
        DB::transaction(function () use ($request, $case) {
            $lockedCase = MysteryCase::query()
                ->whereKey($case->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($lockedCase->publication_status === 'ARCHIVED', 409);

            $archiveLog = AuditLog::query()
                ->where('target_type', 'CASE')
                ->where('target_id', $lockedCase->id)
                ->where('action_type', 'CASE_ARCHIVED')
                ->latest('created_at')
                ->first();

            $previousStatus = data_get(
                $archiveLog?->details_json,
                'previous_publication_status'
            );

            if (!in_array($previousStatus, ['DRAFT', 'PUBLISHED', 'UNPUBLISHED'], true)) {
                $previousStatus = $lockedCase->published_at ? 'PUBLISHED' : 'DRAFT';
            }

            $lockedCase->update(['publication_status' => $previousStatus]);

            AuditLog::create([
                'actor_user_id' => $request->user()->id,
                'action_type' => 'CASE_RESTORED',
                'target_type' => 'CASE',
                'target_id' => $lockedCase->id,
                'reason' => null,
                'details_json' => [
                    'restored_publication_status' => $previousStatus,
                ],
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.cases.index')
            ->with('success', 'Case has been restored to its previous publication status.');
    }
}
