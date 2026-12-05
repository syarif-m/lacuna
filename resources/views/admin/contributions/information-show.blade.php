
@extends('layouts.app')

@section('title', 'Review Information Contribution | Lacuna')

@section('content')

@php
    $data = $submission->informationData;

    $typeLabels = [
        'ADD_INFORMATION' => 'Add Information',
        'ADD_SOURCES' => 'Add Sources',
        'SUGGEST_CORRECTION' => 'Suggest Correction',
        'ADD_VISUAL_MATERIALS' => 'Add Visual Materials',
    ];
@endphp

<main class="admin-review-page">

    <div class="admin-review-inner">

        {{-- Errors --}}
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


        {{-- Breadcrumb --}}
        <nav class="admin-review-breadcrumb">

            <a href="{{ route('admin.dashboard') }}">
                Admin Dashboard
            </a>

            <span>/</span>

            <span>Information Review</span>

        </nav>


        {{-- Header --}}
        <header class="admin-review-header">

            <div>

                <p class="admin-kicker">
                    LACUNA / CONTRIBUTION REVIEW
                </p>

                <h1>
                    Review <em>Information.</em>
                </h1>

                <p class="admin-review-description">
                    Examine this proposed update before integrating
                    it into the published Case.
                </p>

            </div>

            <span class="admin-pending-label">
                PENDING REVIEW
            </span>

        </header>


        {{-- Submission Information --}}
        <section class="review-submission-meta">

            <div>
                <span>SUBMITTED BY</span>

                <strong>
                    {{ $submission->submitter?->name
                        ?? $submission->submitter?->username
                        ?? 'Unknown member' }}
                </strong>
            </div>

            <div>
                <span>SUBMITTED AT</span>

                <strong>
                    {{ $submission->submitted_at?->format('d M Y, H:i')
                        ?? 'Unavailable' }}
                </strong>
            </div>

            <div>
                <span>CONTRIBUTION ID</span>

                <strong>#{{ $submission->id }}</strong>
            </div>

        </section>


        {{-- Target Case --}}
        <section class="review-section">

            <div class="review-section-heading">
                <span>01 — TARGET CASE</span>
                <span>RELATED DOCUMENTATION</span>
            </div>

            <div class="review-case-content">

                <h2>
                    {{ $submission->targetCase->title }}
                </h2>

                @if ($submission->targetCase->central_mystery)

                    <div class="review-content-block review-central-mystery">

                        <p class="review-content-label">
                            CENTRAL MYSTERY
                        </p>

                        <h3>
                            {{ $submission->targetCase->central_mystery }}
                        </h3>

                    </div>

                @endif

                <a
                    href="{{ route('cases.show', $submission->targetCase->slug) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="review-source-link"
                >
                    View Case →
                </a>

            </div>

        </section>


        {{-- Contribution Type --}}
        <section class="review-section">

            <div class="review-section-heading">
                <span>02 — CONTRIBUTION TYPE</span>
                <span>MEMBER PROPOSAL</span>
            </div>

            <div class="review-case-content">

                <p class="review-content-label">
                    INFORMATION TYPE
                </p>

                <h2>
                    {{ $typeLabels[$data->information_type]
                        ?? $data->information_type }}
                </h2>

                <div class="review-content-block">

                    <p class="review-content-label">
                        SUBJECT
                    </p>

                    <h3>{{ $data->subject }}</h3>

                </div>

                <div class="review-content-block">

                    <p class="review-content-label">
                        PROPOSED INFORMATION
                    </p>

                    <div class="review-overview-text">
                        {!! nl2br(e($data->information_content)) !!}
                    </div>

                </div>

                @if ($data->context_note)

                    <div class="review-content-block">

                        <p class="review-content-label">
                            CONTEXT / REASON
                        </p>

                        <div class="review-overview-text">
                            {!! nl2br(e($data->context_note)) !!}
                        </div>

                    </div>

                @endif

            </div>

        </section>


        {{-- Sources --}}
        <section class="review-section">

            <div class="review-section-heading">

                <span>03 — SOURCES & REFERENCES</span>

                <span>
                    {{ $submission->sources->where(
                        'pivot.section_type',
                        'INFORMATION_OVERVIEW'
                    )->count() }}
                    REFERENCES
                </span>

            </div>

            @forelse (
                $submission->sources->where(
                    'pivot.section_type',
                    'INFORMATION_OVERVIEW'
                ) as $source
            )

                <article class="review-source-item">

                    <div class="review-source-header">

                        <h3>{{ $source->title }}</h3>

                        <span>
                            {{ str_replace('_', ' ', $source->traceability_level) }}
                        </span>

                    </div>

                    <div class="review-source-meta">

                        <span>
                            TYPE: {{ str_replace('_', ' ', $source->source_type) }}
                        </span>

                        @if ($source->author)
                            <span>AUTHOR: {{ $source->author }}</span>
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

                    @if ($source->description)
                        <p class="review-source-description">
                            {{ $source->description }}
                        </p>
                    @endif

                    @if ($source->pivot->relevance_note)

                        <div class="review-source-relevance">

                            <span>RELEVANCE TO CONTRIBUTION</span>

                            <p>{{ $source->pivot->relevance_note }}</p>

                        </div>

                    @endif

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

                </article>

            @empty

                <p class="review-muted">
                    No supporting sources were submitted.
                </p>

            @endforelse

        </section>


        {{-- Visual Materials --}}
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
                                    'image' => $image->id,
                                ]) }}"
                                target="_blank"
                                rel="noopener"
                            >
                                <img
                                    src="{{ route('admin.contributions.images.show', [
                                        'contribution' => $submission->id,
                                        'image' => $image->id,
                                    ]) }}"
                                    alt="{{ $image->alt_text }}"
                                >
                            </a>

                            <div class="review-image-information">

                                <p class="review-content-label">ALT TEXT</p>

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
                    No visual materials were submitted.
                </p>

            @endif

        </section>


        {{-- Integration Decision --}}
        <section class="review-decision-section">

            <div class="review-section-heading">
                <span>05 — EDITORIAL DECISION</span>
                <span>ADMINISTRATIVE ACTION</span>
            </div>


            {{-- Integration --}}
            <div class="review-decision-card review-approve-card">

                <div>

                    <h3>Integrate Contribution</h3>

                    <p>
                        Integrate the proposed information into the
                        existing Case documentation. The contribution
                        will be marked as INTEGRATED.
                    </p>

                </div>

                <form
                    method="POST"
                    action="{{ route('admin.contributions.integrate', $submission->id) }}"
                >
                    @csrf


                    {{-- ADD INFORMATION --}}
                    
