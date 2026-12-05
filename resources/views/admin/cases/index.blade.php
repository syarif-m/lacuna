@extends('layouts.app')

@section('title', 'Manage Cases | Lacuna Administration')

@section('content')
<main class="admin-management-page">
    <div class="admin-management-inner">

        <nav class="admin-review-breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Administration</a>
            <span>/</span>
            <span>Manage Cases</span>
        </nav>

        <header class="admin-management-header">
            <div>
                <p class="admin-kicker">LACUNA / CONTENT MANAGEMENT</p>
                <h1>Manage <em>Cases.</em></h1>
                <p>Maintain published records, editorial content, explanations, and references.</p>
            </div>
            <a class="admin-management-back" href="{{ route('admin.dashboard') }}">← Admin Dashboard</a>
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

        <section class="admin-case-status-summary">
            @foreach (['PUBLISHED' => 'Published', 'DRAFT' => 'Drafts', 'UNPUBLISHED' => 'Unpublished', 'ARCHIVED' => 'Archived'] as $key => $label)
                <div>
                    <span>{{ $label }}</span>
                    <strong>{{ $statusCounts->get($key, 0) }}</strong>
                </div>
            @endforeach
        </section>

        <form method="GET" action="{{ route('admin.cases.index') }}" class="admin-case-filters">
            <div class="admin-case-search">
                <label for="case-search">Search Cases</label>
                <input
                    id="case-search"
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by title or slug..."
                >
            </div>

            <div class="admin-case-status-filter">
                <label for="case-status">Publication Status</label>
                <select id="case-status" name="status">
                    <option value="">All statuses</option>
                    @foreach ($allowedStatuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="admin-management-primary-button">Apply Filters</button>
            <a class="admin-management-reset" href="{{ route('admin.cases.index') }}">Reset</a>
        </form>

        <section class="admin-case-list">
            <div class="admin-case-list-heading">
                <div>
                    <p class="admin-kicker">ARCHIVE INVENTORY</p>
                    <h2>All Cases</h2>
                </div>
                <span>{{ $cases->total() }} RECORDS</span>
            </div>

            @forelse ($cases as $case)
                <article class="admin-case-row">
                    <div class="admin-case-row-main">
                        <div class="admin-case-row-title-line">
                            <h3>{{ $case->title }}</h3>
                            <span class="admin-case-status admin-case-status-{{ strtolower($case->publication_status) }}">
                                {{ $case->publication_status }}
                            </span>
                        </div>
                        <p class="admin-case-slug">/{{ $case->slug }}</p>
                        <div class="admin-case-row-meta">
                            <span>Updated {{ $case->updated_at?->format('d M Y') ?? '—' }}</span>
                            <span>{{ $case->sources_count }} sources</span>
                            <span>{{ $case->theories_count }} theories</span>
                            <span>{{ $case->explanations_count }} explanations</span>
                        </div>
                    </div>

                    <div class="admin-case-row-actions">
                        <a href="{{ route('admin.cases.edit', $case) }}" class="admin-management-text-link">Manage →</a>

                        @if ($case->publication_status === 'PUBLISHED' && $case->published_at)
                            <a href="{{ route('cases.show', $case->slug) }}" target="_blank" rel="noopener" class="admin-management-muted-link">View public</a>
                        @endif

                        @if ($case->publication_status === 'ARCHIVED')
                            <form method="POST" action="{{ route('admin.cases.restore', $case) }}" onsubmit="return confirm('Restore this Case to its previous publication status?');">
                                @csrf
                                <button type="submit" class="admin-management-restore-button">Restore</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.cases.archive', $case) }}" onsubmit="return confirm('Archive this Case? It will no longer appear in the public archive.');">
                                @csrf
                                <input type="hidden" name="reason" value="Archived from Manage Cases.">
                                <button type="submit" class="admin-management-danger-button">Archive</button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="admin-case-empty">
                    <span>—</span>
                    <p>No Cases match the selected filters.</p>
                </div>
            @endforelse
        </section>

        <div class="admin-case-pagination">
            {{ $cases->links() }}
        </div>

    </div>
</main>
@endsection
