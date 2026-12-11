@php
    $resolvedProcessGalleries = $processGalleries ?? \App\Models\SectionGallery::getFrontendData()['processGalleries'];
@endphp
<script>
    var processGalleries = @json($resolvedProcessGalleries);
    var processAutoScrollTimer = null;
    var processGalleryCaptureCleanup = null;

    function stopProcessGalleryAutoScroll() {
        if (processAutoScrollTimer) {
            clearInterval(processAutoScrollTimer);
            processAutoScrollTimer = null;
        }
        if (processGalleryCaptureCleanup) {
            processGalleryCaptureCleanup();
            processGalleryCaptureCleanup = null;
        }
    }

    function startProcessGalleryAutoScroll(wrapEl) {
        stopProcessGalleryAutoScroll();

        var mfp = window.jQuery && $.magnificPopup ? $.magnificPopup.instance : null;
        if (!mfp || !mfp.items || mfp.items.length <= 1) return;

        processAutoScrollTimer = setInterval(function() {
            var inst = window.jQuery && $.magnificPopup ? $.magnificPopup.instance : null;
            if (!inst || !inst.isOpen) {
                stopProcessGalleryAutoScroll();
                return;
            }
            inst.next();
        }, 2500);

        var onUserInteraction = function() {
            stopProcessGalleryAutoScroll();
        };

        var onKeyDown = function(e) {
            if (e.key === 'ArrowLeft' || e.key === 'ArrowRight' || e.key === 'Escape') {
                stopProcessGalleryAutoScroll();
            }
        };

        setTimeout(function() {
            var inst = window.jQuery && $.magnificPopup ? $.magnificPopup.instance : null;
            if (!inst || !inst.isOpen || !processAutoScrollTimer) return;

            if (wrapEl) {
                wrapEl.addEventListener('click', onUserInteraction, true);
                wrapEl.addEventListener('touchstart', onUserInteraction, { capture: true, passive: true });
            }
            document.addEventListener('keydown', onKeyDown, true);

            processGalleryCaptureCleanup = function() {
                if (wrapEl) {
                    wrapEl.removeEventListener('click', onUserInteraction, true);
                    wrapEl.removeEventListener('touchstart', onUserInteraction, true);
                }
                document.removeEventListener('keydown', onKeyDown, true);
            };
        }, 50);
    }

    function openProcessGallery(topic) {
        if (!processGalleries[topic] || !processGalleries[topic].length) return;
        if (window.jQuery && $.magnificPopup) {
            stopProcessGalleryAutoScroll();
            $.magnificPopup.open({
                items: processGalleries[topic],
                type: 'image',
                gallery: {
                    enabled: true,
                    preload: [1, 2],
                    navigateByImgClick: true,
                    arrowMarkup: '<button title="%title%" type="button" class="mfp-arrow mfp-arrow-%dir%"></button>',
                    tPrev: 'Previous (Left arrow key)',
                    tNext: 'Next (Right arrow key)',
                    tCounter: '<span class="mfp-counter">%curr% of %total%</span>'
                },
                image: {
                    titleSrc: function(item) {
                        return '<strong style="font-size:15px; color:#fff;">' + (item.data.title || '') +
                            '</strong>';
                    }
                },
                callbacks: {
                    open: function() {
                        var wrapEl = this.wrap && this.wrap.length ? this.wrap[0] : null;
                        startProcessGalleryAutoScroll(wrapEl);
                    },
                    close: function() {
                        stopProcessGalleryAutoScroll();
                    }
                },
                mainClass: 'mfp-with-zoom mfp-img-mobile',
                closeOnContentClick: false,
                closeBtnInside: false
            });
        }
    }
</script>
