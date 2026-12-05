
@extends('layouts.app')

@section('content')

<div class="case-submission-page information-submission-page">

    <div class="case-submission-inner">

        {{-- BREADCRUMB --}}
        <nav class="case-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>

            <a href="{{ route('discover') }}">Discover</a>
            <span>/</span>

            <a href="{{ route('cases.show', $case->slug) }}">
                {{ $case->title }}
            </a>

            <span>/</span>
            <span>Contribute Information</span>
        </nav>


        {{-- HEADER --}}
        <header class="submission-header">

            <p class="case-section-kicker">
                LACUNA / COMMUNITY CONTRIBUTION
            </p>

            <h1>Contribute Information</h1>

            <p>
                Help expand the documentation of this case by
                contributing additional information, references,
                corrections, or visual materials.
            </p>

        </header>


        {{-- TARGET CASE --}}
        <section class="theory-target-case">

            <span>TARGET CASE</span>

            <h2>{{ $case->title }}</h2>

            @if ($case->central_mystery)
                <p>{{ $case->central_mystery }}</p>
            @endif

        </section>


        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())

            <div class="information-error-summary">

                <strong>Your contribution could not be submitted.</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif


        <form
            action="{{ route('member.cases.information.store', $case->slug) }}"
            method="POST"
            enctype="multipart/form-data"
            class="information-submission-form"
            data-information-form
        >

            @csrf


            {{-- 01 / CONTRIBUTION TYPE --}}
            <section class="submission-section">

                <div class="submission-section-heading">
                    <span>01</span>
                    <h2>Contribution Type</h2>
                </div>

                <p class="submission-section-description">
                    Select the type of contribution you want to make.
                    Different contribution types require different
                    supporting materials.
                </p>


                <div class="information-type-grid">

                    @php
                        $informationTypes = [
                            'ADD_INFORMATION' => [
                                'title' => 'Add Information',
                                'description' => 'Contribute additional facts or context to the case.',
                            ],
                            'ADD_SOURCES' => [
                                'title' => 'Add Sources',
                                'description' => 'Introduce references and supporting materials.',
                            ],
                            'SUGGEST_CORRECTION' => [
                                'title' => 'Suggest a Correction',
                                'description' => 'Propose a correction to existing documentation.',
                            ],
                            'ADD_VISUAL_MATERIALS' => [
                                'title' => 'Add Visual Materials',
                                'description' => 'Submit images and other visual documentation.',
                            ],
                        ];
                    @endphp


                    @foreach ($informationTypes as $value => $type)

                        <label class="information-type-card">

                            <input
                                type="radio"
                                name="information_type"
                                value="{{ $value }}"
                                @checked(
                                    old('information_type', 'ADD_INFORMATION') === $value
                                )
                                required
                            >

                            <span class="information-type-card-content">

                                <strong>{{ $type['title'] }}</strong>

                                <small>{{ $type['description'] }}</small>

                            </span>

                        </label>

                    @endforeach

                </div>

                @error('information_type')
                    <p class="submission-error">{{ $message }}</p>
                @enderror

            </section>


            {{-- 02 / INFORMATION DETAILS --}}
            <section class="submission-section">

                <div class="submission-section-heading">
                    <span>02</span>
                    <h2>Contribution Details</h2>
                </div>


                <div class="submission-field">

                    <label for="subject">
                        Subject / Title
                    </label>

                    <input
                        type="text"
                        id="subject"
                        name="subject"
                        value="{{ old('subject') }}"
                        maxlength="255"
                        required
                        placeholder="Describe the subject of your contribution"
                    >

                    <p class="submission-field-help"
                       data-information-subject-help>
                        Provide a concise title describing the information.
                    </p>

                    @error('subject')
                        <p class="submission-error">{{ $message }}</p>
                    @enderror

                </div>


                <div class="submission-field">

                    <label for="information_content"
                           data-information-content-label>
                        Additional Information
                    </label>

                    <textarea
                        id="information_content"
                        name="information_content"
                        rows="10"
                        minlength="10"
                        required
                        placeholder="Describe the information you want to contribute..."
                    >{{ old('information_content') }}</textarea>

                    <p class="submission-field-help"
                       data-information-content-help>
                        Provide the additional information and relevant details.
                    </p>

                    @error('information_content')
                        <p class="submission-error">{{ $message }}</p>
                    @enderror

                </div>


                <div class="submission-field">

                    <label for="context_note"
                           data-information-context-label>
                        Context / Additional Notes
                    </label>

                    <textarea
                        id="context_note"
                        name="context_note"
                        rows="4"
                        maxlength="5000"
                        placeholder="Provide additional context if necessary..."
                    >{{ old('context_note') }}</textarea>

                    <p class="submission-field-help"
                       data-information-context-help>
                        Optional notes that help explain your contribution.
                    </p>

                    @error('context_note')
                        <p class="submission-error">{{ $message }}</p>
                    @enderror

                </div>

            </section>


            {{-- 03 / SOURCES --}}
            <section class="submission-section"
                     data-information-sources>

                <div class="submission-section-heading">
                    <span>03</span>
                    <h2>Supporting Sources</h2>
                </div>

                <p class="submission-section-description"
                   data-information-source-help>
                    Supporting references are optional for this contribution.
                </p>


                @error('sources')
                    <p class="submission-error">{{ $message }}</p>
                @enderror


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
                                maxlength="255"
                            >

                        </div>


                        <div class="submission-field">

                            <label>Publisher / Platform</label>

                            <input
                                type="text"
                                name="sources[{{ $i }}][publisher_or_platform]"
                                value="{{ old("sources.$i.publisher_or_platform") }}"
                                maxlength="255"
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

                            <label>Relevance to Contribution</label>

                            <textarea
                                name="sources[{{ $i }}][relevance_note]"
                                rows="3"
                                maxlength="3000"
                            >{{ old("sources.$i.relevance_note") }}</textarea>

                        </div>

                    </div>

                @endfor

            </section>


            {{-- 04 / VISUAL MATERIALS --}}
            <section class="submission-section"
                     data-information-images
                     hidden>

                <div class="submission-section-heading">
                    <span>04</span>
                    <h2>Visual Materials</h2>
                </div>

                <p class="submission-section-description">
                    Add up to three images to support your contribution.
                    Each uploaded image requires an alternative text.
                </p>

                <div class="information-image-note">
                    Images are stored privately until an Administrator
                    reviews and integrates the contribution.
                </div>


                @error('images')
                    <p class="submission-error">{{ $message }}</p>
                @enderror


                @for ($i = 0; $i < 3; $i++)

                    <div class="submission-image-entry">

                        <h3>Image {{ $i + 1 }}</h3>


                        <div class="submission-field">

                            <label>Image File</label>

                            <input
                                type="file"
                                name="images[{{ $i }}][file]"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            >

                            <p class="submission-field-help">
                                JPG, PNG, or WebP. Maximum 5 MB.
                            </p>

                            @error("images.$i.file")
                                <p class="submission-error">{{ $message }}</p>
                            @enderror

                        </div>


                        <div class="submission-field">

                            <label>Alt Text</label>

                            <input
                                type="text"
                                name="images[{{ $i }}][alt_text]"
                                value="{{ old("images.$i.alt_text") }}"
                                maxlength="255"
                                placeholder="Describe what is visible in the image"
                            >

                            @error("images.$i.alt_text")
                                <p class="submission-error">{{ $message }}</p>
                            @enderror

                        </div>


                        <div class="submission-field">

                            <label>Caption</label>

                            <input
                                type="text"
                                name="images[{{ $i }}][caption]"
                                value="{{ old("images.$i.caption") }}"
                                maxlength="255"
                            >

                        </div>


                        <div class="submission-field">

                            <label>Context Description</label>

                            <textarea
                                name="images[{{ $i }}][context_description]"
                                rows="3"
                            >{{ old("images.$i.context_description") }}</textarea>

                        </div>

                    </div>

                @endfor

            </section>


            {{-- 05 / SUBMISSION NOTICE --}}
            <div class="submission-notice">

                <strong>Editorial Review</strong>

                <p>
                    All Information Contributions are reviewed by
                    the Lacuna editorial team. Submitted information
                    will not directly modify the published Case.
                    Approved contributions may be integrated into
                    the existing documentation.
                </p>

            </div>


            {{-- SUBMISSION ACTIONS --}}
            <div class="submission-actions">

                <a href="{{ route('cases.show', $case->slug) }}">
                    Cancel
                </a>

                <button type="submit">
                    Submit Contribution →
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
