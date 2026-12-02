
@extends('layouts.app')

@section('content')

<div class="theory-detail-page">

    <div class="theory-detail-inner">

        {{-- Breadcrumb --}}
        <nav class="theory-breadcrumb">

            <a href="{{ route('home') }}">Home</a>
            <span>/</span>

            <a href="{{ route('discover') }}">Discover</a>
            <span>/</span>

            <a href="{{ route('cases.show', $theory->case->slug) }}">
                {{ $theory->case->title }}
            </a>

            <span>/</span>
            <span>Theory</span>

        </nav>


        {{-- Article Header --}}
        <header class="theory-article-header">

            <p class="theory-article-kicker">
                LACUNA / COMMUNITY THEORY
            </p>

            <h1>{{ $theory->title }}</h1>

            <p class="theory-article-summary">
                {{ $theory->summary }}
            </p>

            <div class="theory-article-meta">

                <span>
                    BY
                    {{ $theory->creator?->username ?? 'Community Member' }}
                </span>

                @if ($theory->created_at)
                    <span>
                        {{ $theory->created_at->format('d M Y') }}
                    </span>
                @endif

            </div>

            <div class="theory-article-case">

                <span>RELATED CASE</span>

                <a href="{{ route('cases.show', $theory->case->slug) }}">
                    {{ $theory->case->title }} →
                </a>

            </div>

        </header>


        {{-- Article Body --}}
        <article class="theory-article-body">

            <div class="theory-article-notice">
                <span>COMMUNITY SUBMITTED THEORY</span>

                <p>
                    This theory represents a community interpretation
                    and has not been independently verified by Lacuna.
                    It should not be treated as an established fact.
                </p>
            </div>

            <div class="theory-article-content">
                {!! nl2br(e($theory->body)) !!}
            </div>

        </article>


        {{-- Sources --}}
        @if ($theory->sources->isNotEmpty())

            <section class="theory-article-sources">

                <p class="case-section-kicker">
                    SUPPORTING MATERIALS
                </p>

                <h2>Sources & References</h2>

                @foreach ($theory->sources as $source)

                    <div class="theory-source-item">

                        <h3>{{ $source->title }}</h3>

                        <p class="theory-source-meta">

                            @if ($source->author)
                                {{ $source->author }}
                            @endif

                            @if ($source->publisher_or_platform)
                                · {{ $source->publisher_or_platform }}
                            @endif

                            @if ($source->published_at)
                                · {{ $source->published_at->format('Y') }}
                            @endif

                        </p>

                        @if ($source->description)
                            <p>{{ $source->description }}</p>
                        @endif

                        @if ($source->pivot->relevance_note)
                            <p class="theory-source-relevance">
                                <strong>Relevance:</strong>
                                {{ $source->pivot->relevance_note }}
                            </p>
                        @endif

                        @if ($source->url)
                            <a
                                href="{{ $source->url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Open Source →
                            </a>
                        @endif

                    </div>

                @endforeach

            </section>

        @endif


