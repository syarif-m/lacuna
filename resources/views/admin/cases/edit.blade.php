@extends('layouts.app')

@section('title', 'Edit Case | Lacuna Administration')

@section('content')
<main class="admin-management-page">
    <div class="admin-management-inner">

        <nav class="admin-review-breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Administration</a>
            <span>/</span>
            <a href="{{ route('admin.cases.index') }}">Manage Cases</a>
            <span>/</span>
            <span>Edit Case</span>
        </nav>

        <header class="admin-management-header">
            <div>
                <p class="admin-kicker">LACUNA / CASE MANAGEMENT</p>
                <h1>Edit <em>Case.</em></h1>
                <p>{{ $case->title }}</p>
            </div>
            <div class="admin-management-header-actions">
                @if ($case->publication_status === 'PUBLISHED' && $case->published_at)
                    <a class="admin-management-back" href="{{ route('cases.show', $case->slug) }}" target="_blank" rel="noopener">View public ↗</a>
                @endif
                <a class="admin-management-back" href="{{ route('admin.cases.index') }}">← All Cases</a>
            </div>
        </header>

        @if (session('success'))
            <div class="admin-flash admin-flash-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="admin-flash admin-flash-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.cases.update', $case) }}" class="admin-case-edit-form">
            @csrf
            @method('PUT')

            <section class="admin-case-edit-section">
                <div class="admin-case-edit-heading">
                    <p class="admin-kicker">01 / CASE RECORD</p>
                    <h2>Core Information</h2>
                </div>

                <div class="admin-case-form-grid">
                    <div class="admin-case-field admin-case-field-full">
                        <label for="case-title">Case Title</label>
                        <input id="case-title" name="title" type="text" maxlength="255" required value="{{ old('title', $case->title) }}">
                    </div>

                    <div class="admin-case-field admin-case-field-full">
                        <label for="case-slug">URL Slug</label>
                        <input id="case-slug" name="slug" type="text" maxlength="255" required value="{{ old('slug', $case->slug) }}">
                        <small>Changing the slug changes the public Case URL.</small>
                    </div>

                    <div class="admin-case-field admin-case-field-full">
                        <label for="case-short-description">Short Description</label>
                        <textarea id="case-short-description" name="short_description" rows="3" maxlength="255" required>{{ old('short_description', $case->short_description) }}</textarea>
                    </div>

                    <div class="admin-case-field admin-case-field-full">
                        <label for="case-central-mystery">Central Mystery</label>
                        <textarea id="case-central-mystery" name="central_mystery" rows="4" required>{{ old('central_mystery', $case->central_mystery) }}</textarea>
                    </div>

                    <div class="admin-case-field admin-case-field-full">
                        <label for="case-overview">Complete Case Overview</label>
                        <textarea id="case-overview" name="overview_content" rows="18">{{ old('overview_content', $case->overview_content) }}</textarea>
                        <small>This is the complete public Overview. Saving replaces the currently published text with the content in this editor.</small>
                    </div>
                </div>
            </section>

            <section class="admin-case-edit-section">
                <div class="admin-case-edit-heading">
                    <p class="admin-kicker">02 / ARCHIVE CLASSIFICATION</p>
                    <h2>Tags & Status</h2>
                </div>

                <div class="admin-case-form-grid">
                    <div class="admin-case-field">
                        <label for="verification-status">Verification Status</label>
                        <select id="verification-status" name="verification_status_tag_id" required>
                            @foreach ($verificationStatuses as $tag)
                                <option value="{{ $tag->id }}" @selected((string) old('verification_status_tag_id', $case->verification_status_tag_id) === (string) $tag->id)>{{ $tag->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="admin-case-field">
                        <label for="explanation-status">Explanation Status</label>
                        <select id="explanation-status" name="explanation_status_tag_id" required>
                            @foreach ($explanationStatuses as $tag)
                                <option value="{{ $tag->id }}" @selected((string) old('explanation_status_tag_id', $case->explanation_status_tag_id) === (string) $tag->id)>{{ $tag->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="admin-case-field admin-case-field-full">
                        <label>Classification Tags</label>
                        <div class="admin-case-checkbox-grid">
                            @foreach ($classificationTags as $tag)
                                <label class="admin-case-checkbox">
                                    <input
                                        type="checkbox"
                                        name="tag_ids[]"
                                        value="{{ $tag->id }}"
                                        @checked(collect(old('tag_ids', $case->tags->pluck('id')->all()))->contains($tag->id))
                                    >
                                    <span>{{ $tag->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <section class="admin-case-edit-section">
                <div class="admin-case-edit-heading">
                    <p class="admin-kicker">03 / SOURCES & REFERENCES</p>
                    <h2>Sources Attached to This Case</h2>
                    <p>Select the Sources that belong in this Case. Removing a checkbox detaches the Source from this Case only; it does not delete the shared Source record.</p>
                </div>

                @if ($allSources->isEmpty())
                    <p class="admin-case-muted">No Source records exist yet.</p>
                @else
                    <div class="admin-case-sources-list">
                        @foreach ($allSources as $source)
                            @php
                                $attachedSource = $case->sources->firstWhere('id', $source->id);
                                $selectedSourceIds = old('source_ids', $case->sources->pluck('id')->all());
                                $isSelected = collect($selectedSourceIds)->contains($source->id);
                            @endphp
                            <article class="admin-case-source-row">
                                <label class="admin-case-source-select">
                                    <input type="checkbox" name="source_ids[]" value="{{ $source->id }}" @checked($isSelected)>
                                    <span>
                                        <strong>{{ $source->title }}</strong>
                                        <small>{{ $source->source_type }} · {{ $source->traceability_level }}</small>
                                        @if ($source->author || $source->publisher_or_platform)
                                            <small>{{ collect([$source->author, $source->publisher_or_platform])->filter()->join(' · ') }}</small>
                                        @endif
                                    </span>
                                </label>
                                <div class="admin-case-source-relevance">
                                    <label for="source-relevance-{{ $source->id }}">Relevance note</label>
                                    <input
                                        id="source-relevance-{{ $source->id }}"
                                        type="text"
                                        name="source_relevance[{{ $source->id }}]"
                                        maxlength="5000"
                                        value="{{ old('source_relevance.' . $source->id, $attachedSource?->pivot?->relevance_note) }}"
                                        placeholder="Why this source is relevant to this Case..."
                                    >
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="admin-case-edit-section">
                <div class="admin-case-edit-heading">
                    <p class="admin-kicker">04 / EDITORIAL RECORD</p>
                    <h2>Reason for Changes</h2>
                    <p>This note is recorded in the audit log and is not displayed publicly.</p>
                </div>
                <div class="admin-case-field">
                    <label for="editorial-note">Editorial Note (optional)</label>
                    <textarea id="editorial-note" name="editorial_note" rows="3" maxlength="5000" placeholder="Explain why this Case was updated...">{{ old('editorial_note') }}</textarea>
                </div>
            </section>

            <div class="admin-case-form-actions">
                <a href="{{ route('admin.cases.index') }}" class="admin-management-reset">Cancel</a>
                <button type="submit" class="admin-management-primary-button">Save Case Changes →</button>
            </div>
        </form>

        <section class="admin-case-edit-section admin-case-explanation-section">
            <div class="admin-case-edit-heading">
                <p class="admin-kicker">05 / CURATED FINDINGS</p>
                <h2>Explanation Management</h2>
                <p>Edit the active curated Explanation and its attached Sources. Superseded versions remain preserved below.</p>
            </div>

            @if ($activeExplanation)
                <form method="POST" action="{{ route('admin.cases.explanations.update', [$case, $activeExplanation]) }}" class="admin-case-explanation-form">
                    @csrf
                    @method('PUT')

                    <div class="admin-case-field">
                        <label for="explanation-title">Active Explanation Title</label>
                        <input id="explanation-title" name="title" type="text" maxlength="255" required value="{{ old('title', $activeExplanation->title) }}">
                    </div>

                    <div class="admin-case-field">
                        <label for="explanation-body">Active Explanation</label>
                        <textarea id="explanation-body" name="body" rows="12" minlength="10" maxlength="100000" required>{{ old('body', $activeExplanation->body) }}</textarea>
                    </div>

                    <div class="admin-case-field">
                        <label>Explanation Sources</label>
                        <div class="admin-case-checkbox-grid">
                            @foreach ($allSources as $source)
                                <label class="admin-case-checkbox">
                                    <input
                                        type="checkbox"
                                        name="source_ids[]"
                                        value="{{ $source->id }}"
                                        @checked(collect(old('source_ids', $activeExplanation->sources->pluck('id')->all()))->contains($source->id))
                                    >
                                    <span>{{ $source->title }}</span>
                                </label>
                            @endforeach
                        </div>
                        <small>These relationships apply only to this Explanation.</small>
                    </div>

                    <div class="admin-case-field">
                        <label for="explanation-editorial-note">Editorial Note (optional)</label>
                        <textarea id="explanation-editorial-note" name="editorial_note" rows="2" maxlength="5000" placeholder="Reason for editing this Explanation...">{{ old('editorial_note') }}</textarea>
                    </div>

                    <div class="admin-case-form-actions">
                        <button type="submit" class="admin-management-primary-button">Save Explanation Changes →</button>
                    </div>
                </form>
            @else
                <p class="admin-case-muted">This Case does not currently have an active Explanation. A new Explanation can be published through the existing Explanation review workflow.</p>
            @endif

            @if ($supersededExplanations->isNotEmpty())
                <div class="admin-case-version-history">
                    <h3>Superseded Explanation Versions</h3>
                    @foreach ($supersededExplanations as $oldExplanation)
                        <article>
                            <div>
                                <strong>{{ $oldExplanation->title }}</strong>
                                <span>{{ $oldExplanation->published_at?->format('d M Y') ?? 'Publication date unavailable' }}</span>
                            </div>
                            <p>{{ \Illuminate\Support\Str::limit($oldExplanation->body, 260) }}</p>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="admin-case-danger-zone">
            <div>
                <p class="admin-kicker">PUBLICATION CONTROL</p>
                <h2>{{ $case->publication_status === 'ARCHIVED' ? 'Restore this Case' : 'Archive this Case' }}</h2>
                <p>
                    @if ($case->publication_status === 'ARCHIVED')
                        Restoring returns this Case to its previous publication status.
                    @else
                        Archiving removes this Case from public discovery without deleting its records, discussions, or related content.
                    @endif
                </p>
            </div>

            @if ($case->publication_status === 'ARCHIVED')
                <form method="POST" action="{{ route('admin.cases.restore', $case) }}" onsubmit="return confirm('Restore this Case to its previous status?');">
                    @csrf
                    <button type="submit" class="admin-management-restore-button">Restore Case</button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.cases.archive', $case) }}" onsubmit="return confirm('Archive this Case? It will no longer be visible to the public.');">
                    @csrf
                    <div class="admin-case-field">
                        <label for="archive-reason">Reason (optional)</label>
                        <input id="archive-reason" type="text" name="reason" maxlength="5000" placeholder="Reason for archiving this Case...">
                    </div>
                    <button type="submit" class="admin-management-danger-button">Archive Case</button>
                </form>
            @endif
        </section>

    </div>
</main>
@endsection
