@extends('layouts.app')

@section('content')

<div class="case-detail-page">
    <div class="case-detail-inner">

        {{-- Breadcrumb --}}
        <nav class="case-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('discover') }}">Discover</a>
            <span>/</span>
            <span>{{ $case->title }}</span>
        </nav>

        {{-- Case Header --}}
        <header class="case-detail-header">

            <p class="case-detail-kicker">
                LACUNA / CASE RECORD
            </p>

            <div class="case-detail-tags">
                @foreach ($case->tags as $tag)
                    <span>{{ $tag->name }}</span>
                @endforeach
            </div>

            <h1>{{ $case->title }}</h1>

            @if ($case->short_description)
                <p class="case-detail-description">
                    {{ $case->short_description }}
                </p>
            @endif

            <div class="case-detail-statuses">

                @if ($case->verificationStatus)
                    <span>
                        <small>VERIFICATION</small>
                        {{ $case->verificationStatus->name }}
                    </span>
                @endif

                @if ($case->explanationStatus)
                    <span>
                        <small>EXPLANATION</small>
                        {{ $case->explanationStatus->name }}
                    </span>
                @endif

                @if ($case->published_at)
                    <span>
                        <small>DOCUMENTED</small>
                        {{ $case->published_at->format('d M Y') }}
                    </span>
                @endif

            </div>

        </header>

        {{-- Central Mystery --}}
        @if ($case->central_mystery)
            <section class="case-central-mystery">

                <p class="case-section-kicker">
                    THE CENTRAL MYSTERY
                </p>

                <h2>{{ $case->central_mystery }}</h2>

            </section>
        @endif

        {{-- Overview --}}
        @if ($case->overview_content)
            <section class="case-overview">

                <div class="case-section-heading">
                    <p class="case-section-kicker">01 / DOCUMENTATION</p>
                    <h2>Overview</h2>
                </div>

                <div class="case-overview-content">
                    {!! nl2br(e($case->overview_content)) !!}
                </div>

            </section>
        @endif

        {{-- Gallery --}}
        <section class="case-gallery">

            <div class="case-section-heading">
                <p class="case-section-kicker">02 / VISUAL RECORDS</p>
                <h2>Gallery</h2>
            </div>

            @if ($case->images->isNotEmpty())

                <div class="case-gallery-grid">

                    @foreach ($case->images as $image)
                        <figure class="case-gallery-item">

                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->image_path) }}"
                                alt="{{ $image->alt_text }}"
                                loading="lazy"
                            >

                            @if ($image->caption || $image->context_description)
                                <figcaption>
                                    @if ($image->caption)
                                        <strong>{{ $image->caption }}</strong>
                                    @endif

                                    @if ($image->context_description)
                                        <span>{{ $image->context_description }}</span>
                                    @endif
                                </figcaption>
                            @endif

                        </figure>
                    @endforeach

                </div>

            @else

                <p class="case-gallery-empty">
                    No visual records have been added to this case.
                </p>

            @endif

        </section>

        

{{-- 03 / SOURCES --}}
<section class="case-sources-section">

    <div class="case-sources-header">

        <div>
            <p class="case-section-kicker">
                03 / REFERENCES
            </p>

            <h2>Sources & References</h2>

            <p>
                Historical records, academic publications,
                and supporting materials used to document this case.
            </p>
        </div>

        <span class="case-sources-count">
            {{ str_pad($case->sources->count(), 2, '0', STR_PAD_LEFT) }}
            REFERENCES
        </span>

    </div>


    @forelse ($case->sources as $index => $source)

        <article class="case-source-item">

            <div class="case-source-index">
                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
            </div>


            <div class="case-source-content">

                <div class="case-source-meta">

                    <span>
                        {{ ucwords(strtolower(str_replace('_', ' ', $source->source_type))) }}
                    </span>

                    <span class="case-source-traceability">
                        {{ ucwords(strtolower(str_replace('_', ' ', $source->traceability_level))) }}
                    </span>

                </div>


                <h3>{{ $source->title }}</h3>


                <p class="case-source-publication">

                    @if ($source->author)
                        {{ $source->author }}
                    @endif

                    @if ($source->publisher_or_platform)
                        @if ($source->author)
                            ·
                        @endif

                        {{ $source->publisher_or_platform }}
                    @endif

                    @if ($source->published_at)
                        · {{ $source->published_at->format('Y') }}
                    @endif

                </p>


                @if ($source->description)
                    <p class="case-source-description">
                        {{ $source->description }}
                    </p>
                @endif


                @if ($source->pivot->relevance_note)
                    <div class="case-source-relevance">
                        <span>RELEVANCE TO CASE</span>

                        <p>
                            {{ $source->pivot->relevance_note }}
                        </p>
                    </div>
                @endif

                <div class="case-source-footer">

                    @if ($source->url)
                        <a
                            href="{{ $source->url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Open Source →
                        </a>
                    @else
                        <span>
                            Bibliographic reference
                        </span>
                    @endif

                </div>

            </div>

        </article>

    @empty

        <div class="case-sources-empty">

            <p>No references have been added yet.</p>

            <span>
                Supporting materials will appear here as the
                community and administrators contribute to this case.
            </span>

        </div>

   
    @endforelse


