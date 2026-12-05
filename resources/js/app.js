import './bootstrap';


/* ========================================
   LACUNA — ARCHIVE STACK SHUFFLE
======================================== */

document.querySelectorAll('[data-photo-stack]').forEach((stack) => {

    const cards = Array.from(
        stack.querySelectorAll('[data-stack-card]')
    );

    const nextButton = stack.querySelector('[data-stack-next]');

    // Nothing to animate if fewer than two cards exist.
    if (cards.length < 2) return;

    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    let timer = null;
    let pointerInside = false;
    let keyboardFocus = false;

    // Move every photograph one position backward.
    function advanceStack() {

        cards.forEach((card) => {

            const currentSlot = Number(card.dataset.slot);

            const nextSlot = (currentSlot + 1) % cards.length;

            card.dataset.slot = String(nextSlot);

        });

    }

    // Start automatic shuffle.
    function startShuffle() {

        if (
            timer !== null ||
            reducedMotion.matches ||
            pointerInside ||
            keyboardFocus ||
            document.hidden
        ) {
            return;
        }

        timer = window.setInterval(advanceStack, 6000);

    }

    // Stop automatic shuffle.
    function stopShuffle() {

        if (timer !== null) {
            window.clearInterval(timer);
            timer = null;
        }

    }

    // Check whether automatic movement should pause.
    function updateShuffle() {

        const shouldPause =
            pointerInside ||
            keyboardFocus ||
            document.hidden ||
            reducedMotion.matches;

        if (shouldPause) {
            stopShuffle();
        } else {
            startShuffle();
        }

    }

    // Pause when pointer enters the panel.
    stack.addEventListener('mouseenter', () => {

        pointerInside = true;
        updateShuffle();

    });

    stack.addEventListener('mouseleave', () => {

        pointerInside = false;
        updateShuffle();

    });

    // Pause when keyboard users interact with the panel.
    stack.addEventListener('focusin', () => {

        keyboardFocus = true;
        updateShuffle();

    });

    stack.addEventListener('focusout', (event) => {

        if (!stack.contains(event.relatedTarget)) {
            keyboardFocus = false;
            updateShuffle();
        }

    });

    // Manual shuffle button.
    nextButton?.addEventListener('click', () => {

        advanceStack();

    });

    // Pause when browser tab becomes inactive.
    document.addEventListener('visibilitychange', updateShuffle);

    // Respond to reduced-motion preference changes.
    reducedMotion.addEventListener?.('change', updateShuffle);

    // Initial activation.
    updateShuffle();

});

/* =========================================
   THEORY CAROUSEL
========================================= */

document.querySelectorAll('[data-theory-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('[data-theory-track]');
    const previousButton = carousel.querySelector('[data-theory-prev]');
    const nextButton = carousel.querySelector('[data-theory-next]');

    if (!track || !previousButton || !nextButton) {
        return;
    }

    const getScrollDistance = () => {
        const card = track.querySelector('.case-theory-card');

        if (!card) {
            return track.clientWidth * 0.8;
        }

        const gap = parseFloat(getComputedStyle(track).gap) || 0;

        return card.offsetWidth + gap;
    };

    const updateNavigation = () => {
        const atStart = track.scrollLeft <= 2;
        const atEnd =
            track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;

        previousButton.disabled = atStart;
        nextButton.disabled = atEnd;
    };

    previousButton.addEventListener('click', () => {
        track.scrollBy({
            left: -getScrollDistance(),
            behavior: 'smooth',
        });
    });

    nextButton.addEventListener('click', () => {
        track.scrollBy({
            left: getScrollDistance(),
            behavior: 'smooth',
        });
    });

    track.addEventListener('scroll', updateNavigation, {
        passive: true,
    });

    window.addEventListener('resize', updateNavigation);

    updateNavigation();
});

/* =========================================
   INFORMATION CONTRIBUTION FORM
========================================= */

