@php
    $resolvedProcessGalleries = $processGalleries ?? \App\Models\SectionGallery::getFrontendData()['processGalleries'];
@endphp
<script>
    var processGalleries = @json($resolvedProcessGalleries);

    function openProcessGallery(topic) {
        if (!processGalleries[topic] || !processGalleries[topic].length) return;
        if (window.jQuery && $.magnificPopup) {
            $.magnificPopup.open({
                items: processGalleries[topic],
                type: 'image',
                gallery: {
                    enabled: true,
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
                mainClass: 'mfp-with-zoom mfp-img-mobile',
                closeOnContentClick: false,
                closeBtnInside: false
            });
        }
    }
</script>
