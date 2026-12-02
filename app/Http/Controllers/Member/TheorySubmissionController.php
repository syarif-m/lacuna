<?php
namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\MysteryCase;
use App\Models\Source;
use App\Models\Theory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TheorySubmissionController extends Controller
{
    /**
     * Display the Theory submission form.
     */
    public function create(MysteryCase $case)
    {
        abort_unless(
            $case->publication_status === 'PUBLISHED'
            && $case->published_at !== null,
            404
        );

        return view('member.theories.create', compact('case'));
    }

    /**
     * Store and immediately publish a new Theory.
     */
    public function store(Request $request, MysteryCase $case)
    {
        // Only published Cases can receive new Theories.
        abort_unless(
            $case->publication_status === 'PUBLISHED'
            && $case->published_at !== null,
            404
        );

        $validator = Validator::make($request->all(), [

            // Theory information
            'proposed_title' => [
                'required',
                'string',
                'max:255',
            ],

            'proposed_summary' => [
                'required',
                'string',
                'max:255',
            ],

            'proposed_body' => [
                'required',
                'string',
                'min:30',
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

        ]);

        // Validate partially completed Source entries.
        $validator->after(function ($validator) use ($request) {

            $sources = $request->input('sources', []);

            if (!is_array($sources)) {
                return;
            }

            foreach ($sources as $index => $sourceData) {

                if (!is_array($sourceData)) {
                    continue;
                }

                $hasContent = collect($sourceData)->contains(
                    fn ($value) => filled($value)
                );

                // Completely empty slots are allowed.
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
                    ($sourceData['traceability_level'] ?? null) === 'DIRECT_LINK'
                    && blank($sourceData['url'] ?? null)
                ) {
                    $validator->errors()->add(
                        "sources.$index.url",
                        'A direct link requires a URL.'
                    );
                }
            }
        });

        $validated = $validator->validate();

        DB::transaction(function () use ($validated, $case) {

            // 1. Generate a unique Theory slug.
            $baseSlug = Str::slug($validated['proposed_title']);

            if ($baseSlug === '') {
                $baseSlug = 'theory';
            }

            $slug = $baseSlug;
            $counter = 2;

            while (Theory::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            // 2. Create the Theory directly as PUBLISHED.
            $theory = Theory::create([
                'case_id' => $case->id,
                'created_by' => Auth::id(),

                'title' => $validated['proposed_title'],
                'slug' => $slug,
                'summary' => $validated['proposed_summary'],
                'body' => $validated['proposed_body'],

                'publication_status' => 'PUBLISHED',
            ]);

            // 3. Store and directly associate supporting Sources.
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

                // Connect Source directly to the published Theory.
                $theory->sources()->attach($source->id, [
                    'relevance_note' =>
                        $sourceData['relevance_note'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('cases.show', $case->slug)
            ->with(
                'success',
                'Your Theory has been published successfully.'
            );
    }
}
