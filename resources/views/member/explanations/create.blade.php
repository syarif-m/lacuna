
@extends('layouts.app')

@section('content')

<div class="case-submission-page">

    <div class="case-submission-inner">

        {{-- Breadcrumb --}}
        <nav class="case-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('discover') }}">Discover</a>
            <span>/</span>
            <a href="{{ route('cases.show', $case->slug) }}">
                {{ $case->title }}
            </a>
            <span>/</span>
            <span>Submit Explanation</span>
        </nav>


        <header class="submission-header">

            <p class="case-section-kicker">
                LACUNA / COMMUNITY CONTRIBUTION
            </p>

            <h1>Submit an Explanation</h1>

            <p>
                Propose an explanation for the central mystery
                of this case. Your submission will be reviewed
                by the Lacuna editorial team before publication.
            </p>

        </header>


        {{-- Target Case --}}
        <section class="theory-target-case">

            <span>TARGET CASE</span>

            <h2>{{ $case->title }}</h2>

            @if ($case->central_mystery)
                <p>{{ $case->central_mystery }}</p>
            @endif

        </section>


        <form
            action="{{ route('member.cases.explanations.store', $case->slug) }}"
            method="POST"
            class="explanation-submission-form"
        >
            @csrf


            {{-- Explanation Information --}}
            <section class="submission-section">

                <div class="submission-section-heading">
                    <span>01</span>
                    <h2>Explanation Information</h2>
                </div>


                <div class="submission-field">

                    <label for="proposed_title">
                        Explanation Title
                    </label>

                    <input
                        type="text"
                        id="proposed_title"
                        name="proposed_title"
                        value="{{ old('proposed_title') }}"
                        maxlength="255"
                        required
                        placeholder="Give your explanation a descriptive title"
                    >

                    @error('proposed_title')
                        <p class="submission-error">{{ $message }}</p>
                    @enderror

                </div>


                <div class="submission-field">

                    <label for="proposed_body">
                        Explanation
                    </label>

                    <textarea
                        id="proposed_body"
                        name="proposed_body"
                        rows="16"
                        required
                        placeholder="Present your explanation, supporting arguments, and relevant evidence..."
                    >{{ old('proposed_body') }}</textarea>

                    <p class="submission-field-help">
                        Clearly explain how the available evidence
                        supports your proposed explanation.
                    </p>

                    @error('proposed_body')
                        <p class="submission-error">{{ $message }}</p>
                    @enderror

                </div>

            </section>


            {{-- Sources --}}
            <section class="submission-section">

                <div class="submission-section-heading">
                    <span>02</span>
                    <h2>Supporting Sources</h2>
                </div>

                <p class="submission-section-description">
                    Add up to three references that support your
                    proposed explanation.
                </p>


                @for ($i = 0; $i < 3; $i++)

                    <div class="submission-source-entry">

                        <h3>Source {{ $i + 1 }}</h3>


                        <div class="submission-field">

                            <label>Source Title</label>

                            <input
                                type="text"
                                name="sources[{{ $i }}][title]"
                                value="{{ old("sources.$i.title") }}"
                                maxlength="255"
                            >

                            @error("sources.$i.title")
                                <p class="submission-error">{{ $message }}</p>
                            @enderror

                        </div>


                        <div class="submission-field">

                            <label>Source Type</label>

                            <select name="sources[{{ $i }}][source_type]">
                                <option value="">Select source type</option>

                                @foreach ([
                                    'BOOK' => 'Book',
                                    'ACADEMIC_ARTICLE' => 'Academic Article',
                                    'NEWS_ARTICLE' => 'News Article',
                                    'HISTORICAL_RECORD' => 'Historical Record',
                                    'WEBSITE' => 'Website',
                                    'VIDEO' => 'Video',
                                    'OTHER' => 'Other',
                                ] as $value => $label)

                                    <option
                                        value="{{ $value }}"
                                        @selected(old("sources.$i.source_type") === $value)
                                    >
                                        {{ $label }}
                                    </option>

                                @endforeach

                            </select>

                            @error("sources.$i.source_type")
                                <p class="submission-error">{{ $message }}</p>
                            @enderror

                        </div>


                        <div class="submission-field">

                            <label>Traceability Level</label>

                            <select name="sources[{{ $i }}][traceability_level]">
                                <option value="">Select traceability</option>

                                @foreach ([
                                    'DIRECT_LINK' => 'Direct Link',
                                    'BIBLIOGRAPHIC_LOCATOR' => 'Bibliographic Locator',
                                    'SOURCE_LEAD' => 'Source Lead',
                                ] as $value => $label)

                                    <option
                                        value="{{ $value }}"
                                        @selected(old("sources.$i.traceability_level") === $value)
                                    >
                                        {{ $label }}
                                    </option>

                                @endforeach

                            </select>

                            @error("sources.$i.traceability_level")
                                <p class="submission-error">{{ $message }}</p>
                            @enderror

                        </div>


                        <div class="submission-field">

                            <label>Author</label>

                            <input
                                type="text"
                                name="sources[{{ $i }}][author]"
                                value="{{ old("sources.$i.author") }}"
                            >

                        </div>


                        <div class="submission-field">

                            <label>Publisher / Platform</label>

                            <input
                                type="text"
                                name="sources[{{ $i }}][publisher_or_platform]"
                                value="{{ old("sources.$i.publisher_or_platform") }}"
                            >

                        </div>


                        <div class="submission-field">

                            <label>Publication Date</label>

                            <input
                                type="date"
                                name="sources[{{ $i }}][published_at]"
                                value="{{ old("sources.$i.published_at") }}"
                            >

                        </div>


                        <div class="submission-field">

                            <label>URL</label>

                            <input
                                type="url"
                                name="sources[{{ $i }}][url]"
                                value="{{ old("sources.$i.url") }}"
                                placeholder="https://..."
                            >

                            @error("sources.$i.url")
                                <p class="submission-error">{{ $message }}</p>
                            @enderror

                        </div>


                        <div class="submission-field">

                            <label>Source Description</label>

                            <textarea
                                name="sources[{{ $i }}][description]"
                                rows="3"
                            >{{ old("sources.$i.description") }}</textarea>

                        </div>


                        <div class="submission-field">

                            <label>Relevance to Explanation</label>

                            <textarea
                                name="sources[{{ $i }}][relevance_note]"
                                rows="3"
                                maxlength="3000"
                            >{{ old("sources.$i.relevance_note") }}</textarea>

                            @error("sources.$i.relevance_note")
                                <p class="submission-error">{{ $message }}</p>
                            @enderror

                        </div>

                    </div>

                @endfor

            </section>


            {{-- Submission Notice --}}
            <div class="submission-notice">

                <strong>Editorial Review</strong>

                <p>
                    Submitted explanations are not published
                    immediately. The Lacuna editorial team will
                    review your proposed explanation and its
                    supporting references before publication.
                </p>

            </div>


            {{-- Submit --}}
            <div class="submission-actions">

                <a href="{{ route('cases.show', $case->slug) }}">
                    Cancel
                </a>

                <button type="submit">
                    Submit Explanation →
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
