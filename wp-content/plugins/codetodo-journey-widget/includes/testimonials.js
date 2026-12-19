/* ═══════════════════════════════════════════════════════════
   CodeTodo Testimonials Grid — Frontend JS
   Handles: hover border + shadow color per card accent,
            glass card glow, Elementor live-editor support.
   ═══════════════════════════════════════════════════════════ */

(function () {
    'use strict';

    /**
     * Initialise all .ctts-card elements inside a given wrapper.
     * Called once on page load and again by Elementor's frontend hooks
     * whenever the widget is re-rendered in the editor.
     *
     * @param {HTMLElement} wrap  The .ctts-wrap root element.
     */
    function initTestimonials(wrap) {
        var cardBorder = wrap.dataset.cardBorder || '#E2E8F0';
        var cards      = wrap.querySelectorAll('.ctts-card');

        cards.forEach(function (card) {
            var accent        = card.dataset.accent        || '#1A7FE8';
            var type          = card.dataset.type          || 'regular';
            var defaultBorder = card.dataset.defaultBorder || cardBorder;
            var defaultShadow = card.dataset.defaultShadow || '0 2px 8px rgba(0,0,0,0.06)';

            /* ── mouseenter: accent glow ── */
            card.addEventListener('mouseenter', function () {
                card.style.boxShadow = '0 20px 48px ' + accent + '28, 0 6px 16px rgba(0,0,0,0.08)';

                if (type === 'regular') {
                    /* Tint the border with 34% opacity of accent */
                    card.style.border = '1.5px solid ' + accent + '55';
                } else {
                    /* Glass: boost border opacity */
                    card.style.border = '1px solid ' + accent + '66';
                }
            });

            /* ── mouseleave: restore defaults ── */
            card.addEventListener('mouseleave', function () {
                card.style.boxShadow = defaultShadow;

                if (type === 'regular') {
                    card.style.border = '1.5px solid ' + defaultBorder;
                } else {
                    card.style.border = '1px solid ' + defaultBorder;
                }
            });
        });
    }

    /* ── Find all widgets on the page and initialise them ── */
    function init() {
        document.querySelectorAll('.ctts-wrap').forEach(initTestimonials);
    }

    /* ── Standard DOM-ready bootstrap ── */
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    /* ── Elementor editor live-preview support ──
       Re-initialise whenever Elementor re-renders THIS specific widget
       so controls changes (colours, layout) reflect without page reload. */
    window.addEventListener('elementor/frontend/init', function () {
        if (
            window.elementorFrontend &&
            window.elementorFrontend.hooks
        ) {
            window.elementorFrontend.hooks.addAction(
                'frontend/element_ready/codetodo_testimonials.default',
                function ($scope) {
                    var wrap = $scope[0]
                        ? $scope[0].querySelector('.ctts-wrap')
                        : null;
                    if (wrap) initTestimonials(wrap);
                }
            );
        }
    });

})();
