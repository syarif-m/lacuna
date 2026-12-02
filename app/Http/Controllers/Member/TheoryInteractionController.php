<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Theory;
use App\Models\TheoryComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TheoryInteractionController extends Controller
{
    /**
     * Store a comment on a published Theory.
     */
    public function storeComment(Request $request, Theory $theory)
    {
        abort_unless(
            $theory->publication_status === 'PUBLISHED',
            404
        );

        $validated = $request->validate([
            'body' => [
                'required',
                'string',
                'min:2',
                'max:3000',
            ],
        ]);

        $theory->comments()->create([
            'user_id' => Auth::id(),
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('theories.show', $theory->slug)
            ->with('success', 'Your comment has been posted.')
            ->withFragment('discussion');
    }


    /**
     * Store or update a Member's vote.
     */
    public function vote(Request $request, Theory $theory)
    {
        abort_unless(
            $theory->publication_status === 'PUBLISHED',
            404
        );

        $validated = $request->validate([
            'choice' => [
                'required',
                Rule::in(['AGREE', 'DISAGREE']),
            ],
        ]);

        $theory->votes()->updateOrCreate(
            [
                'user_id' => Auth::id(),
            ],
            [
                'choice' => $validated['choice'],
            ]
        );

        return redirect()
            ->route('theories.show', $theory->slug)
            ->with('success', 'Your vote has been recorded.')
            ->withFragment('community-response');
    }
}