</section>


{{-- COMMUNITY CONTRIBUTION --}}
<section class="case-contribution-section">

    <div class="case-contribution-content">

        {{-- Description --}}
        <div class="case-contribution-copy">

            <p class="case-contribution-kicker">
                COMMUNITY PARTICIPATION
            </p>

            <h2>
                Help expand this case.
            </h2>

            <p class="case-contribution-description">
                Every case can hold more than what is currently documented.
                Share additional information, introduce new sources,
                suggest corrections, or contribute visual materials
                to help build a more complete historical record.
            </p>

            <div class="case-contribution-types">

                <span>Additional Information</span>
                <span>New Sources</span>
                <span>Suggested Corrections</span>
                <span>Visual Materials</span>

            </div>

        </div>


        {{-- Action --}}
        <div class="case-contribution-action">

            @auth
                @if (auth()->user()->role === 'MEMBER')

                    <a
                        href="{{ route('member.cases.information.create', $case->slug) }}"
                        class="case-contribution-button"
                    >
                        <span>Contribute to this Case</span>
                        <span class="case-contribution-arrow">→</span>
                    </a>

                @endif
            @else

                <a
                    href="{{ route('login') }}"
                    class="case-contribution-button"
                >
                    <span>Log in to Contribute</span>
                    <span class="case-contribution-arrow">→</span>
                </a>

            @endauth

            <p class="case-contribution-note">
                All submissions are reviewed by Lacuna administrators
                before being integrated into the archive.
            </p>

        </div>

    </div>

</section>


{{-- 04 / THEORIES --}}
<section class="case-theories-section" data-theory-carousel>



{{-- 04 / THEORIES --}}
<section class="case-theories-section" data-theory-carousel>



