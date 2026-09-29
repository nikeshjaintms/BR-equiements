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
        // Universal Mobile Horizontal Auto-Scroller
        (function() {
            function runAutoScroller() {
                if (window.innerWidth > 991) return;
                var targets = document.querySelectorAll('.auto-scroll-row, .process-steps-row, .lift-systems-row, .metric-cards-row, .solutions-cards-row, .why-choose-row, .features-cards-row, .applications-cards-row');
                targets.forEach(function(row) {
                    if (row.dataset.scrollerActive) return;
                    row.dataset.scrollerActive = 'true';
                    
                    var isUserActive = false;
                    var timeoutHandle = null;
                    
                    setInterval(function() {
                        if (isUserActive || window.innerWidth > 991) return;
                        var first = row.querySelector('div[class*="col-"]');
                        var step = first ? first.offsetWidth + 12 : 270;
                        var max = row.scrollWidth - row.clientWidth;
                        
                        if (row.scrollLeft >= max - 12) {
                            row.scrollTo({ left: 0, behavior: 'smooth' });
                        } else {
                            row.scrollBy({ left: step, behavior: 'smooth' });
                        }
                    }, 3000);
                    
                    row.addEventListener('touchstart', function() {
                        isUserActive = true;
                        if (timeoutHandle) clearTimeout(timeoutHandle);
                    }, { passive: true });
                    
                    row.addEventListener('touchend', function() {
                        timeoutHandle = setTimeout(function() { isUserActive = false; }, 3500);
                    }, { passive: true });
                    
                    row.addEventListener('mouseenter', function() { isUserActive = true; });
                    row.addEventListener('mouseleave', function() { isUserActive = false; });
                });
            }
            
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', runAutoScroller);
            } else {
                runAutoScroller();
            }
            window.addEventListener('resize', runAutoScroller);
        })();
    </script>