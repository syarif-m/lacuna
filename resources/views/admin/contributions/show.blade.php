@extends('layouts.app')

@section('title', 'Review Case Submission | Lacuna')

@section('content')

<main class="admin-review-page">

    <div class="admin-review-inner">

        @if ($errors->any())
            <div class="admin-flash admin-flash-error">
                <strong>Review could not be completed.</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- BREADCRUMB --}}
        <nav class="admin-review-breadcrumb">
            <a href="{{ route('admin.dashboard') }}">
                Admin Dashboard
            </a>

            <span>/</span>

            <span>Case Review</span>
        </nav>


        {{-- HEADER --}}
        <header class="admin-review-header">

            <div>
                <p class="admin-kicker">
                    LACUNA / CONTRIBUTION REVIEW
                </p>

                <h1>
                    Review <em>Submission.</em>
                </h1>

                <p class="admin-review-description">
                    Examine the submitted information before
                    making a publication decision.
                </p>
            </div>

            <span class="admin-pending-label">
                PENDING REVIEW
            </span>

        </header>


        {{-- SUBMISSION INFORMATION --}}
        <section class="review-submission-meta">

            <div>
                <span>SUBMITTED BY</span>
                <strong>
                    {{ $submission->submitter?->name ?? 'Unknown member' }}
                </strong>
            </div>

            <div>
                <span>SUBMITTED AT</span>
                <strong>
                    {{ $submission->submitted_at?->format('d M Y, H:i') ?? 'Unavailable' }}
                </strong>
            </div>

            <div>
                <span>CONTRIBUTION ID</span>
                <strong>
                    #{{ $submission->id }}
                </strong>
            </div>

        </section>


        {{-- PROPOSED CASE CONTENT --}}
        <section class="review-section">

            <div class="review-section-heading">
                <span>01 — CASE INFORMATION</span>
                <span>PROPOSED CONTENT</span>
            </div>

            <div class="review-case-content">

                <p class="review-content-label">
                    PROPOSED TITLE
                </p>

                <h2>
                    {{ $submission->caseData->proposed_title }}
                </h2>


                <div class="review-content-block">
                    <p class="review-content-label">
                        SHORT DESCRIPTION
                    </p>

                    <p>
                        {{ $submission->caseData->proposed_summary }}
                    </p>
                </div>


                <div class="review-content-block review-central-mystery">
                    <p class="review-content-label">
                        CENTRAL MYSTERY
                    </p>

                    <h3>
                        {{ $submission->caseData->central_mystery }}
                    </h3>
                </div>


                <div class="review-content-block">
                    <p class="review-content-label">
                        OVERVIEW
                    </p>

                    @if ($submission->caseData->overview_content)
                        <div class="review-overview-text">
                            {{ $submission->caseData->overview_content }}
                        </div>
                    @else
                        <p class="review-muted">
                            No overview provided.
                        </p>
                    @endif
                </div>

            </div>

        </section>


        {{-- CLASSIFICATION --}}
        <section class="review-section">

            <div class="review-section-heading">
                <span>02 — CLASSIFICATION</span>
                <span>SUBMITTED TAGS</span>
            </div>

            <div class="review-tags">

                @forelse ($submission->tags as $tag)
                    <span>{{ $tag->name }}</span>
                @empty
                    <p class="review-muted">
                        No classification tags submitted.
                    </p>
                @endforelse

            </div>

        </section>


        {{-- STATUS SUGGESTIONS --}}
        <section class="review-section">

            <div class="review-section-heading">
                <span>03 — SUGGESTED STATUSES</span>
                <span>MEMBER PROPOSAL</span>
            </div>

            <div class="review-status-grid">

                <div class="review-status-item">
                    <span>VERIFICATION STATUS</span>

                    <strong>
                        {{ $verificationStatus?->name ?? 'Unavailable' }}
                    </strong>
                </div>

                <div class="review-status-item">
                    <span>EXPLANATION STATUS</span>

                    <strong>
                        {{ $explanationStatus?->name ?? 'Unavailable' }}
                    </strong>
                </div>

            </div>

        </section>

        {{-- SOURCES & REFERENCES --}}
        <section class="review-section">

            <div class="review-section-heading">
                <span>04 — SOURCES & REFERENCES</span>

                <span>
                    {{ $submission->sources->count() }} REFERENCES
                </span>
            </div>

            @forelse ($submission->sources as $source)

                <article class="review-source-item">

                    <div class="review-source-header">
                        <h3>{{ $source->title }}</h3>

                        <span>
                            {{ str_replace('_', ' ', $source->traceability_level) }}
                        </span>
                    </div>

                    <div class="review-source-meta">

                        <span>
                            TYPE:
                            {{ str_replace('_', ' ', $source->source_type) }}
                        </span>

                        @if ($source->author)
                            <span>
                                AUTHOR: {{ $source->author }}
                            </span>
                        @endif

                        @if ($source->publisher_or_platform)
                            <span>
                                PUBLISHER: {{ $source->publisher_or_platform }}
                            </span>
                        @endif

                        @if ($source->published_at)
                            <span>
                                PUBLISHED: {{ $source->published_at->format('d M Y') }}
                            </span>
                        @endif

                    </div>

                    @if ($source->url)
                        <a
                            href="{{ $source->url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="review-source-link"
                        >
                            Open source ↗
                        </a>
                    @endif

                    @if ($source->description)
                        <p class="review-source-description">
                            {{ $source->description }}
                        </p>
                    @endif

                    @if ($source->pivot->relevance_note)
                        <div class="review-source-relevance">

                            <span>RELEVANCE TO CASE</span>

                            <p>
                                {{ $source->pivot->relevance_note }}
                            </p>

                        </div>
                    @endif

                </article>

            @empty

                <p class="review-muted">
                    No sources or references were submitted.
                </p>

            @endforelse

        </section>

        {{-- IMAGES --}}
        <section class="review-section">

            <div class="review-section-heading">
                <span>04 — VISUAL MATERIALS</span>
                <span>
                    {{ $submission->images->count() }} ATTACHMENTS
                </span>
            </div>

            @if ($submission->images->isNotEmpty())

                <div class="review-image-grid">

                    @foreach ($submission->images as $image)

                        <article class="review-image-item">

                            <a
                                href="{{ route('admin.contributions.images.show', [
                                    'contribution' => $submission->id,
                                    'image' => $image->id
                                ]) }}"
                                target="_blank"
                                rel="noopener"
                            >
                                <img
                                    src="{{ route('admin.contributions.images.show', [
                                        'contribution' => $submission->id,
                                        'image' => $image->id
                                    ]) }}"
                                    alt="{{ $image->alt_text }}"
                                >
                            </a>

                            <div class="review-image-information">

                                <p class="review-content-label">
                                    ALT TEXT
                                </p>

                                <p>{{ $image->alt_text }}</p>

                                @if ($image->caption)
                                    <p class="review-content-label">
                                        CAPTION
                                    </p>

                                    <p>{{ $image->caption }}</p>
                                @endif

                                @if ($image->context_description)
                                    <p class="review-content-label">
                                        CONTEXT
                                    </p>

                                    <p>{{ $image->context_description }}</p>
                                @endif

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <p class="review-muted">
                    No images attached to this submission.
                </p>

            @endif

        </section>

        {{-- REVIEW DECISION --}}
