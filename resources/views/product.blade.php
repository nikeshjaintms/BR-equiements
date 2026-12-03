@extends('layouts.layout')

@section('meta_title', isset($seo) && !empty($seo->meta_title) ? $seo->meta_title : 'Industrial Hydraulic Goods Lift
    Manufacturer | B.R. Equipments')
@section('meta_description', isset($seo) && !empty($seo->meta_description) ? $seo->meta_description : 'Custom Hydraulic
    Goods Lifts built for heavy industrial loads (500 kg to 25 Tons). Low maintenance, power-efficient, & flameproof
    options. Request a quote today!')

@section('content')

    <!-- =========================================================
         1. HERO PAGE BANNER (H1)
         ========================================================= -->
    <section class="product-hero-banner position-relative py-5 overflow-hidden">
        <div class="product-gear-watermark"></div>
        <div class="container-fluid px-xl-5 px-lg-4 px-3">
            <div class="row align-items-center">
                <div class="col-lg-9">
                    <span
                        class="product-hero-badge d-inline-flex align-items-center py-1 px-3 rounded text-uppercase font-weight-bold small mb-3">
                        <i class="fas fa-industry mr-2"></i> MADE 100% IN-HOUSE • 500 KG TO 25 TONS
                    </span>
                    <h1 class="product-hero-title font-weight-bold text-white mb-2">
                        {{ $product->product_name ?? 'Hydraulic Goods Lift' }}
                    </h1>
                    <div class="product-breadcrumb-nav d-flex align-items-center small">
                        <a href="{{ route('home') }}"><i class="fas fa-home mr-1"></i> Home</a>
                        <span class="mx-2 text-white-50">/</span>
                        <a href="{{ route('home') }}">Products</a>
                        <span class="mx-2 text-white-50">/</span>
                        <span
                            class="text-white font-weight-bold">{{ $product->product_name ?? 'Hydraulic Goods Lift' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         2. PRODUCT OVERVIEW & AUTHENTIC IMAGE SHOWCASE
         ========================================================= -->
    <section class="product-overview-section py-5 bg-white">
        <div class="container-fluid px-xl-5 px-lg-4 px-3">
            <div class="row align-items-center">

                <!-- Left Narrative -->
                <div class="col-12 col-lg-6 mb-4 mb-lg-0 pr-lg-4">
                    <span
                        class="section-tag-red d-inline-flex align-items-center font-weight-bold text-uppercase small mb-2">
                        <i class="fas fa-award mr-2"></i> PRECISION ENGINEERING
                    </span>
                    <h2 class="section-heading-h2 font-weight-bold mb-3">
                        {{-- {{ $product->product_name ?? 'Hydraulic Goods Lift' }}: Heavy-Duty Solutions --}}
                        Industrial Goods Lifts: Built Around Your Site
                    </h2>

                    @if (isset($product) && !empty($product->description))
                        <div class="body-lead-text mb-3">
                            {!! nl2br(e($product->description)) !!}
                        </div>
                    @elseif(isset($productDetail) && !empty($productDetail->description))
                        <div class="body-lead-text mb-3">
                            {!! nl2br(e($productDetail->description)) !!}
                        </div>
                    @else
                        <p class="body-lead-text mb-3">
                            At <a href="https://www.brequipments.com/" target="_blank">B. R. Equipments Pvt. Ltd.</a>, we
                            design and manufacture high-performance Hydraulic Goods Lifts engineered for seamless,
                            heavy-duty vertical material handling across multiple facility levels. Designed for industrial
                            durability, maximum energy efficiency, and minimal maintenance, our custom material hoists are
                            the ideal lifting solution for factories, manufacturing plants, warehouses, and industrial
                            storage facilities across India.
                        </p>
                    @endif

                    <div class="product-signature-box rounded p-3 p-md-4 mt-4 bg-light border">
                        <div class="product-signature-quote font-weight-bold font-italic text-danger">"Saves The Maximum
                            Operating Cost & Cuts Power by 50%"</div>
                        <div class="product-signature-sub text-muted font-weight-bold text-uppercase mt-1 small">Core Design
                            Philosophy & Energy Efficiency</div>
                    </div>
                </div>

                <!-- Right: Authentic Manufacturing Image Showcase Card -->
                <div class="col-12 col-lg-6">
                    <div class="product-display-container p-3">
                        <div class="product-main-img-box position-relative overflow-hidden mb-3">
                            <img id="mainProductPhoto" src="{{ asset('img/services/direct_system_on_struture.jpg') }}"
                                alt="VERTIS Industrial Hydraulic Goods Lift" class="img-fluid">
                        </div>

                        <!-- 4 Switchable Thumbnails -->
                        <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                            <img src="{{ asset('img/services/direct_system_on_struture.jpg') }}" alt="On Structure"
                                class="product-thumb-item active"
                                onclick="switchMainImage('{{ asset('img/services/direct_system_on_struture.jpg') }}', this)">
                            <img src="{{ asset('img/services/direct_system_installed_outside_building.jpg') }}"
                                alt="Outside Building" class="product-thumb-item"
                                onclick="switchMainImage('{{ asset('img/services/direct_system_installed_outside_building.jpg') }}', this)">
                            <img src="{{ asset('img/services/flame_proof.jpg') }}" alt="Flame Proof"
                                class="product-thumb-item"
                                onclick="switchMainImage('{{ asset('img/services/flame_proof.jpg') }}', this)">
                            <img src="{{ asset('img/services/indirect_single_mast.jpg') }}" alt="Indirect Mast"
                                class="product-thumb-item"
                                onclick="switchMainImage('{{ asset('img/services/indirect_single_mast.jpg') }}', this)">
                        </div>
                    </div>
                </div>

            </div>

            <!-- 4 Key Value Metric Cards Row -->
            <div class="row metric-cards-row auto-scroll-row mt-4 mt-md-5 pt-2 pt-md-3">
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-6 mb-3 mb-md-4">
                    <div class="metric-card-item d-flex flex-column h-100 rounded p-3 p-md-4">
                        <div class="metric-icon text-danger mb-2" style="font-size: 24px;"><i
                                class="fas fa-weight-hanging"></i></div>
                        <div class="metric-val font-weight-bold mb-1">500 kg to 25 Ton</div>
                        <p class="metric-lbl m-0">Custom engineered payload capacity to suit any industrial requirement.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-6 mb-3 mb-md-4">
                    <div class="metric-card-item d-flex flex-column h-100 rounded p-3 p-md-4">
                        <div class="metric-icon text-danger mb-2" style="font-size: 24px;"><i class="fas fa-building"></i>
                        </div>
                        <div class="metric-val font-weight-bold mb-1">Zero Machine Room</div>
                        <p class="metric-lbl m-0">No overhead RCC room needed, cutting infrastructure costs.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-6 mb-3 mb-md-4">
                    <div class="metric-card-item d-flex flex-column h-100 rounded p-3 p-md-4">
                        <div class="metric-icon text-danger mb-2" style="font-size: 24px;"><i class="fas fa-bolt"></i></div>
                        <div class="metric-val font-weight-bold mb-1">50% Less Power</div>
                        <p class="metric-lbl m-0">Consumes less than half the electricity of wire-rope lift systems.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-6 mb-3 mb-md-4">
                    <div class="metric-card-item d-flex flex-column h-100 rounded p-3 p-md-4">
                        <div class="metric-icon text-danger mb-2" style="font-size: 24px;"><i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="metric-val font-weight-bold mb-1">Breakdown-Free</div>
                        <p class="metric-lbl m-0">Robust hydraulic circuits designed for continuous 24/7 operations.</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- =========================================================
         3. KEY DETAILS OF OUR PRODUCT (Dynamic from Backend)
         ========================================================= -->
    @php
        $keyDetails = [];
        if (isset($productDetail) && method_exists($productDetail, 'getKeyDetailsArray')) {
            $keyDetails = $productDetail->getKeyDetailsArray();
        }

        // Default fallback points matching standard OEM engineering specifications
        if (empty($keyDetails)) {
            $keyDetails = [
                'Hydraulic Goods lift is most safe, secure and power vertical transportation system.',
                'System can be designed to carry 500 kgs to 25 tons for any desired travel height.',
                'Our Hydraulic systems are almost breakdown-free &amp; maintenance free systems and can work nonstop.',
                'No lift shaft, over head machine room and RCC wall required.',
                'The power consumption is less than half when compared to wire rope systems.',
                'System can easily be customized to any type of needs you want (designed for 1 side, 2 side, 3 side or all 4 side entry / exit of material).',
                'System can be designed for Flameproof areas which require gas group IIA, gas group IIB, Gas group IIC type of installation areas.',
            ];
        }
    @endphp

    <section class="product-key-details-section py-5 bg-light border-top border-bottom">
        <div class="container-fluid px-xl-5 px-lg-4 px-3">
            <div class="row justify-content-center text-center">
                <div class="col-xl-9 col-lg-10">
                    <h2 class="key-details-heading font-weight-bold mb-2">
                        Key Details of Our Product
                    </h2>
                    <p class="text-muted small mx-auto mb-4" style="max-width: 780px; line-height: 1.6;">
                        Engineered for maximum safety, operational longevity, and turnkey factory integration.
                    </p>
                </div>
            </div>

            <div class="row">
                @foreach ($keyDetails as $index => $detail)
                    @php
                        $iconClass = App\Models\ProductDetails::getIconForText($detail, $index);
                    @endphp
                    <div class="col-xl-6 col-lg-6 col-md-12 mb-3">
                        <div class="key-detail-card bg-white rounded p-3 d-flex align-items-start h-100 border">
                            <div
                                class="key-detail-icon-badge d-flex align-items-center justify-content-center rounded flex-shrink-0 mr-3 mt-1">
                                <i class="{{ $iconClass }}"></i>
                            </div>
                            <div class="key-detail-text small font-weight-bold flex-grow-1" style="line-height: 1.6;">
                                {!! $detail !!}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- =========================================================
         4. KEY FEATURES & OPERATIONAL ADVANTAGES (H2)
         ========================================================= -->
    <section class="features-section py-5 bg-white">
        <div class="container-fluid px-xl-5 px-lg-4 px-3">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-xl-8 col-lg-9">
                    <span
                        class="section-tag-red d-inline-flex align-items-center justify-content-center font-weight-bold text-uppercase small mb-2">
                        <i class="fas fa-star mr-2"></i> CORE STRENGTHS
                    </span>
                    <h2 class="section-heading-h2 font-weight-bold mb-3">
                        Key Features & Operational Advantages
                    </h2>
                    <p class="body-lead-text mb-0">
                        Discover why leading industrial companies choose VERTIS™ Hydraulic Goods Lifts for their vertical
                        logistical workflow.
                    </p>
                </div>
            </div>

            <div class="row features-cards-row auto-scroll-row">
                <!-- 1. High Energy Efficiency -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-numbered-card d-flex flex-column h-100 rounded p-4 border">
                        <div
                            class="feature-number-badge d-inline-flex align-items-center justify-content-center rounded text-white font-weight-bold mb-3">
                            01</div>
                        <h3 class="h5 font-weight-bold text-dark mb-2">High Energy Efficiency & Low Operating Costs</h3>
                        <p class="small text-muted m-0" style="line-height: 1.65;">
                            Unlike traditional wire rope elevators that continuously draw power during descent, our
                            hydraulic lifts utilize gravity for downward travel, cutting electricity by 50%.
                        </p>
                    </div>
                </div>

                <!-- 2. Flexible Architectural Installation -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-numbered-card d-flex flex-column h-100 rounded p-4 border">
                        <div
                            class="feature-number-badge d-inline-flex align-items-center justify-content-center rounded text-white font-weight-bold mb-3">
                            02</div>
                        <h3 class="h5 font-weight-bold text-dark mb-2">Flexible Architectural Installation</h3>
                        <p class="small text-muted m-0" style="line-height: 1.65;">
                            Loads transfer directly to the floor foundation, eliminating expensive civil construction,
                            dedicated lift shafts, or overhead machine rooms.
                        </p>
                    </div>
                </div>

                <!-- 3. Flameproof & Explosion-Proof Options -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-numbered-card d-flex flex-column h-100 rounded p-4 border">
                        <div
                            class="feature-number-badge d-inline-flex align-items-center justify-content-center rounded text-white font-weight-bold mb-3">
                            03</div>
                        <h3 class="h5 font-weight-bold text-dark mb-2">Flameproof & Explosion-Proof Options</h3>
                        <p class="small text-muted m-0" style="line-height: 1.65;">
                            For chemical plants and hazardous sites, we build specialized flameproof hydraulic lifts
                            certified for Gas Group IIA, IIB, and IIC environments.
                        </p>
                    </div>
                </div>

                <!-- 4. Customizable Entry & Exit Layouts -->
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="feature-numbered-card d-flex flex-column h-100 rounded p-4 border">
                        <div
                            class="feature-number-badge d-inline-flex align-items-center justify-content-center rounded text-white font-weight-bold mb-3">
                            04</div>
                        <h3 class="h5 font-weight-bold text-dark mb-2">Customizable Entry & Exit Layouts</h3>
                        <p class="small text-muted m-0" style="line-height: 1.65;">
                            Custom-engineered loading access including front-only, opposite-side, adjacent-side, or 4-side
                            material loading access to match your facility workflow.
                        </p>
                    </div>
                </div>

                <!-- 5. High Reliability with Low Maintenance -->
                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="feature-numbered-card d-flex flex-column h-100 rounded p-4 border">
                        <div
                            class="feature-number-badge d-inline-flex align-items-center justify-content-center rounded text-white font-weight-bold mb-3">
                            05</div>
                        <h3 class="h5 font-weight-bold text-dark mb-2">High Reliability with Low Maintenance</h3>
                        <p class="small text-muted m-0" style="line-height: 1.65;">
                            Built with fewer moving parts than traction elevators, our hydraulic drive systems are virtually
                            breakdown-free for continuous round-the-clock factory duty.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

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

            <div class="row lift-systems-row auto-scroll-row justify-content-center">
                <!-- 1. Direct System — Outside Building -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-4">
                    <div class="lift-product-card rounded overflow-hidden h-100 d-flex flex-column"
                        style="cursor: pointer;" onclick="openProcessGallery('direct_system')"
                        title="Click to View Direct System Photos">
                        <a href="{{ asset('img/services/direct_system_installed_outside_building.jpg') }}"
                            class="lift-card-img-wrap d-block position-relative"
                            onclick="event.preventDefault(); event.stopPropagation(); openProcessGallery('direct_system');"
                            title="Click to View Direct System Photos">
                            <img src="{{ asset('img/services/direct_system_installed_outside_building.jpg') }}"
                                alt="Direct System Installed Outside Building">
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
                        <a href="{{ asset('img/services/flame_proof.jpg') }}"
                            class="lift-card-img-wrap d-block position-relative"
                            onclick="event.preventDefault(); event.stopPropagation(); openProcessGallery('indirect_system');"
                            title="Click to View Indirect System Photos">
                            <img src="{{ asset('img/services/flame_proof.jpg') }}"
                                alt="Flame-Proof Hydraulic Lift System">
                            <span class="lift-card-badge">Zone 1 & 2 Safe</span>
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

                <!-- 3. Heavy Load Hydraulic Lift -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-4">
                    <div class="lift-product-card rounded overflow-hidden h-100 d-flex flex-column"
                        style="cursor: pointer;" onclick="openProcessGallery('flameproof_system')"
                        title="Click to View Flameproof System Photos">
                        <a href="{{ asset('img/services/indirect_single_mast.jpg') }}"
                            class="lift-card-img-wrap d-block position-relative"
                            onclick="event.preventDefault(); event.stopPropagation(); openProcessGallery('flameproof_system');"
                            title="Click to View Flameproof System Photos">
                            <img src="{{ asset('img/services/indirect_single_mast.jpg') }}"
                                alt="Indirect Single Mast System">
                            <span class="lift-card-badge">Single Mast</span>
                            <div class="lift-card-hover-overlay">
                                <span class="lift-zoom-text"><i class="fas fa-images mr-1"></i> View Photos</span>
                            </div>
                        </a>
                        <div class="lift-card-body p-4 d-flex flex-column flex-grow-1 text-center">
                            <h4 class="lift-card-title font-weight-bold mb-2">Flameproof System </h4>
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

        </div>
    </section>


    <script>
        function switchMainImage(imgSrc, btnElement) {
            var mainPhoto = document.getElementById('mainProductPhoto');
            mainPhoto.style.opacity = '0.4';
            setTimeout(function() {
                mainPhoto.src = imgSrc;
                mainPhoto.style.opacity = '1';
            }, 120);

            var thumbBtns = document.querySelectorAll('.product-thumb-item');
            thumbBtns.forEach(function(btn) {
                btn.classList.remove('active');
            });
            btnElement.classList.add('active');
        }
    </script>

    @include('partials.process_gallery_script')

@endsection
