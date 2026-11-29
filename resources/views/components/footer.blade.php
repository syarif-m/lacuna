<footer class="footer">
    <div class="footer-main">

        {{-- Brand and description --}}
        <div class="footer-content">
            <a href="{{ url('/') }}" class="footer-brand">
                <h2>LACUNA</h2>
            </a>

            <p>
                A community-driven archive dedicated to mysteries,
                unusual events, and questions that remain unexplained.
            </p>

            <span class="footer-tagline">
                EXPLORE THE UNKNOWN.
            </span>
        </div>

        {{-- Navigation --}}
        <div class="footer-navigation">
            <h3>EXPLORE</h3>

            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/discover') }}">Discover</a>
            <a href="{{ url('/about') }}">About Lacuna</a>
        </div>

    </div>

    {{-- Bottom section --}}
    <div class="footer-bottom">
        <span>
            &copy; {{ date('Y') }} LACUNA
        </span>

        <span>
            AN ARCHIVE OF QUESTIONS AND POSSIBILITIES
        </span>
    </div>
</footer>