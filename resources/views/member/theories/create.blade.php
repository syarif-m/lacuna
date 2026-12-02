@extends('layouts.app')

@section('title', 'Submit a Theory | Lacuna')

@section('content')

<div class="case-submission-page theory-submission-page">

    <div class="case-submission-inner">

        {{-- Breadcrumb --}}
        <nav class="case-submission-breadcrumb">
            <a href="{{ route('member.dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('cases.show', $case->slug) }}">
                {{ $case->title }}
            </a>
            <span>/</span>
            <span>Submit a Theory</span>
        </nav>


        {{-- Header --}}
        <header class="case-submission-header">

            <p class="submission-kicker">
                LACUNA / COMMUNITY THEORY
            </p>

            <h1>Propose a Theory.</h1>

            <p>
                Have a possible explanation for this mystery?
                Share your hypothesis and the reasoning behind it.
                Your submission will be reviewed by an Admin before publication.
            </p>

        </header>


        {{-- Errors --}}
        @if ($errors->any())

            <div class="submission-errors">

                <strong>
                    There are some issues with your submission:
                </strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif


        <form
            action="{{ route('member.cases.theories.store', $case->slug) }}"
            method="POST"
            class="case-submission-form"
        >

            @csrf

            {{-- Target Case --}}
            <section class="submission-section">

                <div class="submission-section-heading">

                    <p class="submission-kicker">
                        01 / TARGET CASE
                    </p>

                    <h2>Related Case</h2>

                    <p>
                        This Theory will be associated with the following Case.
                    </p>

                </div>

                <div class="theory-target-case">

                    <span>CASE RECORD</span>

                    <h3>{{ $case->title }}</h3>

                    <p>{{ $case->short_description }}</p>

                </div>

            </section>


            {{-- Theory Information --}}
            <section class="submission-section">

                <div class="submission-section-heading">

                    <p class="submission-kicker">
                        02 / THEORY INFORMATION
                    </p>

                    <h2>Present Your Theory</h2>

                    <p>
                        Explain your hypothesis and the reasoning that supports it.
                    </p>

                </div>


                <div class="submission-field">

                    <label for="proposed_title">
                        Theory Title *
                    </label>

                    <input
                        type="text"
                        id="proposed_title"
                        name="proposed_title"
                        value="{{ old('proposed_title') }}"
                        maxlength="255"
                        placeholder="Give your theory a descriptive title..."
                        required
                    >

                </div>


                <div class="submission-field">

                    <label for="proposed_summary">
                        Short Summary *
                    </label>

                    <textarea
                        id="proposed_summary"
                        name="proposed_summary"
                        rows="3"
                        maxlength="255"
                        placeholder="Summarize the central idea of your theory..."
                        required
                    >{{ old('proposed_summary') }}</textarea>

                    <small>
                        Maximum 255 characters.
                    </small>

                </div>


                <div class="submission-field">

                    <label for="proposed_body">
                        Theory Explanation *
                    </label>

                    <textarea
                        id="proposed_body"
                        name="proposed_body"
                        rows="12"
                        placeholder="Explain your hypothesis, its reasoning, supporting observations, and possible limitations..."
                        required
                    >{{ old('proposed_body') }}</textarea>

                    <small>
                        Distinguish your interpretation from established facts.
                        Explain what evidence supports your hypothesis and
                        acknowledge any uncertainties.
                    </small>

                </div>

            </section>


            {{-- Sources --}}
            <section class="submission-section">

                <div class="submission-section-heading">

                    <p class="submission-kicker">
                        03 / SUPPORTING SOURCES
                    </p>

                    <h2>References & Evidence</h2>

                    <p>
                        Provide sources that support your theory.
                        You may submit up to three references.
                    </p>

                </div>


                @foreach (range(0, 2) as $index)

                    <div class="submission-source-entry">

                        <div class="submission-source-heading">
                            <span>
                                REFERENCE {{ sprintf('%02d', $index + 1) }}
                            </span>

                            <span>OPTIONAL</span>
                        </div>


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
                                placeholder="Title of the source..."
                            >

                        </div>


                        <div class="submission-field">

                            <label for="source_type_{{ $index }}">
                                Source Type
                            </label>

                            <select
                                id="source_type_{{ $index }}"
                                name="sources[{{ $index }}][source_type]"
                            >

                                <option value="">Select source type</option>

                                @foreach ([
                                    'BOOK' => 'Book',
                                    'ACADEMIC_ARTICLE' => 'Academic Article / Paper',
                                    'NEWS_ARTICLE' => 'News Article',
                                    'HISTORICAL_RECORD' => 'Historical Record',
                                    'WEBSITE' => 'Website',
                                    'VIDEO' => 'Video / Documentary',
                                    'OTHER' => 'Other',
                                ] as $value => $label)

                                    <option
                                        value="{{ $value }}"
                                        @selected(old("sources.$index.source_type") === $value)
                                    >
                                        {{ $label }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <div class="submission-field">

                            <label for="source_traceability_{{ $index }}">
                                Traceability Level
                            </label>

                            <select
                                id="source_traceability_{{ $index }}"
                                name="sources[{{ $index }}][traceability_level]"
                            >

                                <option value="">Select traceability level</option>

                                <option
                                    value="DIRECT_LINK"
                                    @selected(old("sources.$index.traceability_level") === 'DIRECT_LINK')
                                >
                                    Direct Link
                                </option>

                                <option
                                    value="BIBLIOGRAPHIC_LOCATOR"
                                    @selected(old("sources.$index.traceability_level") === 'BIBLIOGRAPHIC_LOCATOR')
                                >
                                    Bibliographic Locator
                                </option>

                                <option
                                    value="SOURCE_LEAD"
                                    @selected(old("sources.$index.traceability_level") === 'SOURCE_LEAD')
                                >
                                    Source Lead
                                </option>

                            </select>

                        </div>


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
                                >

                            </div>

                        </div>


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


                        <div class="submission-field">

                            <label for="source_description_{{ $index }}">
                                Source Description
                            </label>

                            <textarea
                                id="source_description_{{ $index }}"
                                name="sources[{{ $index }}][description]"
                                rows="2"
                            >{{ old("sources.$index.description") }}</textarea>

                        </div>


                        <div class="submission-field">

                            <label for="source_relevance_{{ $index }}">
                                Relevance to This Theory
                            </label>

                            <textarea
                                id="source_relevance_{{ $index }}"
                                name="sources[{{ $index }}][relevance_note]"
                                rows="2"
                                placeholder="Explain how this source supports your theory..."
                            >{{ old("sources.$index.relevance_note") }}</textarea>

                        </div>

                    </div>

                @endforeach

            </section>


            {{-- Notice --}}
            <div class="submission-notice">

                <strong>Before submitting</strong>

                <p>
                    Your Theory will be reviewed by an Admin.
                    It will not appear in the public archive until
                    it has been approved.
                </p>

            </div>


            {{-- Actions --}}
            <div class="submission-actions">

                <a href="{{ route('cases.show', $case->slug) }}">
                    Cancel
                </a>

                <button type="submit">
                    Submit Theory
                </button>

            </div>

        </form>

    </div>

</div>

@endsection