{{-- 04 / THEORIES --}}
<section class="case-theories-section" data-theory-carousel>

    <div class="case-theories-header">

        <div class="case-theories-heading">
            <p class="case-section-kicker">
                04 / COMMUNITY RESEARCH
            </p>

            <h2>Theories</h2>

            <p>
                Explore possible explanations and hypotheses
                contributed by the Lacuna community.
            </p>
        </div>

        <div class="case-theories-header-actions">

            <div class="case-theory-navigation">

                <button
                    type="button"
                    class="case-theory-nav-button"
                    data-theory-prev
                    aria-label="Previous theories"
                >
                    ←
                </button>

                <button
                    type="button"
                    class="case-theory-nav-button"
                    data-theory-next
                    aria-label="Next theories"
                >
                    →
                </button>

            </div>

            @auth
                @if (auth()->user()->role === 'MEMBER')
                    <a
                        href="{{ route('member.cases.theories.create', $case->slug) }}"
                        class="case-theory-add-link"
                    >
                        <span>+</span>
                        Add a Theory
                    </a>
                @endif
            @else
                <a
                    href="{{ route('login') }}"
                    class="case-theory-add-link"
                >
                    <span>+</span>
                    Contribute
                </a>
            @endauth

        </div>

    </div>


    @php
        $publishedTheories = $case->theories
            ->where('publication_status', 'PUBLISHED');
    @endphp

    @if ($publishedTheories->isNotEmpty())

        <div class="case-theories-track" data-theory-track>

            @foreach ($publishedTheories as $index => $theory)

                <a
                    href="{{ route('theories.show', $theory->slug) }}"
                    class="case-theory-card"
                >

                    <div class="case-theory-card-meta">
                        <span>
                            COMMUNITY THEORY / {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <span>
                            {{ $theory->created_at->format('d M Y') }}
                        </span>
                    </div>

                    <div class="case-theory-card-content">

                        <h3>{{ $theory->title }}</h3>

                        <p>{{ $theory->summary }}</p>

                    </div>

                    <div class="case-theory-card-footer">
                        <span>READ THEORY</span>
                        <span>→</span>
                    </div>

                </a>

            @endforeach

        </div>

    @else

        <p class="case-theories-empty">
            No theories have been submitted for this case yet.
            Be the first to contribute.
        </p>

    @endif

</section>



{{-- 05 / EXPLANATION --}}
<section class="case-explanation-section">

    <div class="case-explanation-header">

        <div>
            <p class="case-section-kicker">
                05 / CURATED FINDINGS
            </p>

            <h2>Explanation</h2>

            <p>
                Explanations reviewed and curated by the
                Lacuna editorial team.
            </p>
        </div>

        <span class="case-explanation-count">
            {{ str_pad($case->explanations->count(), 2, '0', STR_PAD_LEFT) }}
            ACTIVE EXPLANATION
        </span>

    </div>


    {{-- Published Explanations --}}
    @forelse ($case->explanations as $explanation)

        <article class="case-explanation-article">

            <div class="case-explanation-meta">

                <span>CURATED EXPLANATION</span>

                @if ($explanation->published_at)
                    <span>
                        PUBLISHED
                        {{ $explanation->published_at->format('d M Y') }}
                    </span>
                @endif

            </div>


            <h3>{{ $explanation->title }}</h3>


            <div class="case-explanation-curator">
                Curated by
                <strong>
                    {{ $explanation->curator?->name
                        ?? $explanation->curator?->username
                        ?? 'Lacuna Administrator' }}
                </strong>
            </div>


            <div class="case-explanation-body">
                {!! nl2br(e($explanation->body)) !!}
            </div>


            {{-- Supporting Sources --}}
            @if ($explanation->sources->isNotEmpty())

                <div class="case-explanation-sources">

                    <p class="case-section-kicker">
                        SUPPORTING REFERENCES
                    </p>

                    @foreach ($explanation->sources as $source)

                        <div class="case-explanation-source">

                            <h4>{{ $source->title }}</h4>

                            <p class="case-explanation-source-meta">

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
                                <p class="case-explanation-source-description">
                                    {{ $source->description }}
                                </p>
                            @endif

                            @if ($source->pivot->relevance_note)
                                <div class="case-explanation-source-relevance">
                                    <strong>RELEVANCE</strong>

                                    <p>
                                        {{ $source->pivot->relevance_note }}
                                    </p>
                                </div>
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

                </div>

            @endif

        </article>

    @empty

        <div class="case-explanation-empty">

            <p>No curated explanation yet.</p>

            <span>
                A reviewed explanation will appear here
                once it has been approved by an Administrator.
            </span>

        </div>

    @endforelse


    {{-- Member Submission Action --}}
    <div class="case-explanation-actions">

        @auth
            @if (auth()->user()->role === 'MEMBER')

                <a
                    href="{{ route('member.cases.explanations.create', $case->slug) }}"
                    class="case-explanation-add-link"
                >
                    + Submit an Explanation
                </a>

            @endif
        @else

            <a
                href="{{ route('login') }}"
                class="case-explanation-add-link"
            >
                Log in to contribute
            </a>

        @endauth

    </div>

</section>


{{-- 06 / CASE DISCUSSION --}}
<section class="case-discussion-section" id="case-discussion">

    <div class="case-discussion-heading">

        <p class="case-section-kicker">
            06 / COMMUNITY DISCUSSION
        </p>

        <h2>Case Discussion</h2>

        <p>
            Discuss this event, share additional context,
            and exchange information with the community.
        </p>

    </div>


    {{-- Success Message --}}
    @if (session('success'))
        <div class="case-discussion-feedback">
            {{ session('success') }}
        </div>
    @endif


    {{-- Comment Form --}}
    @auth
        @if (auth()->user()->role === 'MEMBER')

            <form
                action="{{ route('member.cases.comments.store', $case->slug) }}"
                method="POST"
                class="case-comment-form"
            >
                @csrf

                <label for="case-comment-body">
                    Start a discussion
                </label>

                <textarea
                    id="case-comment-body"
                    name="body"
                    rows="4"
                    maxlength="3000"
                    minlength="2"
                    placeholder="Share your thoughts about this case..."
                    required
                >{{ old('body') }}</textarea>

                @error('body')
                    <p class="case-comment-error">{{ $message }}</p>
                @enderror

                <div class="case-comment-form-footer">

                    <span>Maximum 3,000 characters</span>

                    <button type="submit">
                        Post Comment →
                    </button>

                </div>

            </form>

        @endif
    @else

        <div class="case-discussion-login">
            <p>
                Want to participate in the discussion?
                <a href="{{ route('login') }}">Log in to comment.</a>
            </p>
        </div>

    @endauth


    {{-- Community Comments --}}
    <div class="case-comments-list">

        <div class="case-comments-list-heading">

            <h3>Community Comments</h3>

            <span>
                {{ $comments->total() }}
                {{ $comments->total() === 1 ? 'COMMENT' : 'COMMENTS' }}
            </span>

        </div>


        @forelse ($comments as $comment)

            <article class="case-comment">

                <div class="case-comment-meta">

                    <strong>
                        {{ $comment->user?->username ?? 'Member' }}
                    </strong>

                    <span>
                        {{ $comment->created_at?->format('d M Y, H:i') }}
                    </span>

                </div>

                <div class="case-comment-body">
                    {!! nl2br(e($comment->body)) !!}
                </div>

            </article>

        @empty

            <div class="case-comments-empty">
                <p>No comments yet.</p>
                <span>
                    Be the first to start the discussion.
                </span>
            </div>

        @endforelse


        {{-- Pagination --}}
        @if ($comments->hasPages())

            <div class="case-comments-pagination">
                {{ $comments->links() }}
            </div>

        @endif

    </div>

</section>



@endsection