{{-- Community Response --}}
<section class="theory-community-section" id="community-response">

    <div class="theory-community-heading">
        <p class="case-section-kicker">
            COMMUNITY RESPONSE
        </p>

        <h2>What do you think?</h2>

        <p>
            Share your position on this theory. Your vote represents
            your personal opinion, not a verification of its accuracy.
        </p>
    </div>


    {{-- Voting Results --}}
    <div class="theory-voting-grid">

        {{-- Agree --}}
        <form
            action="{{ route('member.theories.vote', $theory->slug) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <input type="hidden" name="choice" value="AGREE">

            <button
                type="submit"
                class="theory-vote-card {{ $userVote === 'AGREE' ? 'is-selected' : '' }}"
                @if (!auth()->check() || auth()->user()->role !== 'MEMBER')
                    disabled
                @endif
            >
                <span class="theory-vote-icon">↑</span>

                <span class="theory-vote-label">AGREE</span>

                <strong>
                    {{ $theory->agree_votes_count ?? 0 }}
                </strong>

                <span class="theory-vote-description">
                    Support this hypothesis
                </span>
            </button>
        </form>


        {{-- Disagree --}}
        <form
            action="{{ route('member.theories.vote', $theory->slug) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <input type="hidden" name="choice" value="DISAGREE">

            <button
                type="submit"
                class="theory-vote-card {{ $userVote === 'DISAGREE' ? 'is-selected' : '' }}"
                @if (!auth()->check() || auth()->user()->role !== 'MEMBER')
                    disabled
                @endif
            >
                <span class="theory-vote-icon">↓</span>

                <span class="theory-vote-label">DISAGREE</span>

                <strong>
                    {{ $theory->disagree_votes_count ?? 0 }}
                </strong>

                <span class="theory-vote-description">
                    Challenge this hypothesis
                </span>
            </button>
        </form>

    </div>


    @guest
        <p class="theory-interaction-notice">
            <a href="{{ route('login') }}">Log in</a>
            to participate in community voting.
        </p>
    @else
        @if (auth()->user()->role === 'MEMBER')
            <p class="theory-interaction-notice">
                @if ($userVote)
                    Your current vote:
                    <strong>{{ $userVote === 'AGREE' ? 'Agree' : 'Disagree' }}</strong>.
                    You can change your vote at any time.
                @else
                    Select Agree or Disagree to cast your vote.
                @endif
            </p>
        @else
            <p class="theory-interaction-notice">
                Voting is available to registered Members.
            </p>
        @endif
    @endguest

</section>


{{-- Theory Discussion --}}
<section class="theory-discussion-section" id="discussion">

    <div class="theory-discussion-heading">

        <p class="case-section-kicker">
            COMMUNITY DISCUSSION
        </p>

        <h2>Discussion</h2>

        <p>
            Share your thoughts, questions, and arguments
            about this particular theory.
        </p>

    </div>


    {{-- Success Message --}}
    @if (session('success'))
        <div class="theory-feedback-message">
            {{ session('success') }}
        </div>
    @endif


    {{-- Comment Form --}}
    @auth
        @if (auth()->user()->role === 'MEMBER')

            <form
                action="{{ route('member.theories.comments.store', $theory->slug) }}"
                method="POST"
                class="theory-comment-form"
            >
                @csrf

                <label for="comment-body">
                    Add to the discussion
                </label>

                <textarea
                    id="comment-body"
                    name="body"
                    rows="4"
                    maxlength="3000"
                    minlength="2"
                    placeholder="Write your thoughts about this theory..."
                    required
                >{{ old('body') }}</textarea>

                @error('body')
                    <p class="theory-form-error">{{ $message }}</p>
                @enderror

                <div class="theory-comment-form-footer">

                    <span>Maximum 3,000 characters</span>

                    <button type="submit">
                        Post Comment →
                    </button>

                </div>

            </form>

        @endif
    @else

        <div class="theory-login-notice">
            <p>
                Want to participate in the discussion?
                <a href="{{ route('login') }}">Log in to comment.</a>
            </p>
        </div>

    @endauth


    {{-- Comment List --}}
    <div class="theory-comments-list">

        <div class="theory-comments-list-heading">
            <h3>Community Comments</h3>

            <span>
                {{ $comments->total() }}
                {{ $comments->total() === 1 ? 'COMMENT' : 'COMMENTS' }}
            </span>
        </div>


        @forelse ($comments as $comment)

            <article class="theory-comment">

                <div class="theory-comment-meta">

                    <strong>
                        {{ $comment->user?->username ?? 'Member' }}
                    </strong>

                    <span>
                        {{ $comment->created_at?->format('d M Y, H:i') }}
                    </span>

                </div>

                <div class="theory-comment-body">
                    {!! nl2br(e($comment->body)) !!}
                </div>

            </article>

        @empty

            <div class="theory-comments-empty">
                <p>No comments yet.</p>
                <span>Be the first to start the discussion.</span>
            </div>

        @endforelse


        {{-- Pagination --}}
        @if ($comments->hasPages())
            <div class="theory-comments-pagination">
                {{ $comments->links() }}
            </div>
        @endif

    </div>

</section>

        {{-- Back to Case --}}
        <div class="theory-article-back">

            <a href="{{ route('cases.show', $theory->case->slug) }}">
                ← Return to Case
            </a>

        </div>

    </div>

</div>

@endsection
