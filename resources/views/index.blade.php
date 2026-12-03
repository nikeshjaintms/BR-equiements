@extends('layouts.layout')

@section('meta_title', isset($seo) && !empty($seo->meta_title) ? $seo->meta_title : 'Industrial Hydraulic Lifts
    Manufacturer | B. R. Equipments Pvt Ltd')
@section('meta_description', isset($seo) && !empty($seo->meta_description) ? $seo->meta_description : 'Pioneer
    manufacturer of custom industrial hydraulic goods lifts, flame-proof lifts, & material handling systems in India. Call
    98790 28266 for engineered solutions.')

@section('content')

    <!-- =========================================================
         1. HERO SECTION (INDUSTRIAL DUAL-THEME BANNER)
         ========================================================= -->
    <section id="home" class="hero-clean-section py-5">
        <div class="hero-gear-bg"></div>
        <div class="container-fluid px-xl-5 px-lg-4 px-3" style="max-width: 1720px;">
            <div class="row align-items-center">

                <!-- Hero Text Block (Rendered over Industrial Background Image) -->
                <div class="col-12 col-xl-8 col-lg-9">
                    <div class="hero-clean-left">


                        <h1 class="hero-clean-title mb-3">
                            Pioneer Hydraulic Goods Lift </br> Manufacturer In India, <span class="red-text">100% In-House
                                Since 1994</span>
                        </h1>

                        <p class="hero-clean-desc mb-4">
                            Welcome to B. R. Equipments Pvt Ltd, India’s trusted engineering leader in designing,
                            manufacturing, installing, and servicing heavy-duty <a
                                href="{{ route('product', 'hydraulic-goods-lift') }}" class="hero-inline-link">Industrial
                                Hydraulic Lifts</a>
                        </p>

                        <!-- Trust Stats Strip -->
                        <div class="hero-highlights-strip mb-4">
                            <div class="hero-hl-box">
                                <div class="hero-hl-icon">
                                    <i class="fas fa-history"></i>
                                </div>
                                <div class="hero-hl-info">
                                    <strong>30+ Years</strong>
                                    <span>Engineering Legacy</span>
                                </div>
                            </div>
                            <div class="hero-hl-box">
                                <div class="hero-hl-icon">
                                    <i class="fas fa-dolly-flatbed"></i>
                                </div>
                                <div class="hero-hl-info">
                                    <strong>3000+ Hydraulic <br />Goods Lifts Installed</strong>
                                    <span>Delivered Pan-India</span>
                                </div>
                            </div>
                            <div class="hero-hl-box">
                                <div class="hero-hl-icon">
                                    <i class="fas fa-cogs"></i>
                                </div>
                                <div class="hero-hl-info">
                                    <strong>100% In House Manufacturing</strong>
                                    <span>Built & Factory Tested</span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center flex-wrap" style="gap: 14px;">
                            <a href="#lift-systems" class="btn-hero-red">
                                EXPLORE LIFT SYSTEMS <i class="fas fa-arrow-up-right ml-1"
                                    style="transform: rotate(45deg); font-size: 16px;"></i>
                            </a>
                        </div>

                        <!-- Spec Badges Inline Chips -->
                        <div class="hero-spec-chips-mobile d-flex flex-wrap mt-4" style="gap: 12px;">
                            <span class="hero-spec-chip"><i class="fas fa-weight-hanging mr-1"></i> 500 KG–25 TON</span>
                            <span class="hero-spec-chip"><i class="fas fa-arrows-alt-v mr-1"></i> UP TO 100 FT</span>
                            <span class="hero-spec-chip"><i class="fas fa-industry mr-1"></i> 100% IN-HOUSE OEM</span>
                            <span class="hero-spec-chip"><i class="fas fa-shield-alt mr-1"></i> SAFETY INTERLOCKS</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- =========================================================
         2. HEAVY-DUTY ENGINEERING & MATERIAL HANDLING SOLUTIONS (H2)
         ========================================================= -->
    <section class="process-steps-section py-5">
        <div class="container-fluid px-xl-5 px-lg-4 px-3" style="max-width: 1720px;">

            <div class="text-center mb-5">

                <h2 class="font-weight-bold"
                    style="font-family: var(--font-heading); font-size: 34px; color: var(--text-heading); margin-top: 6px;">
                    Your Site. Your Load. Your Lift
                </h2>
                <p class="text-muted mx-auto" style="font-size: 16px; max-width: 820px; margin-top: 8px;">
                    We design every hydraulic goods lift around your site and load, then build it in our own factory for
                    safe, continuous operation.
                </p>
            </div>

            <div class="row process-steps-row auto-scroll-row">

                <!-- Step 01: In-House Design & Manufacturing -->
                <div class="col-xl-3 col-lg-6 col-md-6 mb-4 mb-xl-0">
                    <div class="process-step-card rounded p-4 h-100 d-flex flex-column"
                        onclick="openProcessGallery('manufacturing')" title="Click to View In-House Manufacturing Photos">
                        <div class="process-step-top d-flex align-items-center justify-content-between mb-3">
                            <span class="process-step-num">01</span>
                            <div class="process-step-icon">
                                <i class="fas fa-industry"></i>
                            </div>
                        </div>
                        <h3 class="process-step-title font-weight-bold mb-2">In-House Manufacturing</h3>
                        <p class="process-step-desc text-muted mb-0">From Cylinder-Piston Assembly to Cabin, Power Pack and
                            Control Panel, very main component is made in our Own Factory.</p>
                        <span class="process-card-action"><i class="fas fa-images mr-1"></i> VIEW MANUFACTURING PHOTOS <i
                                class="fas fa-arrow-right ml-1"></i></span>
                    </div>
                </div>

                <!-- Step 02: Working Project Installations -->
                <div class="col-xl-3 col-lg-6 col-md-6 mb-4 mb-xl-0">
                    <div class="process-step-card rounded p-4 h-100 d-flex flex-column"
                        onclick="openProcessGallery('projects')" title="Click to View Real Working Project Photos">
                        <div class="process-step-top d-flex align-items-center justify-content-between mb-3">
                            <span class="process-step-num">02</span>
                            <div class="process-step-icon">
                                <i class="fas fa-hard-hat"></i>
                            </div>
                        </div>
                        <h3 class="process-step-title font-weight-bold mb-2">Installed Across India</h3>
                        <p class="process-step-desc text-muted mb-0">Running daily at Pharma, Chemical, Textile, Ceramic,
                            Plastic and Engineering plants, and In-warehouses Nationwide.</p>
                        <span class="process-card-action"><i class="fas fa-images mr-1"></i> VIEW INSTALLATION PHOTOS <i
                                class="fas fa-arrow-right ml-1"></i></span>
                    </div>
                </div>

                <!-- Step 03: Capacity Factor -->
                <div class="col-xl-3 col-lg-6 col-md-6 mb-4 mb-xl-0">
                    <div class="process-step-card rounded p-4 h-100 d-flex flex-column"
                        onclick="openProcessGallery('capacity')" title="Click to View Heavy Payload Capacity Photos">
                        <div class="process-step-top d-flex align-items-center justify-content-between mb-3">
                            <span class="process-step-num">03</span>
                            <div class="process-step-icon">
                                <i class="fas fa-weight-hanging"></i>
                            </div>
                        </div>
                        <h3 class="process-step-title font-weight-bold mb-2">500 kgs to 25 Ton</h3>
                        <p class="process-step-desc text-muted mb-0">Heavy-duty cylinders and reinforced steel platform
                            sized to your load, from pallets to dies and moulds.</p>
                        <span class="process-card-action"><i class="fas fa-images mr-1"></i> VIEW CAPACITY PHOTOS <i
                                class="fas fa-arrow-right ml-1"></i></span>
                    </div>
                </div>

                <!-- Step 04: Height Factor -->
                <div class="col-xl-3 col-lg-6 col-md-6 mb-4 mb-xl-0">
                    <div class="process-step-card rounded p-4 h-100 d-flex flex-column"
                        onclick="openProcessGallery('height')" title="Click to View Multi-Floor Height Factor Photos">
                        <div class="process-step-top d-flex align-items-center justify-content-between mb-3">
                            <span class="process-step-num">04</span>
                            <div class="process-step-icon">
                                <i class="fas fa-arrows-alt-v"></i>
                            </div>
                        </div>
                        <h3 class="process-step-title font-weight-bold mb-2">Up to 100 ft Travel</h3>
                        <p class="process-step-desc text-muted mb-0">From a single mezzanine to multi-storey factory, with
                            loading from 1 to 4 sides entry</p>
                        <span class="process-card-action"><i class="fas fa-images mr-1"></i> VIEW HEIGHT PHOTOS <i
                                class="fas fa-arrow-right ml-1"></i></span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- =========================================================
         3. ABOUT B. R. EQUIPMENTS PVT LTD (H2)
         ========================================================= -->

    <section id="about" class="about-clean-section py-5">
        <div class="container-fluid px-xl-5 px-lg-4 px-3" style="max-width: 1720px;">
            <div class="row align-items-center">

                <div class="col-lg-6 col-md-12 mb-4 mb-lg-0 pr-xl-5">

                    <h2 class="about-clean-headline font-weight-bold mb-4">
                        Three Decades of Hydraulic Goods Lifts
                    </h2>

                    <p class="about-clean-text text-muted mb-4">
                        B. R. Equipments started in Ahmedabad in 1994 with one aim:
                        To Build Hydraulic Goods Lifts Entirely In-House.
                    </p>

                    <p class="font-weight-bold mb-3">
                        Today our range covers:
                    </p>

                    <ul class="list-unstyled mb-4">
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success mr-2"></i>
                            Direct with a bore-well, or bore-less Indirect System.
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success mr-2"></i>
                            Inside the floor area or outside the building.
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success mr-2"></i>
                            In an existing shaft, or on self-supporting steel structure.
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success mr-2"></i>
                            Standard area, or for flameproof areas.
                        </li>
                    </ul>

                    <div class="mt-4">
                        <a href="{{ route('about_us') }}" class="btn-industrial-primary">
                            <span>Read More About Us</span>
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>

                </div>

                <div class="col-lg-6 col-md-12 text-center">
                    <div class="about-clean-img-wrap">
                        <img src="{{ asset('img/hero-vertis-lift.jpg') }}"
                            alt="VERTIS Industrial Hydraulic Goods Lift Manufacturing Facility"
                            class="img-fluid rounded shadow">
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- =========================================================
         4. OUR CORE PRODUCTS & HYDRAULIC SYSTEMS (H3)
         ========================================================= -->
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


    <!-- =========================================================
         7. TRUSTED BY INDUSTRY LEADERS (CLIENT LOGOS)
         ========================================================= -->
    <section class="clients-strip-section py-5">
        <div class="container-fluid px-xl-5 px-lg-4 px-3" style="max-width: 1720px;">
            <div class="text-center mb-5">

                <h3 class="font-weight-bold text-uppercase mb-2"
                    style="font-family: var(--font-condensed); font-size: 34px; color: #182c5b; letter-spacing: 0.5px;">
                    Trusted by Industry Leaders
                </h3>
                <p class="text-muted mx-auto mb-0" style="font-size: 15.5px; max-width: 650px; line-height: 1.6;">
                    Many come back for their second, third and tenth lift.
                </p>
            </div>

            @php
                $featuredBrandLogos = [
                    '1.jpeg',
                    '2.jpg',
                    '3.png',
                    '4.jpeg',
                    '5.jpg',
                    '6.jpg',
                    '7.jpg',
                    '8.jpeg',
                    '9.jpeg',
                ];
                $firstClientSlug =
                    isset($clientCategories) && $clientCategories->isNotEmpty()
                        ? $clientCategories->first()->slug
                        : 'pharma-sector';
            @endphp

            <div class="brand-logos-grid">
                @foreach ($featuredBrandLogos as $logoFile)
                    <div class="brand-item-box rounded p-3 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('img/brand/' . $logoFile) }}" alt="Client Brand" class="img-fluid">
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('our_clients', ['slug' => $firstClientSlug]) }}" class="btn-industrial-primary">
                    <span>View All Clients</span> <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>


    <!-- =========================================================
         6. CONTACT US TODAY (H2 - CTA)
         ========================================================= -->
    <section class="how-we-work-section py-5">
        <div class="container-fluid px-xl-5 px-lg-4 px-3" style="max-width: 1720px;">
            <div class="row align-items-center">

                <div class="col-lg-6 col-md-12 mb-5 mb-lg-0 pr-xl-5">
                    <span class="work-tag">
                        <i class="fas fa-phone mr-1"></i> GET IN TOUCH
                    </span>
                    <h2 class="work-title font-weight-bold mb-3">
                        Tell Us About Your Site
                    </h2>
                    <p class="text-light mb-4" style="font-size: 16px; line-height: 1.65;">
                        Share your load capacity, travel height and brief details of the site requirement. Our engineers
                        will suggest the right system and send you a quote.
                    </p>

                    <div class="work-contacts-grid mb-4">
                        <!-- Phone -->
                        <div class="work-contact-card rounded p-3 d-flex align-items-center">
                            <div class="work-contact-icon mr-3">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="work-contact-main font-weight-bold d-flex flex-wrap align-items-center" style="gap: 6px;">
                                <a href="tel:+919879028266" class="text-reset text-decoration-none" draggable="false" style="user-select: text;">+91 98790 28266</a>
                                <span class="text-white-50">/</span>
                                <a href="tel:+919879928582" class="text-reset text-decoration-none" draggable="false" style="user-select: text;">+91 98799 28582</a>
                            </div>
                        </div>

                        <!-- Email -->
                        <a href="mailto:info@brequipments.com"
                            class="work-contact-card rounded p-3 d-flex align-items-center">
                            <div class="work-contact-icon mr-3">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>

                                <span class="work-contact-main font-weight-bold">info@brequipments.com</span>
                            </div>
                        </a>

                        <!-- Works Address -->
                        <a href="https://www.google.com/maps/place/B+R+Equipments+Pvt+Ltd/@22.9347479,72.5581399,21z/data=!4m12!1m5!3m4!2zMjLCsDU2JzA0LjYiTiA3MsKwMzMnMjkuNyJF!8m2!3d22.9346111!4d72.55825!3m5!1s0x395e8fa55de08599:0x8c574f6287b028eb!8m2!3d22.9347741!4d72.5581557!16s%2Fg%2F11c4868mg4"
                            target="_blank" rel="noopener noreferrer"
                            class="work-contact-card rounded p-3 d-flex align-items-center">
                            <div class="work-contact-icon mr-3">
                                <i class="fas fa-map-marked-alt"></i>
                            </div>
                            <div>

                                <span class="work-contact-main font-weight-bold"
                                    style="font-size: 14px; line-height: 1.4;">
                                    138 Devraj Industrial Park, Piplaj, Ahmedabad 382405</span>
                            </div>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('contact_us') }}" class="btn-industrial-primary">
                            <span>Send Direct Inquiry</span> <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Official QR Scan Hub -->
                <div class="col-lg-6 col-md-12 pl-xl-4">
                    <div class="social-qr-hub p-4 p-md-4">
                        <div class="text-center mb-4">
                            <span class="badge badge-danger text-uppercase px-3 py-1 mb-2 font-weight-bold"
                                style="letter-spacing: 1px; font-size: 11px;">
                                <i class="fas fa-qrcode mr-1"></i> Direct Social Scan
                            </span>
                            <h3 class="text-white font-weight-bold h4 mb-1">Scan & Connect With Us</h3>
                            <p class="text-white-50 small m-0">Scan with your smartphone camera for live installation
                                updates & videos</p>
                        </div>

                        <div class="row">
                            <!-- Instagram QR Tile -->
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <div
                                    class="social-qr-tile tile-insta h-100 d-flex flex-column justify-content-between text-center">
                                    <div>
                                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2"
                                            style="width: 44px; height: 44px; background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); color: #fff; font-size: 20px; box-shadow: 0 4px 15px rgba(225, 48, 108, 0.4);">
                                            <i class="fab fa-instagram"></i>
                                        </div>
                                        <h5 class="font-weight-bold text-white mb-0" style="font-size: 16px;">Instagram
                                        </h5>
                                        <span
                                            class="text-white-50 d-block small mb-2 font-weight-bold">@brequipmentspvtltd</span>
                                    </div>

                                    <div class="qr-code-frame my-3">
                                        <img src="{{ asset('img/qr-instagram.png') }}"
                                            alt="Instagram QR Code - B.R. Equipments" class="img-fluid w-100 rounded">
                                    </div>

                                    <div>
                                        <a href="https://www.instagram.com/brequipmentspvtltd/" target="_blank"
                                            rel="noopener noreferrer" class="btn-social-insta w-100">
                                            <i class="fab fa-instagram mr-1"></i> Visit Instagram
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Facebook QR Tile -->
                            <div class="col-sm-6">
                                <div
                                    class="social-qr-tile tile-fb h-100 d-flex flex-column justify-content-between text-center">
                                    <div>
                                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2"
                                            style="width: 44px; height: 44px; background: #1877f2; color: #fff; font-size: 20px; box-shadow: 0 4px 15px rgba(24, 119, 242, 0.4);">
                                            <i class="fab fa-facebook-f"></i>
                                        </div>
                                        <h5 class="font-weight-bold text-white mb-0" style="font-size: 16px;">Facebook
                                        </h5>
                                        <span class="text-white-50 d-block small mb-2 font-weight-bold">B R Equipments Pvt
                                            Ltd</span>
                                    </div>

                                    <div class="qr-code-frame my-3">
                                        <img src="{{ asset('img/qr-facebook.png') }}"
                                            alt="Facebook QR Code - B.R. Equipments" class="img-fluid w-100 rounded">
                                    </div>

                                    <div>
                                        <a href="https://www.facebook.com/people/B-R-Equipments-Pvt-Ltd/61579208000727/"
                                            target="_blank" rel="noopener noreferrer" class="btn-social-fb w-100">
                                            <i class="fab fa-facebook-f mr-1"></i> Visit Facebook
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- =========================================================
         MODAL FOR LIFT SYSTEM DETAILS
         ========================================================= -->
    <div class="modal fade" id="liftSystemModal" tabindex="-1" role="dialog" aria-labelledby="liftSystemModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content modal-system-content rounded overflow-hidden">
                <div class="modal-header modal-system-header">
                    <h5 class="modal-title font-weight-bold" id="modalSystemTitle">Lift System Details</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <img id="modalSystemImg" src="" alt="System Image"
                                class="img-fluid rounded shadow-sm"
                                style="max-height: 280px; width: 100%; object-fit: cover;">
                        </div>
                        <div class="col-md-6">
                            <h4 id="modalSystemSubTitle" class="modal-system-subtitle font-weight-bold"></h4>
                            <p id="modalSystemDesc" class="modal-system-desc text-muted mb-3" style="font-size: 14.5px;">
                            </p>

                            <div class="p-3 mb-3 modal-specs-box rounded">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="font-weight-bold modal-spec-label small">Standard Capacity:</span>
                                    <span id="modalSystemCapacity"
                                        class="modal-spec-capacity font-weight-bold small"></span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="font-weight-bold modal-spec-label small">Vertical Travel:</span>
                                    <span id="modalSystemStroke" class="modal-spec-stroke font-weight-bold small"></span>
                                </div>
                            </div>

                            <a href="{{ route('contact_us') }}" class="btn-industrial-primary w-100 text-center"
                                style="font-size: 16px;">
                                <span>Request Pricing / Proposal</span> <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showSystemModal(title, desc, capacity, stroke, imgSrc) {
            document.getElementById('modalSystemTitle').innerText = title;
            document.getElementById('modalSystemSubTitle').innerText = title;
            document.getElementById('modalSystemDesc').innerText = desc;
            document.getElementById('modalSystemCapacity').innerText = capacity;
            document.getElementById('modalSystemStroke').innerText = stroke;
            document.getElementById('modalSystemImg').src = imgSrc;

            if (window.jQuery) {
                $('#liftSystemModal').modal('show');
            }
        }
    </script>

    @include('partials.process_gallery_script')

    function openProcessGallery(topic) {
        if (!processGalleries[topic]) return;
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
                        return '<strong style="font-size:15px; color:#fff;">' + (item.data.title || '') + '</strong>';
                    }
                },
                mainClass: 'mfp-with-zoom mfp-img-mobile',
                closeOnContentClick: false,
                closeBtnInside: false
            });
        }
    }
