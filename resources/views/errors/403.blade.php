@extends('layouts.app')

@section('title', 'Access Forbidden | Lacuna')

@section('content')
<main class="error-page error-page--forbidden">

    <div class="error-content">

        <div class="error-index">
            <span> LACUNA / ACCESS NOTICE </span>
            <span> ERROR 403 </span>
        </div>

        <div class="error-main">
            <p class="error-kicker">RESTRICTED ACCESS</p>

            <h1>
                Some records<br>
                remain <em>restricted.</em>
            </h1>

            <p class="error-description">
                You don't have permission to access this page.
                Certain areas of the archive are reserved for
                authorized members.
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
            <span>ACCESS IS LIMITED BY USER AUTHORIZATION.</span>
            <span>403 — ACCESS FORBIDDEN</span>
        </div>

    </div>

</main>
@endsection