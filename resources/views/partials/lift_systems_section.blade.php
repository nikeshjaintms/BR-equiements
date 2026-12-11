@php
    $frontendGalleryData = (!isset($systemCovers) || !isset($processGalleries))
        ? \App\Models\SectionGallery::getFrontendData()
        : null;
    $resolvedSystemCovers = $systemCovers ?? $frontendGalleryData['systemCovers'];
    $resolvedGalleries = $processGalleries ?? $frontendGalleryData['processGalleries'];

    $liftSystems = [
        [
            'key' => 'direct_system',
            'cover' => $resolvedSystemCovers['direct_system'] ?? asset('img/services/direct_system_installed_outside_building.jpg'),
            'title_attr' => 'Click to View Direct System Photos',
            'alt' => 'Direct System – With Bore-Well',
            'badge' => 'Outside Building',
            'heading' => 'Direct System – With Bore-Well',
            'bullets' => [
                'Cylinder in a bore-well, directly under the platform.',
                'Best for Heavy Load and High Travel Frequency.',
                'Fits in existing shaft or steel structure.',
                'Easily designed for inside or outside the building.',
            ],
        ],
        [
            'key' => 'indirect_system',
            'cover' => $resolvedSystemCovers['indirect_system'] ?? \App\Models\SectionGallery::imageUrl('img/Indirect/WhatsApp Image 2026-12-04 at 3.10.16 PM.jpeg'),
            'title_attr' => 'Click to View Indirect System Photos',
            'alt' => 'Indirect System – Bore-Less',
            'badge' => 'Bore-Less Mast',
            'heading' => 'Indirect System – Bore-Less',
            'bullets' => [
                'No borewell, no digging required.',
                'Self-supporting steel structure, no civil shaft needed.',
                'Inside or outside the building.',
                'Single mast for tight spaces, dual mast for heavier loads.',
            ],
        ],
        [
            'key' => 'flameproof_system',
            'cover' => $resolvedSystemCovers['flameproof_system'] ?? \App\Models\SectionGallery::imageUrl('img/Flame proff/WhatsApp Image 2026-12-04 at 3.00.24 PM.jpeg'),
            'title_attr' => 'Click to View Flameproof System Photos',
            'alt' => 'Flameproof Hydraulic Goods Lift System',
            'badge' => 'Zone 1 & 2 Safe',
            'heading' => 'Flameproof System',
            'bullets' => [
                'Flameproof motor, panel and field wiring.',
                'Suitable for gas groups IIA, IIB and IIC',
                'For API, chemical, solvent and pharma areas',
                'Available in both direct or indirect systems.',
            ],
        ],
    ];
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
            @foreach ($liftSystems as $system)
                @php
                    $photoCount = count($resolvedGalleries[$system['key']] ?? []);
                @endphp
                <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-4">
                    <div class="lift-product-card rounded overflow-hidden h-100 d-flex flex-column"
                        style="cursor: pointer;" onclick="openProcessGallery('{{ $system['key'] }}')"
                        title="{{ $system['title_attr'] }}">
                        <a href="{{ $system['cover'] }}"
                            class="lift-card-img-wrap d-flex align-items-center justify-content-center position-relative"
                            onclick="event.preventDefault(); event.stopPropagation(); openProcessGallery('{{ $system['key'] }}');"
                            title="{{ $system['title_attr'] }}">
                            <img src="{{ $system['cover'] }}" alt="{{ $system['alt'] }}">
                            <span class="lift-card-badge">{{ $system['badge'] }}</span>
                            <span class="lift-more-photos-tag">
                                <i class="fas fa-images mr-1"></i>
                                {{ $photoCount > 1 ? "More Photos ({$photoCount})" : 'View Photo' }}
                            </span>
                        </a>
                        <div class="lift-card-body p-4 d-flex flex-column flex-grow-1 text-center">
                            <h4 class="lift-card-title font-weight-bold mb-3">
                                {{ $system['heading'] }}
                            </h4>

                            <ul class="list-unstyled text-left mb-0">
                                @foreach ($system['bullets'] as $bullet)
                                    <li class="{{ $loop->last ? '' : 'mb-2' }}">
                                        <i class="fas fa-check-circle text-success mr-2"></i>
                                        {{ $bullet }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @include('partials.mobile_scroll_controls')
        </div>
    </div>
</section>