{{-- CASE OVERVIEW EDITORIAL --}}
@if (in_array($data->information_type, [
    'ADD_INFORMATION',
    'SUGGEST_CORRECTION'
], true))

    {{-- Existing Overview --}}
    <div class="information-review-field">

        <label>
            Current Case Overview
        </label>

        <div class="information-current-overview">
            {!! nl2br(e(
                $submission->targetCase->overview_content
                ?? 'No Overview has been provided.'
            )) !!}
        </div>

    </div>


    {{-- Admin Editorial --}}
    <div class="information-review-field">

        <label for="updated-overview">
            Editorial — Complete Case Overview <span>*</span>
        </label>

        <textarea
            id="updated-overview"
            name="updated_overview_content"
            rows="18"
            required
            minlength="10"
            maxlength="100000"
        >{{ old(
            'updated_overview_content',
            $submission->targetCase->overview_content ?? ''
        ) }}</textarea>

        <p>
            This editor contains the complete existing Case Overview.
            Integrate the member's proposed information wherever it
            fits naturally within the documentation.

            You may reorganize paragraphs, revise sentences, and
            improve the overall flow while preserving accurate
            historical information.

            The entire content of this editor will replace the
            published Case Overview after integration.
        </p>

    </div>

@endif



                    <label for="integrate-note">
                        Editorial Note (optional)
                    </label>

                    <textarea
                        id="integrate-note"
                        name="review_note"
                        rows="3"
                        maxlength="5000"
                        placeholder="Add an internal editorial note..."
                    >{{ old('review_note') }}</textarea>


                    <button
                        type="submit"
                        class="review-approve-button"
                    >
                        Integrate Contribution →
                    </button>

                </form>

            </div>


            {{-- NOT USED --}}
            <div class="review-decision-card review-reject-card">

                <div>

                    <h3>Mark as Not Used</h3>

                    <p>
                        Do not integrate this contribution into the
                        published Case. A reason is required.
                    </p>

                </div>

                <form
                    method="POST"
                    action="{{ route('admin.contributions.not-used', $submission->id) }}"
                >
                    @csrf

                    <label for="not-used-note">
                        Reason for Not Using <span>*</span>
                    </label>

                    <textarea
                        id="not-used-note"
                        name="review_note"
                        rows="4"
                        maxlength="5000"
                        minlength="5"
                        required
                        placeholder="Explain why this contribution will not be integrated..."
                    >{{ old('review_note') }}</textarea>

                    <button
                        type="submit"
                        class="review-reject-button"
                    >
                        Mark as Not Used
                    </button>

                </form>

            </div>

        </section>


        {{-- Footer --}}
        <div class="review-page-actions">

            <a href="{{ route('admin.dashboard') }}">
                ← Back to Dashboard
            </a>

            <span>INFORMATION CONTRIBUTION REVIEW</span>

        </div>

    </div>

</main>

@endsection
