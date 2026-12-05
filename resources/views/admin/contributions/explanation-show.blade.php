
@extends('layouts.app')

@section('title', 'Review Explanation Submission | Lacuna')

@section('content')

<main class="admin-review-page">

    <div class="admin-review-inner">

        {{-- ERROR MESSAGE --}}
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

            <span>Explanation Review</span>

        </nav>


        {{-- HEADER --}}
        <header class="admin-review-header">

            <div>

                <p class="admin-kicker">
                    LACUNA / CONTRIBUTION REVIEW
                </p>

                <h1>
                    Review <em>Explanation.</em>
                </h1>

                <p class="admin-review-description">
                    Examine the proposed explanation and its
                    supporting references before publication.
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


        {{-- TARGET CASE --}}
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


        {{-- PROPOSED EXPLANATION --}}
        <section class="review-section">

            <div class="review-section-heading">
                <span>02 — PROPOSED EXPLANATION</span>
                <span>MEMBER SUBMISSION</span>
            </div>

            <div class="review-case-content">

                <p class="review-content-label">
                    EXPLANATION TITLE
                </p>

                <h2>
                    {{ $submission->explanationData->proposed_title }}
                </h2>

                <div class="review-content-block">

                    <p class="review-content-label">
                        EXPLANATION BODY
                    </p>

                    <div class="review-overview-text">
                        {!! nl2br(e($submission->explanationData->proposed_body)) !!}
                    </div>

                </div>

            </div>

        </section>


        {{-- SOURCES --}}
        <section class="review-section">

            <div class="review-section-heading">

                <span>03 — SOURCES & REFERENCES</span>

                <span>
                    {{ $submission->sources->where('pivot.section_type', 'EXPLANATION')->count() }}
                    REFERENCES
                </span>

            </div>

            @forelse (
                $submission->sources->where('pivot.section_type', 'EXPLANATION')
                as $source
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


                    @if ($source->description)
                        <p class="review-source-description">
                            {{ $source->description }}
                        </p>
                    @endif


                    @if ($source->pivot->relevance_note)

                        <div class="review-source-relevance">

                            <span>RELEVANCE TO EXPLANATION</span>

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
                            class="review-source-link"
                        >
                            Open source ↗
                        </a>
                    @endif

                </article>

            @empty

                <p class="review-muted">
                    No sources or references were submitted.
                </p>

            @endforelse

        </section>


        {{-- REVIEW DECISION --}}
        <section class="review-decision-section">

            <div class="review-section-heading">

                <span>04 — REVIEW DECISION</span>

                <span>ADMINISTRATIVE ACTION</span>

            </div>


            {{-- APPROVE --}}
            <div class="review-decision-card review-approve-card">

                <div>

                    <h3>Approve & Publish</h3>

                    <p>
                        Approving this submission will publish the
                        Explanation as the active curated explanation
                        for the selected Case. Any previous active
                        Explanation will become superseded.
                    </p>

                </div>

                <form
                    method="POST"
                    action="{{ route('admin.contributions.approve', $submission->id) }}"
                >
                    @csrf

                    <div class="review-explanation-status-field">

                        <label for="explanation_status_tag_id">
                            Explanation Status After Publication
                            <span>*</span>
                        </label>

                        <p>
                            Determine how much of the Case's central mystery
                            has been addressed by this Explanation.
                        </p>

                        <select
                            id="explanation_status_tag_id"
                            name="explanation_status_tag_id"
                            required
                        >
                            <option value="">
                                Select explanation status
                            </option>

                            @foreach ($explanationStatuses as $status)

                                <option
                                    value="{{ $status->id }}"
                                    @selected(
                                        old('explanation_status_tag_id') == $status->id
                                    )
                                >
                                    {{ $status->name }}
                                </option>

                            @endforeach

                        </select>

                        @error('explanation_status_tag_id')
                            <p class="review-form-error">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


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

                    <button
                        type="submit"
                        class="review-approve-button"
                    >
                        Approve & Publish →
                    </button>

                </form>

            </div>


            {{-- REJECT --}}
            <div class="review-decision-card review-reject-card">

                <div>

                    <h3>Reject Submission</h3>

                    <p>
                        Reject this proposed explanation and provide
                        a reason for the decision.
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
                        placeholder="Explain why this explanation cannot be accepted..."
                    >{{ old('review_note') }}</textarea>

                    <button
                        type="submit"
                        class="review-reject-button"
                    >
                        Reject Submission
                    </button>

                </form>

            </div>

        </section>


        {{-- FOOTER --}}
        <div class="review-page-actions">

            <a href="{{ route('admin.dashboard') }}">
                ← Back to Dashboard
            </a>

            <span>
                EXPLANATION REVIEW
            </span>

        </div>

    </div>

</main>

@endsection
