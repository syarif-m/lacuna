@extends('layouts.app')

@section('title', 'Admin Dashboard | Lacuna')

@section('content')

<main class="admin-dashboard">

    <div class="admin-dashboard-inner">

        {{-- HEADER --}}
        <header class="admin-dashboard-header">

            <div>
                <p class="admin-kicker">
                    LACUNA / ADMINISTRATION
                </p>

                <h1>
                    Review the <em>Unknown.</em>
                </h1>

                <p class="admin-dashboard-description">
                    Manage community contributions and maintain
                    the integrity of the archive.
                </p>
            </div>

            <div class="admin-account">
                <span>ADMINISTRATOR</span>
                <strong>{{ auth()->user()->name }}</strong>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit">
                        Logout →
                    </button>
                </form>
            </div>

        </header>

        @if (session('success'))
            <div class="admin-flash admin-flash-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->has('review'))
            <div class="admin-flash admin-flash-error">
                {{ $errors->first('review') }}
            </div>
        @endif


        {{-- OVERVIEW --}}
        <section class="admin-overview">

            <div class="admin-overview-heading">
                <span>OVERVIEW</span>
                <span>{{ now()->format('d M Y') }}</span>
            </div>

            <div class="admin-overview-stat">
                <span class="admin-stat-number">
                    {{ $pendingTotal }}
                </span>

                <div>
                    <h2>Pending Contributions</h2>

                    <p>
                        Total submissions awaiting administrative review.
                    </p>
                </div>
            </div>

        </section>


        {{-- REVIEW QUEUES --}}
        <section class="admin-review-section">

            <div class="admin-section-heading">
                <div>
                    <p class="admin-kicker">CONTENT MODERATION</p>

                    <h2>Review Queues</h2>
                </div>

                <span class="admin-section-note">
                    PENDING SUBMISSIONS
                </span>
            </div>


            <div class="admin-queue-grid">

                @foreach ($queues as $queue)

                    <section class="admin-queue">

                        <div class="admin-queue-header">

                            <span class="admin-queue-number">
                                {{ $queue['number'] }}
                            </span>

                            <span class="admin-queue-count">
                                {{ $queue['count'] }} PENDING
                            </span>

                        </div>

                        <h3>{{ $queue['title'] }}</h3>

                        <p class="admin-queue-description">
                            {{ $queue['description'] }}
                        </p>


                        <div class="admin-queue-items">

                            @forelse ($queue['items'] as $item)

                               
                                @php
                                    $itemTitle = match ($item->contribution_type) {
                                        'CASE_CREATE' =>
                                            $item->caseData?->proposed_title
                                                ?? 'Untitled case submission',

                                        'EXPLANATION_CREATE' =>
                                            $item->explanationData?->proposed_title
                                                ?? (
                                                    $item->targetCase
                                                        ? 'Explanation for ' . $item->targetCase->title
                                                        : 'New explanation submission'
                                                ),

                                        'INFORMATION_CONTRIBUTION' =>
                                            $item->targetCase
                                                ? 'Information for ' . $item->targetCase->title
                                                : 'Additional information submission',

                                        default => 'Untitled contribution',
                                    };
                                @endphp

                                <article class="admin-queue-item">

                                   <div class="admin-queue-item-content">

                                        <h4>{{ $itemTitle }}</h4>

                                        <p>
                                            By
                                            {{ $item->submitter?->name ?? 'Unknown member' }}
                                        </p>

                                        <span>
                                            {{ $item->submitted_at?->format('d M Y, H:i') ?? 'Date unavailable' }}
                                        </span>

                                        {{-- Link to submission review --}}
                                        @if (in_array($queue['type'], [
                                            'CASE_CREATE',
                                            'EXPLANATION_CREATE'
                                        ], true))

                                            <a
                                                href="{{ route('admin.contributions.show', $item->id) }}"
                                                class="admin-review-link"
                                            >
                                                Review
                                                {{ $queue['type'] === 'EXPLANATION_CREATE' ? 'Explanation' : 'Case' }}
                                                →
                                            </a>

                                        @endif

                                    </div>

                                    <span class="admin-pending-label">
                                        PENDING
                                    </span>

                                </article>

                            @empty

                                <div class="admin-queue-empty">
                                    <span>—</span>

                                    <p>
                                        No pending submissions.
                                    </p>
                                </div>

                            @endforelse

                        </div>


                        @if ($queue['count'] > 5)

                            <p class="admin-queue-more">
                                Showing 5 of {{ $queue['count'] }} pending submissions.
                            </p>

                        @endif

                    </section>

                @endforeach

            </div>

        </section>


        {{-- MANAGEMENT NOTE --}}
        <section class="admin-management-note">

            <span>ADMINISTRATIVE NOTE</span>

            <p>
                All community contributions require administrative
                review before becoming part of the public archive.
            </p>

        </section>

    </div>

</main>

@endsection