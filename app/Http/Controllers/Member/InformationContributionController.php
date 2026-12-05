<?php
namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Contribution;
use App\Models\MysteryCase;
use App\Models\Source;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class InformationContributionController extends Controller
{
    /**
     * Display the Information Contribution form.
     */
    public function create(MysteryCase $case)
    {
        abort_unless(
            $case->publication_status === 'PUBLISHED'
            && $case->published_at !== null,
            404
        );

        return view(
            'member.information.create',
            compact('case')
        );
    }


    /**
     * Store a new Information Contribution.
     */
    public function store(Request $request, MysteryCase $case)
    {
        // Only published Cases can receive information contributions.
        abort_unless(
            $case->publication_status === 'PUBLISHED'
            && $case->published_at !== null,
            404
        );

        $validator = Validator::make($request->all(), [

            // Contribution information
            'information_type' => [
                'required',
                Rule::in([
                    'ADD_INFORMATION',
                    'ADD_SOURCES',
                    'SUGGEST_CORRECTION',
                    'ADD_VISUAL_MATERIALS',
                ]),
            ],

            'subject' => [
                'required',
                'string',
                'max:255',
            ],

            'information_content' => [
                'required',
                'string',
                'min:10',
            ],

            'context_note' => [
                'nullable',
                'string',
                'max:5000',
            ],

            // Supporting Sources
            'sources' => [
                'nullable',
                'array',
                'max:3',
            ],

            'sources.*.source_type' => [
                'nullable',
                Rule::in([
                    'BOOK',
                    'ACADEMIC_ARTICLE',
                    'NEWS_ARTICLE',
                    'HISTORICAL_RECORD',
                    'WEBSITE',
                    'VIDEO',
                    'OTHER',
                ]),
            ],

            'sources.*.traceability_level' => [
                'nullable',
                Rule::in([
                    'DIRECT_LINK',
                    'BIBLIOGRAPHIC_LOCATOR',
                    'SOURCE_LEAD',
                ]),
            ],

            'sources.*.title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'sources.*.author' => [
                'nullable',
                'string',
                'max:255',
            ],

            'sources.*.publisher_or_platform' => [
                'nullable',
                'string',
                'max:255',
            ],

            'sources.*.published_at' => [
                'nullable',
                'date',
            ],

            'sources.*.url' => [
                'nullable',
                'url',
                'max:2048',
            ],

            'sources.*.description' => [
                'nullable',
                'string',
            ],

            'sources.*.relevance_note' => [
                'nullable',
                'string',
                'max:3000',
            ],

            // Visual Materials
            'images' => [
                'nullable',
                'array',
                'max:3',
            ],

            'images.*.file' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'images.*.alt_text' => [
                'nullable',
                'string',
                'max:255',
            ],

            'images.*.caption' => [
                'nullable',
                'string',
                'max:255',
            ],

            'images.*.context_description' => [
                'nullable',
                'string',
            ],

        ]);


        // Validate conditional requirements and incomplete entries.
        $validator->after(function ($validator) use ($request) {

            $informationType = $request->input('information_type');

            $sources = $request->input('sources', []);

            $images = $request->file('images', []);

            /*
             * ADD_SOURCES and SUGGEST_CORRECTION
             * require at least one supporting Source.
             */
            $completedSourceCount = 0;

            if (is_array($sources)) {

                foreach ($sources as $index => $sourceData) {

                    if (!is_array($sourceData)) {
                        continue;
                    }

                    $hasContent = collect($sourceData)->contains(
                        fn ($value) => filled($value)
                    );

                    if (!$hasContent) {
                        continue;
                    }

                    if (blank($sourceData['title'] ?? null)) {
                        $validator->errors()->add(
                            "sources.$index.title",
                            'Source title is required.'
                        );
                    }

                    if (blank($sourceData['source_type'] ?? null)) {
                        $validator->errors()->add(
                            "sources.$index.source_type",
                            'Please select a source type.'
                        );
                    }

                    if (blank($sourceData['traceability_level'] ?? null)) {
                        $validator->errors()->add(
                            "sources.$index.traceability_level",
                            'Please select a traceability level.'
                        );
                    }

                    if (
                        ($sourceData['traceability_level'] ?? null)
                            === 'DIRECT_LINK'
                        && blank($sourceData['url'] ?? null)
                    ) {
                        $validator->errors()->add(
                            "sources.$index.url",
                            'A direct link requires a URL.'
                        );
                    }

                    if (
                        filled($sourceData['title'] ?? null)
                        && filled($sourceData['source_type'] ?? null)
                        && filled($sourceData['traceability_level'] ?? null)
                    ) {
                        $completedSourceCount++;
                    }
                }
            }

            if (
                in_array($informationType, [
                    'ADD_SOURCES',
                    'SUGGEST_CORRECTION',
                ], true)
                && $completedSourceCount < 1
            ) {
                $validator->errors()->add(
                    'sources',
                    'At least one complete supporting Source is required.'
                );
            }


            /*
             * ADD_VISUAL_MATERIALS requires at least one image.
             */
            $uploadedImageCount = 0;

            if (is_array($images)) {

                foreach ($images as $index => $imageData) {

                    if (
                        isset($imageData['file'])
                        && $imageData['file']
                    ) {
                        $uploadedImageCount++;

                        if (blank($request->input("images.$index.alt_text"))) {
                            $validator->errors()->add(
                                "images.$index.alt_text",
                                'Alt text is required for every uploaded image.'
                            );
                        }
                    }
                }
            }

            if (
                $informationType === 'ADD_VISUAL_MATERIALS'
                && $uploadedImageCount < 1
            ) {
                $validator->errors()->add(
                    'images',
                    'At least one image is required for visual contributions.'
                );
            }

            // Images are only accepted for the Visual Materials category.
            if (
                $informationType !== 'ADD_VISUAL_MATERIALS'
                && $uploadedImageCount > 0
            ) {
                $validator->errors()->add(
                    'images',
                    'Images can only be submitted under Add Visual Materials.'
                );
            }
        });


        $validated = $validator->validate();

        // Track private paths for cleanup if the transaction fails.
        $storedPaths = [];

        try {

            DB::transaction(function () use (
                $validated,
                $case,
                &$storedPaths
            ) {

                // 1. Create the main Contribution.
                $contribution = Contribution::create([
                    'submitted_by' => Auth::id(),
                    'contribution_type' => 'INFORMATION_CONTRIBUTION',
                    'target_case_id' => $case->id,
                    'current_status' => 'PENDING',
                ]);


                // 2. Store Information Contribution details.
                $contribution->informationData()->create([
                    'information_type' => $validated['information_type'],
                    'subject' => $validated['subject'],
                    'information_content' => $validated['information_content'],
                    'context_note' => $validated['context_note'] ?? null,
                ]);


                // 3. Store and associate supporting Sources.
                foreach ($validated['sources'] ?? [] as $sourceData) {

                    if (blank($sourceData['title'] ?? null)) {
                        continue;
                    }

                    $source = Source::create([
                        'source_type' => $sourceData['source_type'],
                        'traceability_level' =>
                            $sourceData['traceability_level'],

                        'title' => $sourceData['title'],
                        'author' => $sourceData['author'] ?? null,

                        'publisher_or_platform' =>
                            $sourceData['publisher_or_platform'] ?? null,

                        'published_at' =>
                            $sourceData['published_at'] ?? null,

                        'url' => $sourceData['url'] ?? null,

                        'description' =>
                            $sourceData['description'] ?? null,

                        'accessed_at' => filled($sourceData['url'] ?? null)
                            ? now()
                            : null,
                    ]);

                    $contribution->sources()->attach($source->id, [
                        'section_type' => 'INFORMATION_OVERVIEW',
                        'relevance_note' =>
                            $sourceData['relevance_note'] ?? null,
                    ]);
                }


                // 4. Store uploaded images in private storage.
                foreach ($validated['images'] ?? [] as $index => $imageData) {

                    $file = $imageData['file'] ?? null;

                    if (!$file) {
                        continue;
                    }

                    $path = $file->store(
                        "contributions/{$contribution->id}",
                        'local'
                    );

                    if (!$path) {
                        throw new RuntimeException(
                            'Unable to store the submitted image.'
                        );
                    }

                    $storedPaths[] = $path;

                    $contribution->images()->create([
                        'source_id' => null,
                        'temporary_image_path' => $path,
                        'alt_text' => $imageData['alt_text'],
                        'caption' => $imageData['caption'] ?? null,
                        'context_description' =>
                            $imageData['context_description'] ?? null,
                        'sort_order' => $index,
                    ]);
                }

            });

        } catch (Throwable $exception) {

            // Database rollback does not automatically remove files.
            Storage::disk('local')->delete($storedPaths);

            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'submission' =>
                        'Your Information Contribution could not be saved. Please try again.',
                ]);
        }


        return redirect()
            ->route('member.dashboard')
            ->with(
                'success',
                'Your Information Contribution has been submitted and is awaiting Admin review.'
            );
    }
}