<section class="review-decision-section">

    <div class="review-section-heading">
        <span>05 — REVIEW DECISION</span>
        <span>ADMINISTRATIVE ACTION</span>
    </div>

    {{-- Approve and publish --}}
    <div class="review-decision-card review-approve-card">

        <div>
            <h3>Approve & Publish</h3>

            <p>
                Approving this submission will create a published
                Case in the public Lacuna archive.
            </p>
        </div>

        <form
            method="POST"
            action="{{ route('admin.contributions.approve', $submission->id) }}"
        >
            @csrf

            <label for="approve-note">
                Review note (optional)
            </label>

            <textarea
                id="approve-note"
                name="review_note"
                rows="3"
                maxlength="5000"
                placeholder="Add an internal review note..."
            >{{ old('review_note') }}</textarea>

            <button type="submit" class="review-approve-button">
                Approve & Publish →
            </button>
        </form>

    </div>


    {{-- Reject --}}
    <div class="review-decision-card review-reject-card">

        <div>
            <h3>Reject Submission</h3>

            <p>
                Reject this contribution and provide a reason
                explaining the decision.
            </p>
        </div>

        <form
            method="POST"
            action="{{ route('admin.contributions.reject', $submission->id) }}"
        >
            @csrf

            <label for="reject-note">
                Reason for rejection <span>*</span>
            </label>

            <textarea
                id="reject-note"
                name="review_note"
                rows="4"
                maxlength="5000"
                required
                placeholder="Explain why this submission cannot be accepted..."
            >{{ old('review_note') }}</textarea>

            <button type="submit" class="review-reject-button">
                Reject Submission
            </button>
        </form>

    </div>

</section>

        {{-- FOOTER NAVIGATION --}}
        <div class="review-page-actions">

            <a href="{{ route('admin.dashboard') }}">
                ← Back to Dashboard
            </a>

            <span>
                REVIEW DECISION ACTIONS WILL BE AVAILABLE NEXT
            </span>

        </div>

    </div>

</main>

@endsection