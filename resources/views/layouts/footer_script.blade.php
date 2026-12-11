    <!-- JS here -->
    <script src="{{ asset('js/vendor/modernizr-3.5.0.min.js') }}"></script>
    <script src="{{ asset('js/vendor/jquery-1.12.4.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/one-page-nav-min.js') }}"></script>
    <script src="{{ asset('js/slick.min.js') }}"></script>
    <script src="{{ asset('js/ajax-form.js') }}"></script>
    <script src="{{ asset('js/paroller.js') }}"></script>
    <script src="{{ asset('js/wow.min.js') }}"></script>
    <script src="{{ asset('js/js_isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('js/imagesloaded.min.js') }}"></script>
    <script src="{{ asset('js/jquery.meanmenu.min.js') }}"></script>
    <script src="{{ asset('js/parallax.min.js') }}"></script>
    <script src="{{ asset('js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('js/jquery.scrollUp.min.js') }}"></script>
    <script src="{{ asset('js/parallax-scroll.js') }}"></script>
    <script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/element-in-view.js') }}"></script>
    <script src="{{ asset('js/main.js') }}?v={{ time() }}"></script>
    <script>
        // Mobile Horizontal Scroll Controls (Auto-scroller disabled)
        (function() {

            function initManualScrollControls() {
                var wraps = document.querySelectorAll('.mobile-scroll-wrap');
                wraps.forEach(function(wrap) {
                    if (wrap.dataset.manualScrollInit === 'true') return;
                    var row = wrap.querySelector('[data-manual-scroll="true"]');
                    var prevBtn = wrap.querySelector('.mobile-scroll-prev');
                    var nextBtn = wrap.querySelector('.mobile-scroll-next');
                    if (!row || !prevBtn || !nextBtn) return;

                    var cards = Array.prototype.slice.call(row.children).filter(function(el) {
                        return el.matches('div[class*="col-"]');
                    });
                    if (!cards.length) return;

                    wrap.dataset.manualScrollInit = 'true';

                    var pendingIdx = null;
                    var snapRestoreTimer = null;

                    function getTargetLeft(idx) {
                        var maxScroll = Math.max(0, row.scrollWidth - row.clientWidth);
                        var rawLeft = cards[idx].offsetLeft - cards[0].offsetLeft;
                        return Math.min(Math.max(0, rawLeft), maxScroll);
                    }

                    function getActiveIndex() {
                        if (pendingIdx !== null) return pendingIdx;
                        var maxScroll = Math.max(0, row.scrollWidth - row.clientWidth);
                        if (maxScroll > 0 && row.scrollLeft >= maxScroll - 6) {
                            return cards.length - 1;
                        }
                        var bestIdx = 0;
                        var bestDiff = Infinity;
                        for (var i = 0; i < cards.length; i++) {
                            var diff = Math.abs(row.scrollLeft - getTargetLeft(i));
                            if (diff < bestDiff) {
                                bestDiff = diff;
                                bestIdx = i;
                            }
                        }
                        return bestIdx;
                    }

                    function scrollToCard(idx) {
                        var clamped = Math.max(0, Math.min(cards.length - 1, idx));
                        var targetLeft = getTargetLeft(clamped);
                        pendingIdx = clamped;

                        if (snapRestoreTimer) clearTimeout(snapRestoreTimer);
                        row.style.setProperty('scroll-snap-type', 'none', 'important');
                        row.scrollTo({ left: targetLeft, behavior: 'smooth' });

                        prevBtn.disabled = clamped <= 0;
                        nextBtn.disabled = clamped >= cards.length - 1;

                        snapRestoreTimer = setTimeout(function() {
                            pendingIdx = null;
                            row.style.removeProperty('scroll-snap-type');
                            syncControls();
                        }, 450);
                    }

                    function syncControls() {
                        if (pendingIdx !== null) return;
                        var maxScroll = Math.max(0, row.scrollWidth - row.clientWidth);
                        prevBtn.disabled = row.scrollLeft <= 4;
                        nextBtn.disabled = maxScroll <= 4 || row.scrollLeft >= maxScroll - 4;
                    }

                    prevBtn.addEventListener('click', function() {
                        scrollToCard(getActiveIndex() - 1);
                    });

                    nextBtn.addEventListener('click', function() {
                        scrollToCard(getActiveIndex() + 1);
                    });

                    var ticking = false;
                    row.addEventListener('scroll', function() {
                        if (!ticking) {
                            window.requestAnimationFrame(function() {
                                syncControls();
                                ticking = false;
                            });
                            ticking = true;
                        }
                    }, { passive: true });

                    window.addEventListener('resize', syncControls);
                    window.addEventListener('load', syncControls);
                    syncControls();
                });
            }
            
            function initAll() {
                initManualScrollControls();
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initAll);
            } else {
                initAll();
            }
            window.addEventListener('resize', initAll);
        })();
    </script>