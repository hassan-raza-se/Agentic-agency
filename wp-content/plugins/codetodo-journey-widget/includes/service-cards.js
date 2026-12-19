/* ═══════════════════════════════════════════════════════════
   CodeTodo Service Cards — Frontend JS
   Handles:
     • 3D card tilt + shine on mousemove  (mirrors React use3DCard)
     • Service row hover colors           (mirrors React ServiceRow)
     • View All / Show Less toggle        (mirrors React useState showAll)
     • CTA pill hover                     (inline style in React, here via JS)
     • Elementor live-editor support
   ═══════════════════════════════════════════════════════════ */

(function () {
    'use strict';

    /* ── Helper: hex/named color → rgba string ─────────────── */
    /* We need to build semi-transparent versions of accent colors for
       hover borders and shadows. We accept full 6-digit hex only. */
    function hexAlpha(hex, alpha) {
        hex = hex.replace('#', '');
        if (hex.length === 3) {
            hex = hex[0]+hex[0]+hex[1]+hex[1]+hex[2]+hex[2];
        }
        var r = parseInt(hex.substring(0,2), 16);
        var g = parseInt(hex.substring(2,4), 16);
        var b = parseInt(hex.substring(4,6), 16);
        return 'rgba(' + r + ',' + g + ',' + b + ',' + alpha + ')';
    }

    /* ── Initialise one .ctsc-wrap ──────────────────────────── */
    function initServiceCards(wrap) {
        if (!wrap || wrap.dataset.ctscInit === '1') return;
        wrap.dataset.ctscInit = '1';

        var cardBorder    = wrap.dataset.cardBorder          || '#E2E8F0';
        var rowNameColor  = wrap.dataset.rowNameColor        || '#1E293B';
        var rowNameHover  = wrap.dataset.rowNameHover        || '#1A7FE8';
        var rowIconBg     = wrap.dataset.rowIconBg           || '#F1F5F9';
        var rowIconHoverBg= wrap.dataset.rowIconHoverBg      || '#DBEAFE';
        var rowIconColor  = wrap.dataset.rowIconColor        || '#94A3B8';
        var rowIconHoverC = wrap.dataset.rowIconHoverColor   || '#1A7FE8';

        /* ══════════════════════════════════════════════════════
           1. SERVICE CARD — 3D TILT + SHINE + BORDER HOVER
        ══════════════════════════════════════════════════════ */
        var cards = wrap.querySelectorAll('.ctsc-card');

        cards.forEach(function (card) {
            var accent = card.dataset.accent || '#1A7FE8';
            var shine  = card.querySelector('.ctsc-shine');

            /* Enter: accent border + glow */
            card.addEventListener('mouseenter', function () {
                card.style.border     = '1px solid ' + hexAlpha(accent, 0.33);
                card.style.boxShadow  = '0 24px 64px ' + hexAlpha(accent, 0.14) + ', 0 6px 24px rgba(0,0,0,0.08)';
            });

            /* Leave: restore defaults + reset tilt */
            card.addEventListener('mouseleave', function () {
                card.style.border    = '1px solid ' + cardBorder;
                card.style.boxShadow = '0 4px 24px rgba(0,0,0,0.06), 0 1px 4px rgba(0,0,0,0.04)';
                card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale(1)';
                if (shine) { shine.style.opacity = '0'; }
            });

            /* Move: 3D tilt (max ±4deg, mirrors React use3DCard(4)) */
            card.addEventListener('mousemove', function (e) {
                var rect = card.getBoundingClientRect();
                var x    = e.clientX - rect.left;
                var y    = e.clientY - rect.top;
                var cx   = rect.width  / 2;
                var cy   = rect.height / 2;
                var rotX = ((y - cy) / cy) * -4;
                var rotY = ((x - cx) / cx) *  4;

                card.style.transform = 'perspective(1000px) rotateX(' + rotX + 'deg) rotateY(' + rotY + 'deg) scale(1.01)';

                /* Radial shine following cursor */
                if (shine) {
                    var px = (x / rect.width)  * 100;
                    var py = (y / rect.height) * 100;
                    shine.style.background = 'radial-gradient(circle at ' + px + '% ' + py + '%, rgba(255,255,255,0.18), transparent 65%)';
                    shine.style.opacity    = '1';
                }
            });
        });

        /* ══════════════════════════════════════════════════════
           2. SERVICE ROWS — hover color swap
        ══════════════════════════════════════════════════════ */
        var rows = wrap.querySelectorAll('.ctsc-service-row');

        rows.forEach(function (row) {
            var iconWrap = row.querySelector('.ctsc-svc-icon-wrap');
            var nameEl   = row.querySelector('.ctsc-svc-name');
            var chevron  = row.querySelector('.ctsc-svc-chevron');

            row.addEventListener('mouseenter', function () {
                if (iconWrap) {
                    iconWrap.style.background = rowIconHoverBg;
                    iconWrap.style.color      = rowIconHoverC;
                }
                if (nameEl)  { nameEl.style.color  = rowNameHover; }
                if (chevron) { chevron.style.stroke = rowNameHover; }
            });

            row.addEventListener('mouseleave', function () {
                if (iconWrap) {
                    iconWrap.style.background = rowIconBg;
                    iconWrap.style.color      = rowIconColor;
                }
                if (nameEl)  { nameEl.style.color  = rowNameColor; }
                if (chevron) {
                    chevron.style.stroke = rowIconColor;
                }
            });
        });

        /* ══════════════════════════════════════════════════════
           3. VIEW ALL / SHOW LESS TOGGLE
        ══════════════════════════════════════════════════════ */
        var toggleBtns = wrap.querySelectorAll('.ctsc-view-all-btn');

        toggleBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var list    = btn.closest('.ctsc-service-list');
                if (!list) return;

                var isOpen  = btn.getAttribute('aria-expanded') === 'true';
                var hidden  = list.querySelectorAll('.ctsc-row-hidden');
                var textEl  = btn.querySelector('.ctsc-view-all-text');
                var labelMore = btn.dataset.labelMore;
                var labelLess = btn.dataset.labelLess;

                if (isOpen) {
                    /* Collapse: hide extra rows */
                    var visCount = parseInt(list.dataset.vis, 10) || 5;
                    var allRows  = list.querySelectorAll('.ctsc-service-row');
                    allRows.forEach(function (r, i) {
                        if (i >= visCount) {
                            r.classList.add('ctsc-row-hidden');
                            r.style.display = 'none';
                        }
                    });
                    btn.setAttribute('aria-expanded', 'false');
                    if (textEl) textEl.textContent = labelMore;
                    /* Re-mark last visible border */
                    markLastVisible(list);
                } else {
                    /* Expand: show all rows */
                    var allRows2 = list.querySelectorAll('.ctsc-service-row');
                    allRows2.forEach(function (r) {
                        r.classList.remove('ctsc-row-hidden');
                        r.style.display = '';
                        r.style.borderBottom = '';  /* restore divider */
                    });
                    btn.setAttribute('aria-expanded', 'true');
                    if (textEl) textEl.textContent = labelLess;
                    markLastVisible(list);
                }
            });
        });

        /* ── Mark the last visible row so CSS removes its border ── */
        function markLastVisible(list) {
            var allRows = list.querySelectorAll('.ctsc-service-row');
            var lastVis = null;
            allRows.forEach(function (r) {
                r.classList.remove('ctsc-last-visible');
                if (!r.classList.contains('ctsc-row-hidden') && r.style.display !== 'none') {
                    lastVis = r;
                }
            });
            if (lastVis) lastVis.classList.add('ctsc-last-visible');
        }

        /* Run initial mark for each list */
        wrap.querySelectorAll('.ctsc-service-list').forEach(markLastVisible);

        /* ══════════════════════════════════════════════════════
           4. INITIAL ROW DISPLAY SYNC
              (rows with ctsc-row-hidden need display:none on init)
        ══════════════════════════════════════════════════════ */
        wrap.querySelectorAll('.ctsc-row-hidden').forEach(function (r) {
            r.style.display = 'none';
        });
    }

    /* ── Bootstrap all widgets on the page ─────────────────── */
    function init() {
        document.querySelectorAll('.ctsc-wrap').forEach(initServiceCards);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    /* ── Elementor editor live-preview support ────────────── */
    window.addEventListener('elementor/frontend/init', function () {
        if (window.elementorFrontend && window.elementorFrontend.hooks) {
            window.elementorFrontend.hooks.addAction(
                'frontend/element_ready/codetodo_service_cards.default',
                function ($scope) {
                    var wrap = $scope[0] ? $scope[0].querySelector('.ctsc-wrap') : null;
                    if (wrap) {
                        /* Reset init flag so reinit runs fresh after editor change */
                        delete wrap.dataset.ctscInit;
                        initServiceCards(wrap);
                    }
                }
            );
        }
    });

})();
