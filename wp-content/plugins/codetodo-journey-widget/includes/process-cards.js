(function () {
    'use strict';

    function supportsHover() {
        return window.matchMedia('(hover: hover)').matches && window.matchMedia('(pointer: fine)').matches;
    }

    function initCards(scope) {
        var wraps = (scope || document).querySelectorAll('.ctpp-wrap');
        wraps.forEach(function (wrap) {
            var borderDefault = wrap.dataset.cardBorder || '#D9E4F1';
            var shadowDefault = wrap.dataset.cardShadow || '0 2px 12px rgba(0,0,0,0.05)';
            var shadowHover = wrap.dataset.cardShadowHover || '0 20px 56px rgba(26,127,232,0.14), 0 6px 20px rgba(0,0,0,0.08)';
            var desktopOnlyTilt = wrap.dataset.desktopOnlyTilt === 'yes';
            var canTilt = !desktopOnlyTilt || supportsHover();

            wrap.querySelectorAll('.ctpp-row').forEach(function (row) {
                var card = row.querySelector('.ctpp-card');
                var shine = row.querySelector('.ctpp-shine');
                if (!card) return;

                function setHoverState(state) {
                    row.classList.toggle('is-hovered', state);
                    card.classList.toggle('is-hovered', state);
                }

                card.addEventListener('mouseenter', function () {
                    var accent = card.dataset.accent || '#1A7FE8';
                    card.style.borderColor = accent + '40';
                    card.style.boxShadow = shadowHover;
                    setHoverState(true);
                });

                card.addEventListener('mouseleave', function () {
                    card.style.borderColor = borderDefault;
                    card.style.boxShadow = shadowDefault;
                    card.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg) scale(1)';
                    if (shine) shine.style.opacity = '0';
                    setHoverState(false);
                });

                card.addEventListener('mousemove', function (e) {
                    if (!canTilt) return;

                    var rect = card.getBoundingClientRect();
                    var x = e.clientX - rect.left;
                    var y = e.clientY - rect.top;
                    var cx = rect.width / 2;
                    var cy = rect.height / 2;
                    var rotX = ((y - cy) / cy) * -5;
                    var rotY = ((x - cx) / cx) * 5;

                    card.style.transform = 'perspective(900px) rotateX(' + rotX + 'deg) rotateY(' + rotY + 'deg) scale(1.01)';

                    if (shine) {
                        var px = (x / rect.width) * 100;
                        var py = (y / rect.height) * 100;
                        shine.style.background = 'radial-gradient(circle at ' + px + '% ' + py + '%, rgba(255,255,255,0.24), transparent 65%)';
                        shine.style.opacity = '1';
                    }
                });
            });
        });
    }

    function boot(scope) {
        initCards(scope);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { boot(document); });
    } else {
        boot(document);
    }

    if (window.elementorFrontend && window.elementorFrontend.hooks) {
        window.elementorFrontend.hooks.addAction('frontend/element_ready/global', function ($scope) {
            boot($scope[0]);
        });
    }
})();