document.querySelectorAll('[data-information-form]').forEach((form) => {

    const sourceHelp = form.querySelector(
        '[data-information-source-help]'
    );

    const imageSection = form.querySelector(
        '[data-information-images]'
    );

    const subjectHelp = form.querySelector(
        '[data-information-subject-help]'
    );

    const contentLabel = form.querySelector(
        '[data-information-content-label]'
    );

    const contentHelp = form.querySelector(
        '[data-information-content-help]'
    );

    const contextLabel = form.querySelector(
        '[data-information-context-label]'
    );

    const contextHelp = form.querySelector(
        '[data-information-context-help]'
    );

    const contentInput = form.querySelector(
        '[name="information_content"]'
    );

    const contextInput = form.querySelector(
        '[name="context_note"]'
    );


    const categoryContent = {

        ADD_INFORMATION: {
            subjectHelp: 'Provide a concise title describing the additional information.',
            contentLabel: 'Additional Information',
            contentHelp: 'Describe the new information you want to add to the case.',
            contextLabel: 'Context / Additional Notes',
            contextHelp: 'Explain the historical or factual context of this information.',
            sourceHelp: 'Supporting Sources are optional for additional information.',
            contentPlaceholder: 'Describe the additional information and relevant details...',
            contextPlaceholder: 'Explain where this information comes from or why it matters...',
        },

        ADD_SOURCES: {
            subjectHelp: 'Identify the topic or subject covered by the new references.',
            contentLabel: 'Source Information',
            contentHelp: 'Describe the references you are introducing and what they contain.',
            contextLabel: 'Reason for Adding Sources',
            contextHelp: 'Explain why these references should be included in the case documentation.',
            sourceHelp: 'At least one complete Source is required for this contribution.',
            contentPlaceholder: 'Describe the information contained in these references...',
            contextPlaceholder: 'Explain how these references support the case documentation...',
        },

        SUGGEST_CORRECTION: {
            subjectHelp: 'Identify the existing information or section that needs correction.',
            contentLabel: 'Proposed Correction',
            contentHelp: 'Provide the corrected information you propose to use.',
            contextLabel: 'Reason for Correction',
            contextHelp: 'Explain what is inaccurate in the existing information and why it should be corrected.',
            sourceHelp: 'At least one supporting Source is required for a correction proposal.',
            contentPlaceholder: 'Write the proposed corrected information...',
            contextPlaceholder: 'Explain the problem with the existing information and justify your correction...',
        },

        ADD_VISUAL_MATERIALS: {
            subjectHelp: 'Give the visual materials a descriptive subject or title.',
            contentLabel: 'Visual Material Description',
            contentHelp: 'Describe the images and explain what they document.',
            contextLabel: 'Visual Context',
            contextHelp: 'Explain the historical or documentary context of the submitted images.',
            sourceHelp: 'Supporting Sources are optional. Add them when the images have identifiable references.',
            contentPlaceholder: 'Describe the submitted visual materials...',
            contextPlaceholder: 'Explain the origin, context, or relevance of the images...',
        },

    };


    function updateInformationForm() {

        const selected = form.querySelector(
            'input[name="information_type"]:checked'
        );

        if (!selected) {
            return;
        }

        const type = selected.value;
        const content = categoryContent[type];

        if (!content) {
            return;
        }

        // Update contextual instructions.
        subjectHelp.textContent = content.subjectHelp;

        contentLabel.textContent = content.contentLabel;
        contentHelp.textContent = content.contentHelp;
        contentInput.placeholder = content.contentPlaceholder;

        contextLabel.textContent = content.contextLabel;
        contextHelp.textContent = content.contextHelp;
        contextInput.placeholder = content.contextPlaceholder;

        sourceHelp.textContent = content.sourceHelp;

        // Visual Materials are only displayed for the relevant category.
        imageSection.hidden = type !== 'ADD_VISUAL_MATERIALS';
    }


    form.querySelectorAll(
        'input[name="information_type"]'
    ).forEach((radio) => {

        radio.addEventListener(
            'change',
            updateInformationForm
        );

    });


    // Initialize form using the currently selected category.
    updateInformationForm();

});
