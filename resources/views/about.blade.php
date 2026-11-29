@extends('layouts.app')

@section('title', 'About | Lacuna')

@section('content')
<main class="about-page">

    {{-- HERO --}}
    <section class="about-hero">
        <div class="about-hero__inner">
            <div class="about-eyebrow">
                <span>ABOUT LACUNA</span>
                <span>EST. 2026</span>
            </div>

            <div class="about-hero__content">
                <p class="about-overline">THE MEANING BEHIND THE NAME</p>

                <h1>
                    Where knowledge has gaps,<br>
                    curiosity begins.
                </h1>

                <p class="about-hero__description">
                    The word lacuna describes a gap
                    in a record or in our understanding. 
                    Lacuna exists to explore those spaces—documenting what is known, 
                    examining what remains uncertain, and making room for new perspectives.
                </p>
            </div>

            <div class="about-hero__bottom">
                <span>EXPLORE THE UNKNOWN.</span>
                <span>01 — INTRODUCTION</span>
            </div>
        </div>
    </section>


    {{-- INTRODUCTION --}}
    <section class="about-introduction">
        <div class="about-section-label">
            <span>01</span>
            <span>OUR PURPOSE</span>
        </div>

        <div class="about-introduction__content">
            <h2>
                Curiosity deserves<br>
                a place to begin.
            </h2>

            <div class="about-introduction__text">
                <p>
                    From historical anomalies and curious discoveries
                    to strange occurrences and unresolved phenomena,
                    Lacuna brings together documented information,
                    historical accounts, references, and community
                    perspectives in one place.
                </p>

                <p>
                    Our goal is simple: to make the unknown easier
                    to explore, understand, and discuss.
                </p>
            </div>
        </div>
    </section>


    {{-- WHAT YOU'LL FIND --}}
    <section class="about-discover">
        <div class="about-section-heading">
            <div class="about-section-label">
                <span>02</span>
                <span>THE ARCHIVE</span>
            </div>

            <h2>What You'll Find</h2>

            <p>
                Three ways to explore a mystery, each with a
                different purpose.
            </p>
        </div>

        <div class="about-pillars">

            <article class="about-pillar">
                <span class="about-pillar__number">01</span>

                <h3>Cases</h3>

                <p>
                    Explore documented accounts of unusual events,
                    historical mysteries, unexplained phenomena,
                    and curious discoveries.
                </p>

                <p>
                    Each Case provides an overview of what is known,
                    relevant references, and the central questions
                    that remain.
                </p>
            </article>

            <article class="about-pillar">
                <span class="about-pillar__number">02</span>

                <h3>Theories</h3>

                <p>
                    Discover different hypotheses and interpretations
                    proposed by the community.
                </p>

                <p>
                    Theories offer possible explanations and
                    perspectives, but they are not automatically
                    established facts.
                </p>
            </article>

            <article class="about-pillar">
                <span class="about-pillar__number">03</span>

                <h3>Explanations</h3>

                <p>
                    Read curated explanations that help make sense
                    of a Case.
                </p>

                <p>
                    An explanation may address part or all of a mystery,
                    while acknowledging where uncertainty remains.
                </p>
            </article>

        </div>

        <div class="about-discover__footnote">
            <span>AN ARCHIVE OF QUESTIONS AND POSSIBILITIES</span>
            <p>
                We believe that distinguishing documented information
                from speculation is essential to exploring the
                unknown responsibly.
            </p>
        </div>
    </section>


    {{-- COMMUNITY --}}
    <section class="about-community">
        <div class="about-section-label">
            <span>03</span>
            <span>CONTRIBUTIONS</span>
        </div>

        <div class="about-community__content">
            <p class="about-overline">BUILT THROUGH CURIOSITY</p>

            <h2>
                The archive grows<br>
                with <em>every question.</em>
            </h2>

            <div class="about-community__text">
                <p>
                    Lacuna grows through curiosity and collaboration.
                </p>

                <p>
                    Members can contribute new Cases, submit additional
                    information, and propose theories. Every submission
                    is reviewed by our administrators before it becomes
                    part of the public archive.
                </p>

                <p>
                    We encourage contributions that are thoughtful,
                    relevant, and supported by useful references.
                    Different perspectives are welcome, especially
                    when they help build a clearer understanding
                    of a subject.
                </p>
            </div>

            <div class="about-community__statement">
                The unknown may invite speculation,<br>
                but understanding begins with careful documentation.
            </div>
        </div>
    </section>


    {{-- CONTACT --}}
    <section class="about-contact">
        <div class="about-section-label">
            <span>04</span>
            <span>GET IN TOUCH</span>
        </div>

        <div class="about-contact__content">
            <div>
                <p class="about-overline">LET'S CONNECT</p>

                <h2>
                    Have something<br>
                    worth <em>sharing?</em>
                </h2>

                <p class="about-contact__description">
                    Have a question, suggestion, or something
                    worth documenting?
                </p>

                <p class="about-contact__description">
                    We'd be glad to hear from you.
                </p>
            </div>

            <div class="about-contact__email">
                <span>CONTACT EMAIL</span>

                {{-- Replace with your actual public contact email --}}
                <p class="about-contact__placeholder">
                    Gmail: syarif.musthafa@gmail.com
                </p>
            </div>
        </div>
    </section>

</main>
@endsection