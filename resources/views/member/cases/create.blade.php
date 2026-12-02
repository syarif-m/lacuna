@extends('layouts.app')

@section('content')

<div class="case-submission-page">
    <div class="case-submission-inner">

        {{-- Breadcrumb --}}
        <nav class="case-submission-breadcrumb">
            <a href="{{ route('member.dashboard') }}">Dashboard</a>
            <span>/</span>
            <span>Submit a Case</span>
        </nav>

        {{-- Header --}}
        <header class="case-submission-header">
            <p class="submission-kicker">LACUNA / CONTRIBUTION</p>

            <h1>Document a Mystery.</h1>

            <p>
                Contribute a new case to the archive. Your submission
                will be reviewed by an Admin before publication.
            </p>
        </header>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="submission-errors">
                <strong>There are some issues with your submission:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('member.cases.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="case-submission-form"
        >
            @csrf

            {{-- Basic Information --}}
            <section class="submission-section">

                <div class="submission-section-heading">
                    <p class="submission-kicker">01 / BASIC INFORMATION</p>
                    <h2>Case Details</h2>
                    <p>Introduce the mystery you want to document.</p>
                </div>

                <div class="submission-field">
                    <label for="proposed_title">Case Title *</label>

                    <input
                        type="text"
                        id="proposed_title"
                        name="proposed_title"
                        value="{{ old('proposed_title') }}"
                        placeholder="e.g. The Dancing Plague of 1518"
                        maxlength="255"
                        required
                    >
                </div>

                <div class="submission-field">
                    <label for="proposed_summary">Short Description *</label>

                    <textarea
                        id="proposed_summary"
                        name="proposed_summary"
                        rows="3"
                        placeholder="A concise introduction to this mystery..."
                        required
                    >{{ old('proposed_summary') }}</textarea>

                    <small>
                        A brief introduction that will help visitors understand the case.
                    </small>
                </div>

                <div class="submission-field">
                    <label for="central_mystery">Central Mystery *</label>

                    <textarea
                        id="central_mystery"
                        name="central_mystery"
                        rows="3"
                        placeholder="What is the main unanswered question?"
                        required
                    >{{ old('central_mystery') }}</textarea>

                    <small>
                        State the central question that makes this case mysterious.
                    </small>
                </div>

                <div class="submission-field">
                    <label for="overview_content">Overview</label>

                    <textarea
                        id="overview_content"
                        name="overview_content"
                        rows="8"
                        placeholder="Document the known information, timeline, background, and relevant details..."
                    >{{ old('overview_content') }}</textarea>

                    <small>
                        Provide factual background and known information.
                        Leave theories and speculation for separate contributions.
                    </small>
                </div>

            </section>

            {{-- Sources and References --}}
            <section class="submission-section">

                <div class="submission-section-heading">
                    <p class="submission-kicker">02 / SOURCES & REFERENCES</p>

                    <h2>Supporting Sources</h2>

                    <p>
                        Provide references that support the documented
                        information in your Case.
                    </p>

                    <small>
                        You can provide up to three sources. Direct links,
                        bibliographic references, and source leads are accepted.
                    </small>
                </div>


                @foreach (range(0, 2) as $index)

                    <div class="submission-source-entry">

                        <div class="submission-source-heading">
                            <span>REFERENCE {{ sprintf('%02d', $index + 1) }}</span>
                            <span>OPTIONAL</span>
                        </div>

                        {{-- Source Title --}}
                        <div class="submission-field">
                            <label for="source_title_{{ $index }}">
                                Source Title
                            </label>

                            <input
                                type="text"
                                id="source_title_{{ $index }}"
                                name="sources[{{ $index }}][title]"
                                value="{{ old("sources.$index.title") }}"
                                maxlength="255"
                                placeholder="Title of the book, article, document, or website..."
                            >
                        </div>

                        {{-- Source Type --}}
                        <div class="submission-field">
                            <label for="source_type_{{ $index }}">
                                Source Type
                            </label>

                            <select
                                id="source_type_{{ $index }}"
                                name="sources[{{ $index }}][source_type]"
                            >
                                <option value="">Select source type</option>

                                <option value="BOOK"
                                    @selected(old("sources.$index.source_type") === 'BOOK')>
                                    Book
                                </option>

                                <option value="ACADEMIC_ARTICLE"
                                    @selected(old("sources.$index.source_type") === 'ACADEMIC_ARTICLE')>
                                    Academic Article / Paper
                                </option>

                                <option value="NEWS_ARTICLE"
                                    @selected(old("sources.$index.source_type") === 'NEWS_ARTICLE')>
                                    News Article
                                </option>

                                <option value="HISTORICAL_RECORD"
                                    @selected(old("sources.$index.source_type") === 'HISTORICAL_RECORD')>
                                    Historical Record
                                </option>

                                <option value="WEBSITE"
                                    @selected(old("sources.$index.source_type") === 'WEBSITE')>
                                    Website
                                </option>

                                <option value="VIDEO"
                                    @selected(old("sources.$index.source_type") === 'VIDEO')>
                                    Video / Documentary
                                </option>

                                <option value="OTHER"
                                    @selected(old("sources.$index.source_type") === 'OTHER')>
                                    Other
                                </option>

                            </select>
                        </div>

                        {{-- Traceability --}}
                        <div class="submission-field">
                            <label for="source_traceability_{{ $index }}">
                                Traceability Level
                            </label>

                            <select
                                id="source_traceability_{{ $index }}"
                                name="sources[{{ $index }}][traceability_level]"
                            >
                                <option value="">Select traceability level</option>

                                <option value="DIRECT_LINK"
                                    @selected(old("sources.$index.traceability_level") === 'DIRECT_LINK')>
                                    Direct Link
                                </option>

                                <option value="BIBLIOGRAPHIC_LOCATOR"
                                    @selected(old("sources.$index.traceability_level") === 'BIBLIOGRAPHIC_LOCATOR')>
                                    Bibliographic Locator
                                </option>

                                <option value="SOURCE_LEAD"
                                    @selected(old("sources.$index.traceability_level") === 'SOURCE_LEAD')>
                                    Source Lead
                                </option>
                            </select>

                            <small>
                                Direct Link requires a URL. Bibliographic Locator
                                identifies a source through publication details.
                                Source Lead indicates a reference that requires
                                further tracing.
                            </small>
                        </div>

                        {{-- Author and Publisher --}}
                        <div class="submission-status-grid">

                            <div class="submission-field">
                                <label for="source_author_{{ $index }}">
                                    Author
                                </label>

                                <input
                                    type="text"
                                    id="source_author_{{ $index }}"
                                    name="sources[{{ $index }}][author]"
                                    value="{{ old("sources.$index.author") }}"
                                    maxlength="255"
                                    placeholder="Author or organization..."
                                >
                            </div>

                            <div class="submission-field">
                                <label for="source_publisher_{{ $index }}">
                                    Publisher / Platform
                                </label>

                                <input
                                    type="text"
                                    id="source_publisher_{{ $index }}"
                                    name="sources[{{ $index }}][publisher_or_platform]"
                                    value="{{ old("sources.$index.publisher_or_platform") }}"
                                    maxlength="255"
                                    placeholder="Publisher, journal, or platform..."
                                >
                            </div>

                        </div>

                        {{-- Publication Date --}}
                        <div class="submission-field">
                            <label for="source_date_{{ $index }}">
                                Publication Date
                            </label>

                            <input
                                type="date"
                                id="source_date_{{ $index }}"
                                name="sources[{{ $index }}][published_at]"
                                value="{{ old("sources.$index.published_at") }}"
                            >
                        </div>

                        {{-- URL --}}
                        <div class="submission-field">
                            <label for="source_url_{{ $index }}">
                                Source URL
                            </label>

                            <input
                                type="url"
                                id="source_url_{{ $index }}"
                                name="sources[{{ $index }}][url]"
                                value="{{ old("sources.$index.url") }}"
                                placeholder="https://..."
                            >
                        </div>

                        {{-- Description --}}
                        <div class="submission-field">
                            <label for="source_description_{{ $index }}">
                                Source Description
                            </label>

                            <textarea
                                id="source_description_{{ $index }}"
                                name="sources[{{ $index }}][description]"
                                rows="2"
                                placeholder="Briefly describe the contents of this source..."
                            >{{ old("sources.$index.description") }}</textarea>
                        </div>

                        {{-- Relevance Note --}}
                        <div class="submission-field">
                            <label for="source_relevance_{{ $index }}">
                                Relevance to This Case
                            </label>

                            <textarea
                                id="source_relevance_{{ $index }}"
                                name="sources[{{ $index }}][relevance_note]"
                                rows="2"
                                placeholder="Explain which information this source supports..."
                            >{{ old("sources.$index.relevance_note") }}</textarea>
                        </div>

                    </div>

                @endforeach

            </section>

            {{-- Classification --}}
            <section class="submission-section">

                <div class="submission-section-heading">
                    <p class="submission-kicker">02 / CLASSIFICATION</p>
                    <h2>Classify the Case</h2>
                    <p>Select at least one classification.</p>
                </div>

                <div class="submission-classification-list">

                    @foreach ($classifications as $tag)
                        <label class="submission-checkbox">

                            <input
                                type="checkbox"
                                name="tags[]"
                                value="{{ $tag->id }}"
                                @checked(in_array(
                                    $tag->id,
                                    old('tags', [])
                                ))
                            >

                            <span>{{ $tag->name }}</span>

                        </label>
                    @endforeach

                </div>


            </section>

            {{-- Suggested Statuses --}}
            <section class="submission-section">

                <div class="submission-section-heading">
                    <p class="submission-kicker">03 / SUGGESTED STATUS</p>
                    <h2>Current Understanding</h2>
                    <p>
                        Suggest how the case should initially be classified.
                        Admin may review these selections.
                    </p>
                </div>

                <div class="submission-status-grid">

                    <div class="submission-field">
                        <label for="suggested_verification_status_tag_id">
                            Verification Status *
                        </label>

                        <select
                            name="suggested_verification_status_tag_id"
                            id="suggested_verification_status_tag_id"
                            required
                        >
                            <option value="">Select verification status</option>

                            @foreach ($verificationStatuses as $tag)
                                <option
                                    value="{{ $tag->id }}"
                                    @selected(old('suggested_verification_status_tag_id') == $tag->id)
                                >
                                    {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="submission-field">
                        <label for="suggested_explanation_status_tag_id">
                            Explanation Status *
                        </label>

                        <select
                            name="suggested_explanation_status_tag_id"
                            id="suggested_explanation_status_tag_id"
                            required
                        >
                            <option value="">Select explanation status</option>

                            @foreach ($explanationStatuses as $tag)
                                <option
                                    value="{{ $tag->id }}"
                                    @selected(old('suggested_explanation_status_tag_id') == $tag->id)
                                >
                                    {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

            </section>

            {{-- Gallery --}}
            <section class="submission-section">

                <div class="submission-section-heading">
                    <p class="submission-kicker">04 / VISUAL RECORDS</p>
                    <h2>Case Images</h2>
                    <p>
                        Add up to three images that help document this case.
                        Images are private until the submission is approved.
                    </p>
                </div>

                @foreach (range(0, 2) as $index)

                    <div class="submission-image-entry">

                        <h3>Image {{ $index + 1 }}</h3>

                        <div class="submission-field">
                            <label for="image_file_{{ $index }}">
                                Select Image
                            </label>

                            <input
                                type="file"
                                id="image_file_{{ $index }}"
                                name="images[{{ $index }}][file]"
                                accept=".jpg,.jpeg,.png,.webp"
                            >

                            <small>
                                JPG, PNG, or WebP. Maximum 5 MB per image.
                            </small>
                        </div>

                        <div class="submission-field">
                            <label for="image_alt_{{ $index }}">Alt Text</label>

                            <input
                                type="text"
                                id="image_alt_{{ $index }}"
                                name="images[{{ $index }}][alt_text]"
                                value="{{ old("images.$index.alt_text") }}"
                                placeholder="Describe what is visible in this image..."
                            >
                        </div>

                        <div class="submission-field">
                            <label for="image_caption_{{ $index }}">Caption</label>

                            <input
                                type="text"
                                id="image_caption_{{ $index }}"
                                name="images[{{ $index }}][caption]"
                                value="{{ old("images.$index.caption") }}"
                                placeholder="Optional image caption"
                            >
                        </div>

                        <div class="submission-field">
                            <label for="image_context_{{ $index }}">
                                Context Description
                            </label>

                            <textarea
                                id="image_context_{{ $index }}"
                                name="images[{{ $index }}][context_description]"
                                rows="2"
                                placeholder="Explain the image's relevance to the case..."
                            >{{ old("images.$index.context_description") }}</textarea>
                        </div>

                    </div>

                @endforeach

            </section>

            {{-- Submission Notice --}}
            <div class="submission-notice">
                <strong>Before submitting</strong>

                <p>
                    Your submission will enter the Admin review queue.
                    It will not appear in the public archive until it has
                    been reviewed and published.
                </p>
            </div>

            {{-- Actions --}}
            <div class="submission-actions">

                <a href="{{ route('member.dashboard') }}">
                    Cancel
                </a>

                <button type="submit">
                    Submit Case
                </button>

            </div>

        </form>

    </div>
</div>

@endsection