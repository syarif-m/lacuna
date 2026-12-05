<?php

namespace App\Http\Controllers;

use App\Models\MysteryCase;

class CaseDetailController extends Controller
{
    public function show(string $slug)
    {
        $case = MysteryCase::query()
            ->with([
                'tags',
                'verificationStatus',
                'explanationStatus',

                'images' => function ($query) {
                    $query->orderBy('sort_order')
                        ->orderBy('id');
                },

                'sources' => function ($query) {
                    $query->orderBy('source_type')
                        ->orderBy('title');
                },

                'theories' => function ($query) {
                    $query->where('publication_status', 'PUBLISHED')
                        ->orderByDesc('created_at');
                },

                'explanations' => function ($query) {
                    $query->where('publication_status', 'ACTIVE')
                        ->whereNotNull('published_at')
                        ->with([
                            'curator',
                            'sources',
                        ])
                        ->orderByDesc('published_at');
                },
            ])
            ->where('slug', $slug)
            ->where('publication_status', 'PUBLISHED')
            ->whereNotNull('published_at')
            ->firstOrFail();

        $comments = $case->comments()
            ->with('user')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->fragment('case-discussion');

        return view('cases.show', compact(
            'case',
            'comments'
        ));
    }
}