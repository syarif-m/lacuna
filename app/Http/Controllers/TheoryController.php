<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Theory;

class TheoryController extends Controller
{
    /**
     * Display a published Theory.
     */
   public function show(Theory $theory)
{
    abort_unless(
        $theory->publication_status === 'PUBLISHED',
        404
    );

    $theory->load([
        'case',
        'creator',
        'sources',
    ]);

    $theory->loadCount([
        'comments',
        'votes as agree_votes_count' => function ($query) {
            $query->where('choice', 'AGREE');
        },
        'votes as disagree_votes_count' => function ($query) {
            $query->where('choice', 'DISAGREE');
        },
    ]);

    $userVote = auth()->check()
        ? $theory->votes()
            ->where('user_id', auth()->id())
            ->value('choice')
        : null;

    $comments = $theory->comments()
        ->with('user')
        ->orderByDesc('created_at')
        ->paginate(10);

    return view('theories.show', compact(
        'theory',
        'userVote',
        'comments'
    ));
}
}
