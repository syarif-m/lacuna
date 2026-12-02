<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\MysteryCase;
use Illuminate\Http\Request;

class CaseDiscussionController extends Controller
{
    /**
     * Store a comment on a published Case.
     */
    public function store(Request $request, MysteryCase $case)
    {
        // Only published Cases can receive comments.
        abort_unless(
            $case->publication_status === 'PUBLISHED'
            && $case->published_at !== null,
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

        $case->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('cases.show', $case->slug)
            ->with('success', 'Your comment has been posted.')
            ->withFragment('case-discussion');
    }
}
