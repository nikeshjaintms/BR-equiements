@php
    $resolvedSystemCovers = $systemCovers ?? \App\Models\SectionGallery::getFrontendData()['systemCovers'];
    $directCover = $resolvedSystemCovers['direct_system'] ?? asset('img/services/direct_system_installed_outside_building.jpg');
    $indirectCover = $resolvedSystemCovers['indirect_system'] ?? \App\Models\SectionGallery::imageUrl('img/Indirect/WhatsApp Image 2026-12-04 at 3.10.16 PM.jpeg');
    $flameproofCover = $resolvedSystemCovers['flameproof_system'] ?? \App\Models\SectionGallery::imageUrl('img/Flame proff/WhatsApp Image 2026-12-04 at 3.00.24 PM.jpeg');
@endphp
<section id="lift-systems" class="lift-systems-section py-5">
    <div class="container-fluid px-xl-5 px-lg-4 px-3" style="max-width: 1720px;">
        <div class="section-header text-center mx-auto mb-5" style="max-width: 760px;">
            <span class="section-subtitle-tag">ENGINEERED FOR INDUSTRY</span>
            <h3 class="section-main-title font-weight-bold mb-2">
                Choose Right System for Your Site
            </h3>
            <p class="section-subtext text-muted mx-auto" style="max-width: 820px;">
                Every site is different. See how each hydraulic goods lift system works and where it fits best:
            </p>
        </div>

        <div class="mobile-scroll-wrap">
        <div class="row lift-systems-row auto-scroll-row justify-content-center" data-manual-scroll="true">
            <!-- 1. Direct System – With Bore-Well -->
            <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-4">
                <div class="lift-product-card rounded overflow-hidden h-100 d-flex flex-column"
                    style="cursor: pointer;" onclick="openProcessGallery('direct_system')"
                    title="Click to View Direct System Photos">
                    <a href="{{ $directCover }}"
                        class="lift-card-img-wrap d-block position-relative"
                        onclick="event.preventDefault(); event.stopPropagation(); openProcessGallery('direct_system');"
                        title="Click to View Direct System Photos">
                        <img src="{{ $directCover }}" alt="Direct System – With Bore-Well">
                        <span class="lift-card-badge">Outside Building</span>
                        <div class="lift-card-hover-overlay">
                            <span class="lift-zoom-text"><i class="fas fa-images mr-1"></i> View Photos</span>
                        </div>
                    </a>
                    <div class="lift-card-body p-4 d-flex flex-column flex-grow-1 text-center">
                        <h4 class="lift-card-title font-weight-bold mb-3">
                            Direct System – With Bore-Well
                        </h4>

                        <ul class="list-unstyled text-left mb-0">
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                Cylinder in a bore-well, directly under the platform.
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                Best for Heavy Load and High Travel Frequency.
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                Fits in existing shaft or steel structure.
                            </li>
                            <li>
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                Easily designed for inside or outside the building.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- 2. Indirect System – Bore-Less -->
            <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-4">
                <div class="lift-product-card rounded overflow-hidden h-100 d-flex flex-column"
                    style="cursor: pointer;" onclick="openProcessGallery('indirect_system')"
                    title="Click to View Indirect System Photos">
                    <a href="{{ $indirectCover }}"
                        class="lift-card-img-wrap d-block position-relative"
                        onclick="event.preventDefault(); event.stopPropagation(); openProcessGallery('indirect_system');"
                        title="Click to View Indirect System Photos">
                        <img src="{{ $indirectCover }}" alt="Indirect System – Bore-Less">
                        <span class="lift-card-badge">Bore-Less Mast</span>
                        <div class="lift-card-hover-overlay">
                            <span class="lift-zoom-text"><i class="fas fa-images mr-1"></i> View Photos</span>
                        </div>
                    </a>

                    <div class="lift-card-body p-4 d-flex flex-column flex-grow-1 text-center">
                        <h4 class="lift-card-title font-weight-bold mb-3">
                            Indirect System – Bore-Less
                        </h4>

                        <ul class="list-unstyled text-left mb-0">
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                No borewell, no digging required.
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                Self-supporting steel structure, no civil shaft needed.
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                Inside or outside the building.
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                Single mast for tight spaces, dual mast for heavier loads.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- 3. Flameproof System -->
            <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-4">
                <div class="lift-product-card rounded overflow-hidden h-100 d-flex flex-column"
                    style="cursor: pointer;" onclick="openProcessGallery('flameproof_system')"
                    title="Click to View Flameproof System Photos">
                    <a href="{{ $flameproofCover }}"
                        class="lift-card-img-wrap d-block position-relative"
                        onclick="event.preventDefault(); event.stopPropagation(); openProcessGallery('flameproof_system');"
                        title="Click to View Flameproof System Photos">
                        <img src="{{ $flameproofCover }}" alt="Flameproof Hydraulic Goods Lift System">
                        <span class="lift-card-badge">Zone 1 &amp; 2 Safe</span>
                        <div class="lift-card-hover-overlay">
                            <span class="lift-zoom-text"><i class="fas fa-images mr-1"></i> View Photos</span>
                        </div>
                    </a>
                    <div class="lift-card-body p-4 d-flex flex-column flex-grow-1 text-center">
                        <h4 class="lift-card-title font-weight-bold mb-2">Flameproof System</h4>
                        <ul class="list-unstyled text-left mb-0">
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                Flameproof motor, panel and field wiring.
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                Suitable for gas groups IIA, IIB and IIC
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                For API, chemical, solvent and pharma areas
                            </li>
                            <li>
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                Available in both direct or indirect systems.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @include('partials.mobile_scroll_controls')
        </div>
    </div>
</section>
