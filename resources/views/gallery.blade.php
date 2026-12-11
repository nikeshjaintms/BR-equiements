@extends('layouts.layout')
@section('content')

<!-- 1. HERO BANNER -->
<section class="gallery-hero-banner py-5">
    <div class="gallery-gear-watermark"></div>
    <div class="container-fluid px-xl-5 px-lg-4 px-3">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="gallery-hero-badge d-inline-flex align-items-center font-weight-bold text-uppercase py-1 px-3 rounded mb-3">
                    <i class="fas fa-industry mr-2"></i> REAL COMMISSIONED SITES • OVER 3000+ UNITS ACROSS INDIA
                </span>
                <h1 class="gallery-hero-title mb-3">
                    Project &amp; Installation Gallery
                </h1>
                <div class="gallery-breadcrumb-nav d-flex align-items-center small text-light" style="gap: 8px;">
                    <a href="{{ route('home') }}"><i class="fas fa-home mr-1"></i> Home</a>
                    <span>/</span>
                    <span class="text-white font-weight-bold">Gallery</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. GALLERY SHOWCASE GRID (GROUPED ALBUM CARDS) -->
<section class="gallery-main-section bg-white py-5">
    <div class="container-fluid px-xl-5 px-lg-4 px-3">
        
        <div class="gallery-grid-header text-center mx-auto mb-5" style="max-width: 760px;">
            <span class="section-tag-red d-inline-block font-weight-bold text-uppercase small mb-2">COMMISSIONED PROJECT SHOWCASE</span>
            <h2 class="gallery-grid-title mb-3">
                Real Installations &amp; Hydraulic Lift Deployments
            </h2>
            <p class="text-muted mb-0" style="font-size: 15.5px;">
                Browse our real-world manufacturing and installation photographs of industrial hydraulic lifts across India. Click any card to view all project photos.
            </p>
        </div>

        @php
            $albums = $galleryAlbums ?? collect();
            $albumsPayload = $albums->map(function ($album) {
                return [
                    'title' => $album['title'],
                    'photos' => array_map(function ($photo) {
                        return [
                            'url' => $photo['url'],
                            'title' => $photo['title'],
                        ];
                    }, $album['photos']),
                ];
            })->values();
        @endphp

        <div class="row" id="galleryContainer">
            @forelse($albums as $idx => $album)
                @php
                    $photoCount = count($album['photos']);
                @endphp
                <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-4">
                    <div class="gallery-card rounded overflow-hidden h-100"
                         style="cursor: pointer;"
                         onclick="openGalleryModal({{ $idx }})">
                        <div class="gallery-media-wrap">
                            <img src="{{ $album['cover_url'] }}"
                                 alt="{{ $album['title'] }}"
                                 onerror="this.src='{{ asset('img/services/direct_system_on_struture.jpg') }}'">
                            @if($photoCount > 1)
                                <span class="gallery-overlay-badge">
                                    <i class="fas fa-images mr-1"></i> {{ $photoCount }} Photos
                                </span>
                            @endif
                            <div class="gallery-hover-overlay d-flex flex-column align-items-center justify-content-center text-center">
                                <div class="btn-preview-zoom d-flex align-items-center justify-content-center mb-2">
                                    <i class="fas {{ $photoCount > 1 ? 'fa-images' : 'fa-search-plus' }}"></i>
                                </div>
                                <span class="gallery-hover-text font-weight-bold text-uppercase">
                                    {{ $photoCount > 1 ? "View All {$photoCount} Photos" : 'Click To Enlarge' }}
                                </span>
                            </div>
                        </div>
                        <div class="gallery-info-box p-3 d-flex align-items-center justify-content-between">
                            <h4 class="gallery-item-title mb-0">{{ $album['title'] }}</h4>
                            <span class="text-danger small font-weight-bold text-nowrap ml-2">
                                <i class="fas {{ $photoCount > 1 ? 'fa-images' : 'fa-expand-alt' }} mr-1"></i>
                                {{ $photoCount > 1 ? "{$photoCount} Photos" : 'View' }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No gallery photos uploaded yet.</p>
                </div>
            @endforelse
        </div>

    </div>
</section>

<!-- 3. FULLSCREEN MULTI-IMAGE LIGHTBOX MODAL -->
<div class="gallery-modal-overlay align-items-center justify-content-center" id="galleryModal" onclick="closeGalleryModal(event)">
    <div class="gallery-modal-content rounded overflow-hidden" onclick="event.stopPropagation()">
        <button type="button" class="gallery-modal-close-btn d-flex align-items-center justify-content-center" onclick="closeGalleryModal()" aria-label="Close">
            <i class="fas fa-times"></i>
        </button>

        <div class="gallery-modal-stage" id="galleryModalStage">
            <span id="modalCounter" class="gallery-modal-counter" style="display: none;">1 / 1</span>
            <button type="button" id="modalPrevBtn" class="gallery-modal-nav gallery-modal-prev" onclick="stepGalleryPhoto(-1)" aria-label="Previous photo" style="display: none;">
                <i class="fas fa-chevron-left"></i>
            </button>
            <img id="modalImg" src="" alt="Expanded View" class="gallery-modal-img" onclick="handleStageImageClick()" onerror="this.src='{{ asset('img/services/direct_system_on_struture.jpg') }}'">
            <button type="button" id="modalNextBtn" class="gallery-modal-nav gallery-modal-next" onclick="stepGalleryPhoto(1)" aria-label="Next photo" style="display: none;">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <div id="modalThumbsWrap" class="gallery-modal-thumbs" style="display: none;"></div>

        <div class="gallery-modal-footer bg-white border-top p-3 d-flex align-items-center justify-content-between flex-wrap" style="gap: 16px;">
            <div>
                <h4 id="modalTitle" class="font-weight-bold mb-1" style="font-size: 19px; color: var(--text-heading);"></h4>
                <p id="modalDesc" class="text-muted mb-0 small">B. R. Equipments Pvt Ltd • Gen-X Industrial Hydraulic Goods Lift</p>
            </div>
            <a href="{{ route('contact_us') }}" class="btn btn-sm btn-danger px-3 py-2 font-weight-bold rounded" style="background: #c81912;">
                <i class="fas fa-calculator mr-1"></i> Inquire About This Lift
            </a>
        </div>
    </div>
</div>

<script>
    var galleryAlbumsData = @json($albumsPayload);
    var activeAlbumPhotos = [];
    var activeAlbumTitle = '';
    var activePhotoIndex = 0;
    var galleryAutoScrollTimer = null;

    function stopGalleryAutoScroll() {
        if (galleryAutoScrollTimer) {
            clearInterval(galleryAutoScrollTimer);
            galleryAutoScrollTimer = null;
        }
    }

    function startGalleryAutoScroll() {
        stopGalleryAutoScroll();
        if (activeAlbumPhotos.length <= 1) return;

        galleryAutoScrollTimer = setInterval(function () {
            var modal = document.getElementById('galleryModal');
            if (!modal || !modal.classList.contains('active')) {
                stopGalleryAutoScroll();
                return;
            }
            showModalPhoto(activePhotoIndex + 1);
        }, 2500);
    }

    function openGalleryModal(albumIdx) {
        var album = galleryAlbumsData[albumIdx];
        if (!album || !album.photos || !album.photos.length) return;

        activeAlbumTitle = album.title || 'Project Photo';
        activeAlbumPhotos = album.photos;
        activePhotoIndex = 0;

        renderModalThumbs();
        showModalPhoto(0);

        var modal = document.getElementById('galleryModal');
        if (modal) {
            modal.classList.add('active');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        startGalleryAutoScroll();
    }

    function renderModalThumbs() {
        var thumbsWrap = document.getElementById('modalThumbsWrap');
        if (!thumbsWrap) return;

        thumbsWrap.innerHTML = '';
        if (activeAlbumPhotos.length <= 1) {
            thumbsWrap.style.display = 'none';
            return;
        }

        thumbsWrap.style.display = 'flex';
        activeAlbumPhotos.forEach(function (photo, idx) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'gallery-modal-thumb-btn' + (idx === 0 ? ' active' : '');
            btn.setAttribute('aria-label', 'View photo ' + (idx + 1));
            btn.onclick = function () {
                stopGalleryAutoScroll();
                showModalPhoto(idx);
            };

            var img = document.createElement('img');
            img.src = photo.url;
            img.alt = (activeAlbumTitle || 'Photo') + ' ' + (idx + 1);
            img.onerror = function () {
                this.src = '{{ asset('img/services/direct_system_on_struture.jpg') }}';
            };

            btn.appendChild(img);
            thumbsWrap.appendChild(btn);
        });
    }

    function showModalPhoto(idx) {
        if (!activeAlbumPhotos.length) return;
        var total = activeAlbumPhotos.length;
        activePhotoIndex = ((idx % total) + total) % total;

        var modalImg = document.getElementById('modalImg');
        var modalTitle = document.getElementById('modalTitle');
        var modalDesc = document.getElementById('modalDesc');
        var modalCounter = document.getElementById('modalCounter');
        var prevBtn = document.getElementById('modalPrevBtn');
        var nextBtn = document.getElementById('modalNextBtn');
        var thumbsWrap = document.getElementById('modalThumbsWrap');

        var current = activeAlbumPhotos[activePhotoIndex];
        if (modalImg && current) {
            modalImg.src = current.url;
            modalImg.style.cursor = total > 1 ? 'pointer' : 'default';
        }
        if (modalTitle) {
            modalTitle.textContent = activeAlbumTitle;
        }
        if (modalDesc) {
            modalDesc.textContent = total > 1
                ? ('Photo ' + (activePhotoIndex + 1) + ' of ' + total + ' • B. R. Equipments Pvt Ltd')
                : 'B. R. Equipments Pvt Ltd • Gen-X Industrial Hydraulic Goods Lift';
        }

        if (modalCounter) {
            if (total > 1) {
                modalCounter.textContent = (activePhotoIndex + 1) + ' / ' + total;
                modalCounter.style.display = 'inline-block';
            } else {
                modalCounter.style.display = 'none';
            }
        }

        if (prevBtn && nextBtn) {
            var navDisplay = total > 1 ? 'flex' : 'none';
            prevBtn.style.display = navDisplay;
            nextBtn.style.display = navDisplay;
        }

        if (thumbsWrap && total > 1) {
            var btns = thumbsWrap.querySelectorAll('.gallery-modal-thumb-btn');
            btns.forEach(function (btn, i) {
                btn.classList.toggle('active', i === activePhotoIndex);
            });
            if (btns[activePhotoIndex]) {
                btns[activePhotoIndex].scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
        }
    }

    function stepGalleryPhoto(delta) {
        stopGalleryAutoScroll();
        if (activeAlbumPhotos.length <= 1) return;
        showModalPhoto(activePhotoIndex + delta);
    }

    function handleStageImageClick() {
        stopGalleryAutoScroll();
        if (activeAlbumPhotos.length > 1) {
            showModalPhoto(activePhotoIndex + 1);
        }
    }

    function closeGalleryModal(event) {
        stopGalleryAutoScroll();
        var modal = document.getElementById('galleryModal');
        if (modal) {
            modal.classList.remove('active');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }

    document.addEventListener('keydown', function (e) {
        var modal = document.getElementById('galleryModal');
        if (!modal || !modal.classList.contains('active')) return;

        if (e.key === 'Escape') {
            closeGalleryModal();
        } else if (e.key === 'ArrowRight') {
            stepGalleryPhoto(1);
        } else if (e.key === 'ArrowLeft') {
            stepGalleryPhoto(-1);
        }
    });

    (function () {
        var stage = document.getElementById('galleryModalStage');
        if (!stage) return;
        var touchStartX = null;
        stage.addEventListener('touchstart', function (e) {
            if (e.touches && e.touches.length === 1) {
                touchStartX = e.touches[0].clientX;
            }
        }, { passive: true });
        stage.addEventListener('touchend', function (e) {
            if (touchStartX === null || !e.changedTouches || !e.changedTouches.length) return;
            var diffX = e.changedTouches[0].clientX - touchStartX;
            touchStartX = null;
            if (Math.abs(diffX) > 40) {
                stepGalleryPhoto(diffX < 0 ? 1 : -1);
            }
        }, { passive: true });
    })();
</script>

@endsection
