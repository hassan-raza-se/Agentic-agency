/* ═══════════════════════════════════════════════════════
   CodeTodo Journey Timeline — Frontend JS
   3D card tilt + hover effects
   ═══════════════════════════════════════════════════════ */

(function () {
    'use strict';

    function initTimeline(wrap) {
        var cardBg     = wrap.dataset.cardBg     || '#FFFFFF';
        var cardBorder = wrap.dataset.cardBorder  || '#E2E8F0';
        var cardRadius = wrap.dataset.cardRadius  || '12';

        /* ── Cards: hover border + 3D tilt + shine ── */
        var cards = wrap.querySelectorAll('.ctjt-card');

        cards.forEach(function (card) {
            var accent = card.dataset.accent || '#1A7FE8';
            var shine  = card.querySelector('.ctjt-shine');

            card.addEventListener('mouseenter', function () {
                card.style.border     = '1.5px solid ' + accent + '55';
                card.style.boxShadow  = '0 20px 48px ' + accent + '28, 0 6px 16px rgba(0,0,0,0.08)';
            });

            card.addEventListener('mouseleave', function () {
                card.style.border     = '1.5px solid ' + cardBorder;
                card.style.boxShadow  = '0 2px 8px rgba(0,0,0,0.06)';
                card.style.transform  = 'perspective(800px) rotateX(0deg) rotateY(0deg) scale(1)';
                if (shine) shine.style.opacity = '0';
            });

            card.addEventListener('mousemove', function (e) {
                var rect = card.getBoundingClientRect();
                var x    = e.clientX - rect.left;
                var y    = e.clientY - rect.top;
                var cx   = rect.width  / 2;
                var cy   = rect.height / 2;
                var rotX = ((y - cy) / cy) * -7;
                var rotY = ((x - cx) / cx) *  7;

                card.style.transform = 'perspective(800px) rotateX(' + rotX + 'deg) rotateY(' + rotY + 'deg) scale(1.03)';

                if (shine) {
                    var px = (x / rect.width)  * 100;
                    var py = (y / rect.height) * 100;
                    shine.style.background = 'radial-gradient(circle at ' + px + '% ' + py + '%, rgba(255,255,255,0.2), transparent 65%)';
                    shine.style.opacity    = '1';
                }
            });
        });

        /* ── Badges: hover handled via CSS ── */
        /* ── Dots: hover handled via CSS ── */
    }

    function init() {
        var wraps = document.querySelectorAll('.ctjt-wrap');
        wraps.forEach(initTimeline);
    }

    /* Run on DOM ready and also after Elementor frontend re-renders */
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    /* Elementor Editor live preview support */
    window.addEventListener('elementor/frontend/init', function () {
        if (window.elementorFrontend && window.elementorFrontend.hooks) {
            window.elementorFrontend.hooks.addAction(
                'frontend/element_ready/codetodo_journey_timeline.default',
                function ($scope) {
                    var wrap = $scope[0] ? $scope[0].querySelector('.ctjt-wrap') : null;
                    if (wrap) initTimeline(wrap);
                }
            );
        }
    });

})();
