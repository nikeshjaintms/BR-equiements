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
                    Project & Installation Gallery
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

<!-- 2. GALLERY SHOWCASE GRID (UNIFIED FULL GRID - ZERO CATEGORY TABS) -->
<section class="gallery-main-section bg-white py-5">
    <div class="container-fluid px-xl-5 px-lg-4 px-3">
        
        <div class="gallery-grid-header text-center mx-auto mb-5" style="max-width: 760px;">
            <span class="section-tag-red d-inline-block font-weight-bold text-uppercase small mb-2">COMMISSIONED PROJECT SHOWCASE</span>
            <h2 class="gallery-grid-title mb-3">
                Real Installations & Hydraulic Lift Deployments
            </h2>
            <p class="text-muted mb-0" style="font-size: 15.5px;">
                Browse our real-world manufacturing and installation photographs of industrial hydraulic lifts across India. Click any image to enlarge.
            </p>
        </div>

        <div class="row" id="galleryContainer">
            @forelse($galleries as $gallery)
                <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-4">
                    <div class="gallery-card rounded overflow-hidden h-100" 
                         style="cursor: pointer;" 
                         onclick="openGalleryModal('{{ asset('gallery/' . $gallery->image) }}', '{{ addslashes($gallery->image_name) }}')">
                        <div class="gallery-media-wrap">
                            <img src="{{ asset('gallery/' . $gallery->image) }}" alt="{{ $gallery->image_name }}" onerror="this.src='{{ asset('img/services/direct_system_on_struture.jpg') }}'">
                            <div class="gallery-hover-overlay d-flex flex-column align-items-center justify-content-center text-center">
                                <div class="btn-preview-zoom d-flex align-items-center justify-content-center mb-2"><i class="fas fa-search-plus"></i></div>
                                <span class="gallery-hover-text font-weight-bold text-uppercase">Click To Enlarge</span>
                            </div>
                        </div>
                        <div class="gallery-info-box p-3 d-flex align-items-center justify-content-between">
                            <h4 class="gallery-item-title mb-0">{{ $gallery->image_name }}</h4>
                            <span class="text-danger small font-weight-bold"><i class="fas fa-expand-alt mr-1"></i> View</span>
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

<!-- 3. FULLSCREEN LIGHTBOX MODAL -->
<div class="gallery-modal-overlay align-items-center justify-content-center" id="galleryModal" onclick="closeGalleryModal(event)">
    <div class="gallery-modal-content rounded overflow-hidden" onclick="event.stopPropagation()">
        <button type="button" class="gallery-modal-close-btn d-flex align-items-center justify-content-center" onclick="closeGalleryModal()" aria-label="Close">
            <i class="fas fa-times"></i>
        </button>
        <img id="modalImg" src="" alt="Expanded View" class="gallery-modal-img">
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
    function openGalleryModal(imgSrc, title) {
        var modal = document.getElementById('galleryModal');
        var modalImg = document.getElementById('modalImg');
        var modalTitle = document.getElementById('modalTitle');
        
        if (modal && modalImg) {
            modalImg.src = imgSrc;
            if (modalTitle) modalTitle.innerText = title || '';
            modal.classList.add('active');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }

    function closeGalleryModal(event) {
        var modal = document.getElementById('galleryModal');
        if (modal) {
            modal.classList.remove('active');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeGalleryModal();
        }
    });
</script>

@endsection
