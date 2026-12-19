(function(){
    'use strict';

    function getVisible(wrap){
        var w = window.innerWidth || document.documentElement.clientWidth;
        if (w < 640) return parseInt(wrap.dataset.visibleMobile || '1', 10);
        if (w < 1024) return parseInt(wrap.dataset.visibleTablet || '2', 10);
        return parseInt(wrap.dataset.visibleDesktop || '3', 10);
    }
    function getGap(wrap){
        var w = window.innerWidth || document.documentElement.clientWidth;
        return w < 640 ? parseInt(wrap.dataset.gapMobile || '14', 10) : parseInt(wrap.dataset.gapDesktop || '20', 10);
    }

    function init(wrap){
        if (!wrap || wrap.dataset.ctvtcInit === 'yes') return;
        wrap.dataset.ctvtcInit = 'yes';

        var track = wrap.querySelector('.ctvtc-track');
        if (!track) return;
        var cards = Array.prototype.slice.call(wrap.querySelectorAll('.ctvtc-card'));
        var dotsWrap = wrap.querySelector('.ctvtc-dots');
        var prevBtn = wrap.querySelector('.ctvtc-prev');
        var nextBtn = wrap.querySelector('.ctvtc-next');
        var state = { current: 0, dragging: false, dragStart: 0, dragDelta: 0 };

        function setupCardMedia(card){
            var video = card.querySelector('.ctvtc-video');
            var posterLayer = card.querySelector('.ctvtc-poster-layer');
            if (!video) return;

            function playVideo(autoMode){
                try {
                    if (wrap.dataset.controls === 'yes') video.controls = true;
                    video.muted = !!autoMode;
                    var promise = video.play();
                    if (promise && typeof promise.then === 'function') {
                        promise.then(function(){
                            card.classList.add('is-playing');
                            if (posterLayer) posterLayer.style.pointerEvents = 'none';
                        }).catch(function(){
                            card.classList.remove('is-playing');
                        });
                    } else {
                        card.classList.add('is-playing');
                    }
                } catch (e) {}
            }
            function pauseVideo(){
                try { video.pause(); } catch (e) {}
            }

            card.addEventListener('click', function(){
                if (!card.classList.contains('is-playing')) {
                    playVideo(false);
                }
            });

            video.addEventListener('play', function(){ card.classList.add('is-playing'); });
            video.addEventListener('pause', function(){
                if (video.currentTime <= 0.1 || video.ended) {
                    card.classList.remove('is-playing');
                }
            });
            video.addEventListener('ended', function(){
                if (wrap.dataset.loop !== 'yes') {
                    card.classList.remove('is-playing');
                    try { video.currentTime = 0; } catch (e) {}
                }
            });

            card._playVideoAuto = function(){ playVideo(true); };
            card._pauseVideo = pauseVideo;
        }

        cards.forEach(setupCardMedia);

        function renderDots(maxIndex){
            if (!dotsWrap) return;
            dotsWrap.innerHTML = '';
            if (maxIndex <= 0) { dotsWrap.style.display = 'none'; return; }
            dotsWrap.style.display = 'flex';
            for (var i=0;i<=maxIndex;i++){
                var b = document.createElement('button');
                b.type = 'button';
                b.className = 'ctvtc-dot' + (i === state.current ? ' is-active' : '');
                b.setAttribute('aria-label', 'Go to slide ' + (i+1));
                (function(index){ b.addEventListener('click', function(){ state.current = index; update(); }); })(i);
                dotsWrap.appendChild(b);
            }
        }

        function update(){
            var visible = Math.max(1, getVisible(wrap));
            var gap = getGap(wrap);
            var maxIndex = Math.max(0, cards.length - visible);
            if (state.current > maxIndex) state.current = maxIndex;
            wrap.style.setProperty('--ctvtc-gap', gap + 'px');
            wrap.style.setProperty('--ctvtc-card-width', (100/visible) + '%');
            wrap.style.setProperty('--ctvtc-card-gap-offset', (gap * (visible - 1) / visible) + 'px');
            var dragOffset = state.dragging ? state.dragDelta * 0.3 : 0;
            track.style.transition = state.dragging ? 'none' : 'transform .45s cubic-bezier(.4,0,.2,1)';
            track.style.transform = 'translateX(calc(-' + (state.current * (100 / visible)) + '% - ' + (state.current * gap * (1 / visible)) + 'px + ' + dragOffset + 'px))';
            renderDots(maxIndex);
            if (prevBtn) prevBtn.disabled = state.current === 0;
            if (nextBtn) nextBtn.disabled = state.current >= maxIndex;
        }

        function playVisible(){
            var visible = Math.max(1, getVisible(wrap));
            cards.forEach(function(card, i){
                if (i >= state.current && i < state.current + visible && card._playVideoAuto) {
                    card._playVideoAuto();
                }
            });
        }

        function prev(){ state.current = Math.max(0, state.current - 1); update(); }
        function next(){
            var maxIndex = Math.max(0, cards.length - Math.max(1, getVisible(wrap)));
            state.current = Math.min(maxIndex, state.current + 1); update();
        }
        if (prevBtn) prevBtn.addEventListener('click', prev);
        if (nextBtn) nextBtn.addEventListener('click', next);

        var mask = wrap.querySelector('.ctvtc-track-mask');
        if (mask){
            mask.addEventListener('pointerdown', function(e){ state.dragging=true; state.dragStart=e.clientX; state.dragDelta=0; if (mask.setPointerCapture) mask.setPointerCapture(e.pointerId); });
            mask.addEventListener('pointermove', function(e){ if(!state.dragging) return; state.dragDelta = e.clientX - state.dragStart; update(); });
            function stopDrag(){
                if(!state.dragging) return;
                if (Math.abs(state.dragDelta) > 50){ if (state.dragDelta < 0) next(); else prev(); }
                state.dragging=false; state.dragDelta=0; update();
            }
            mask.addEventListener('pointerup', stopDrag);
            mask.addEventListener('pointerleave', stopDrag);
            mask.addEventListener('pointercancel', stopDrag);
        }

        if (wrap.dataset.autoplay === 'yes' && 'IntersectionObserver' in window){
            var played = false;
            var observer = new IntersectionObserver(function(entries){
                entries.forEach(function(entry){
                    if (!played && entry.isIntersecting){ played = true; playVisible(); }
                });
            }, { threshold: 0.35 });
            observer.observe(wrap);
        }

        update();
        window.addEventListener('resize', update);
    }

    function boot(context){
        var root = context || document;
        root.querySelectorAll('.ctvtc-wrap').forEach(init);
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function(){ boot(document); }); else boot(document);

    if (window.elementorFrontend && window.elementorFrontend.hooks) {
        window.elementorFrontend.hooks.addAction('frontend/element_ready/codetodo_video_testimonials_carousel.default', function($scope){
            var root = $scope && $scope[0] ? $scope[0] : null;
            if (root) boot(root);
        });
    }
})();