</script>

@if(isset($popup) && $popup->image)
<style>
    #sitePopupModal {
        display: flex;
        position: fixed;
        inset: 0;
        z-index: 2147483647;
        background: rgba(0, 0, 0, 0.7);
        align-items: center;
        justify-content: center;
        padding: 16px;
        opacity: 0;
        transition: opacity 0.4s ease;
    }
    #sitePopupModal.is-visible {
        opacity: 1;
    }
    #sitePopupModal .popup-card {
        position: relative;
        max-width: 600px;
        width: 100%;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
        opacity: 0;
        transform: translateY(40px) scale(0.95);
        transition: opacity 0.4s ease, transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    }
    #sitePopupModal.is-visible .popup-card {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
    #closeSitePopupModal {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 2;
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 50%;
        background: rgba(0, 0, 0, 0.7);
        color: #fff;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease, transform 0.2s ease;
    }
    #closeSitePopupModal:hover {
        background: #b91c1c;
        transform: rotate(90deg) scale(1.08);
    }
</style>
<div id="sitePopupModal">
    <div class="popup-card">
        <button type="button" id="closeSitePopupModal" aria-label="Close popup">&times;</button>
        @if($popup->link)
            <a href="{{ $popup->link }}" target="_blank" rel="noopener noreferrer" style="display:block;">
                <img src="{{ asset('popup/' . $popup->image) }}" alt="{{ $popup->title ?? 'Popup' }}" style="width:100%; height:auto; display:block; max-height:85vh; object-fit:contain;">
            </a>
        @else
            <img src="{{ asset('popup/' . $popup->image) }}" alt="{{ $popup->title ?? 'Popup' }}" style="width:100%; height:auto; display:block; max-height:85vh; object-fit:contain;">
        @endif
    </div>
</div>
<script>
    (function() {
        var modal = document.getElementById('sitePopupModal');
        var closeBtn = document.getElementById('closeSitePopupModal');
        if (!modal) return;

        setTimeout(function() {
            modal.classList.add('is-visible');
        }, 250);

        function closeModal() {
            modal.classList.remove('is-visible');
            setTimeout(function() {
                modal.style.display = 'none';
            }, 450);
        }
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });
    })();
</script>
@endif

@endsection
