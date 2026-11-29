@extends('layouts.app')

@section('title', 'Page Not Found | Lacuna')

@section('content')
<main class="error-page">

    <div class="error-content">

        <div class="error-index">
            <span> LACUNA / ARCHIVE NOTICE </span>
            <span> ERROR 404 </span>
        </div>

        <div class="error-main">
            <p class="error-kicker">THE RECORD IS MISSING</p>

            <h1>
                This page<br>
                remains <em>unfound.</em>
            </h1>

            <p class="error-description">
                The page you're looking for may have been moved,
                removed, or never existed in the archive.
            </p>

            <div class="error-actions">
                <a href="{{ url('/') }}" class="error-primary-link">
                    Return Home →
                </a>

                <a href="{{ route('discover') }}" class="error-secondary-link">
                    Explore the Archive
                </a>
            </div>
        </div>

        <div class="error-bottom">
            <span>NOT EVERY PATH LEADS TO A RECORD.</span>
            <span>404 — PAGE NOT FOUND</span>
        </div>

    </div>

</main>
@endsection