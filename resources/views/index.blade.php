@extends('layouts.layout')

@section('meta_title', isset($seo) && !empty($seo->meta_title) ? $seo->meta_title : 'Industrial Hydraulic Lifts Manufacturer | B. R. Equipments Pvt Ltd')
@section('meta_description', isset($seo) && !empty($seo->meta_description) ? $seo->meta_description : 'Pioneer manufacturer of custom industrial hydraulic goods lifts, flame-proof lifts, & material handling systems in India. Call 98790 28266 for engineered solutions.')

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
                    <div class="hero-tag-wrap d-inline-flex align-items-center flex-wrap mb-3" style="gap: 10px;">
                        <span class="hero-tag-badge">
                            <span class="hero-tag-dot"></span>
                            ESTABLISHED 1994 • OEM MANUFACTURER
                        </span>
                        <span class="hero-tag-quality d-none d-sm-inline-flex">
                            <i class="fas fa-check-circle"></i> ISO 9001:2015
                        </span>
                    </div>

                    <h1 class="hero-clean-title mb-3">
                        B. R. EQUIPMENTS PVT. LTD.®  <span class="red-text">Pioneer Industrial Hydraulic Lifts in House Manufacturer in India</span>
                    </h1>

                    <p class="hero-clean-desc mb-4">
                        Welcome to B. R. Equipments Pvt Ltd, India’s trusted engineering leader in designing, manufacturing, installing, and servicing heavy-duty <a href="{{ route('product', 'hydraulic-goods-lift') }}" class="hero-inline-link">Industrial Hydraulic Lifts</a> and material handling equipment. Since 1994, we have provided customized engineering solutions across India.
                    </p>

                    <!-- Trust Stats Strip -->
                    <div class="hero-highlights-strip mb-4">
                        <div class="hero-hl-box">
                            <div class="hero-hl-icon">
                                <i class="fas fa-history"></i>
                            </div>
                            <div class="hero-hl-info">
                                <strong>29+ Years</strong>
                                <span>Engineering Legacy</span>
                            </div>
                        </div>
                        <div class="hero-hl-box">
                            <div class="hero-hl-icon">
                                <i class="fas fa-dolly-flatbed"></i>
                            </div>
                            <div class="hero-hl-info">
                                <strong>3000+ Hydraulic <br/>Goods Lifts Installed</strong>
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
                            EXPLORE LIFT SYSTEMS <i class="fas fa-arrow-up-right ml-1" style="transform: rotate(45deg); font-size: 16px;"></i>
                        </a>
                    </div>

                    <!-- Spec Badges Inline Chips -->
                    <div class="hero-spec-chips-mobile d-flex flex-wrap mt-4" style="gap: 8px;">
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
           
            <h2 class="font-weight-bold" style="font-family: var(--font-heading); font-size: 34px; color: var(--text-heading); margin-top: 6px;">
                Heavy-Duty Engineering & Material Handling Solutions
            </h2>
            <p class="text-muted mx-auto" style="font-size: 16px; max-width: 820px; margin-top: 8px;">
                At B. R. Equipments Pvt Ltd, we build durable, high-capacity hydraulic lifting systems engineered for safety, efficiency, and continuous industrial operations.
            </p>
        </div>

        <div class="row process-steps-row auto-scroll-row">
            
            <!-- Step 01: In-House Design & Manufacturing -->
            <div class="col-xl-3 col-lg-6 col-md-6 mb-4 mb-xl-0">
                <div class="process-step-card rounded p-4 h-100 d-flex flex-column" onclick="openProcessGallery('manufacturing')" title="Click to View In-House Manufacturing Photos">
                    <div class="process-step-top d-flex align-items-center justify-content-between mb-3">
                        <span class="process-step-num">01</span>
                        <div class="process-step-icon">
                            <i class="fas fa-industry"></i>
                        </div>
                    </div>
                    <h3 class="process-step-title font-weight-bold mb-2">In-House Manufacturing</h3>
                    <p class="process-step-desc text-muted mb-0">Fully customized hydraulic lifts manufactured in our state-of-the-art facility in Ahmedabad, Gujarat.</p>
                    <span class="process-card-action"><i class="fas fa-images mr-1"></i> View Manufacturing Photos (5) <i class="fas fa-arrow-right ml-1"></i></span>
                </div>
            </div>

            <!-- Step 02: Working Project Installations -->
            <div class="col-xl-3 col-lg-6 col-md-6 mb-4 mb-xl-0">
                <div class="process-step-card rounded p-4 h-100 d-flex flex-column" onclick="openProcessGallery('projects')" title="Click to View Real Working Project Photos">
                    <div class="process-step-top d-flex align-items-center justify-content-between mb-3">
                        <span class="process-step-num">02</span>
                        <div class="process-step-icon">
                            <i class="fas fa-hard-hat"></i>
                        </div>
                    </div>
                    <h3 class="process-step-title font-weight-bold mb-2">Working Project Installations</h3>
                    <p class="process-step-desc text-muted mb-0">Real-world commissioned installations & turnkey hydraulic lift systems operating at client facilities across India.</p>
                    <span class="process-card-action"><i class="fas fa-images mr-1"></i> View Working Photos (15) <i class="fas fa-arrow-right ml-1"></i></span>
                </div>
            </div>

            <!-- Step 03: Capacity Factor -->
            <div class="col-xl-3 col-lg-6 col-md-6 mb-4 mb-xl-0">
                <div class="process-step-card rounded p-4 h-100 d-flex flex-column" onclick="openProcessGallery('capacity')" title="Click to View Heavy Payload Capacity Photos">
                    <div class="process-step-top d-flex align-items-center justify-content-between mb-3">
                        <span class="process-step-num">03</span>
                        <div class="process-step-icon">
                            <i class="fas fa-weight-hanging"></i>
                        </div>
                    </div>
                    <h3 class="process-step-title font-weight-bold mb-2">Load Capacity from 500 kg to 25 Tons</h3>
                    <p class="process-step-desc text-muted mb-0">Engineered for extreme payloads from 500 kg up to 25 Tons with heavy-duty cylinders and reinforced steel carriages.</p>
                    <span class="process-card-action"><i class="fas fa-images mr-1"></i> View Capacity Photos (6) <i class="fas fa-arrow-right ml-1"></i></span>
                </div>
            </div>

            <!-- Step 04: Height Factor -->
            <div class="col-xl-3 col-lg-6 col-md-6 mb-4 mb-xl-0">
                <div class="process-step-card rounded p-4 h-100 d-flex flex-column" onclick="openProcessGallery('height')" title="Click to View Multi-Floor Height Factor Photos">
                    <div class="process-step-top d-flex align-items-center justify-content-between mb-3">
                        <span class="process-step-num">04</span>
                        <div class="process-step-icon">
                            <i class="fas fa-arrows-alt-v"></i>
                        </div>
                    </div>
                    <h3 class="process-step-title font-weight-bold mb-2">Height up to 100+ Feet</h3>
                    <p class="process-step-desc text-muted mb-0">Multi-floor vertical travel reach spanning up to 100+ feet across multi-tier mezzanine floors and high warehouse levels.</p>
                    <span class="process-card-action"><i class="fas fa-images mr-1"></i> View Height Photos (4) <i class="fas fa-arrow-right ml-1"></i></span>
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
                <h2 class="about-clean-headline font-weight-bold mb-3">
                    About B. R. Equipments Pvt Ltd
                </h2>
                <p class="about-clean-text text-muted">
                    Incorporated in 1994, B. R. Equipments Pvt Ltd was founded with a commitment to in-house innovation, robust structural engineering, and reliable safety standards.
                </p>
                <p class="about-clean-text text-muted">
                    We specialize in high-performance Gen-X Hydraulic Goods Lifts, industrial platforms, and material hoisting systems tailored to meet diverse load capacities and architectural layouts. From compact warehouse hoists to heavy-duty industrial elevators, our custom solutions help streamline facility logistics and boost operational efficiency.
                </p>
                <div class="mt-4">
                    <a href="{{ route('about_us') }}" class="btn-industrial-primary">
                        <span>Read More About Us</span> <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-6 col-md-12 text-center">
                <div class="about-clean-img-wrap">
                    <img src="{{ asset('img/hero-vertis-lift.jpg') }}" alt="VERTIS Industrial Hydraulic Goods Lift Manufacturing Facility" class="img-fluid rounded shadow">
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
            <span class="section-subtitle-tag">ENGINEERED FOR HEAVY INDUSTRY</span>
            <h3 class="section-main-title font-weight-bold mb-2">
                Our Systems Specifically Designed
            </h3>
            <p class="section-subtext text-muted mx-auto" style="max-width: 820px;">
                We offer a comprehensive portfolio of industrial hydraulic goods lifts designed to adapt to indoor and outdoor site conditions:
            </p>
        </div>

        <div class="row lift-systems-row auto-scroll-row justify-content-center">
            <!-- 1. Direct System — Outside Building -->
            <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-4">
                <div class="lift-product-card rounded overflow-hidden h-100 d-flex flex-column">
                    <a href="{{ asset('img/services/direct_system_installed_outside_building.jpg') }}" class="popup-single-image lift-card-img-wrap d-block position-relative" title="Direct System Installed Outside Building">
                        <img src="{{ asset('img/services/direct_system_installed_outside_building.jpg') }}" alt="Direct System Installed Outside Building">
                        <span class="lift-card-badge">Outside Building</span>
                        <div class="lift-card-hover-overlay">
                            <span class="lift-zoom-text"><i class="fas fa-expand-arrows-alt mr-1"></i> Full View</span>
                        </div>
                    </a>
                    <div class="lift-card-body p-4 d-flex flex-column flex-grow-1 text-center">
                        <h4 class="lift-card-title font-weight-bold mb-2">Direct System Installed Outside Building</h4>
                        <p class="lift-card-specs text-muted mb-0 flex-grow-1">Ideal for industrial facilities with limited interior floor space, this external hydraulic goods lift mounts directly to the building envelope for seamless floor-to-floor transport.</p>
                    </div>
                </div>
            </div>

            <!-- 2. Hydraulic Goods Lift System -->
            <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-4">
                <div class="lift-product-card rounded overflow-hidden h-100 d-flex flex-column">
                    <a href="{{ asset('img/services/flame_proof.jpg') }}" class="popup-single-image lift-card-img-wrap d-block position-relative" title="Hydraulic Goods Lift System (Zone 1 & 2 Safe)">
                        <img src="{{ asset('img/services/flame_proof.jpg') }}" alt="Flame-Proof Hydraulic Lift System">
                        <span class="lift-card-badge">Zone 1 & 2 Safe</span>
                        <div class="lift-card-hover-overlay">
                            <span class="lift-zoom-text"><i class="fas fa-expand-arrows-alt mr-1"></i> Full View</span>
                        </div>
                    </a>
                    <div class="lift-card-body p-4 d-flex flex-column flex-grow-1 text-center">
                        <h4 class="lift-card-title font-weight-bold mb-2">Hydraulic Goods Lift System</h4>
                        <p class="lift-card-specs text-muted mb-0 flex-grow-1">Engineered for chemical plants, pharmaceutical units, and hazardous industrial environments requiring ATEX and flame-proof safety compliance.</p>
                    </div>
                </div>
            </div>

            <!-- 3. Heavy Load Hydraulic Lift -->
            <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-4">
                <div class="lift-product-card rounded overflow-hidden h-100 d-flex flex-column">
                    <a href="{{ asset('img/services/indirect_single_mast.jpg') }}" class="popup-single-image lift-card-img-wrap d-block position-relative" title="Heavy Load Hydraulic Lift (Single Mast)">
                        <img src="{{ asset('img/services/indirect_single_mast.jpg') }}" alt="Indirect Single Mast System">
                        <span class="lift-card-badge">Single Mast</span>
                        <div class="lift-card-hover-overlay">
                            <span class="lift-zoom-text"><i class="fas fa-expand-arrows-alt mr-1"></i> Full View</span>
                        </div>
                    </a>
                    <div class="lift-card-body p-4 d-flex flex-column flex-grow-1 text-center">
                        <h4 class="lift-card-title font-weight-bold mb-2">Heavy Load Hydraulic Lift</h4>
                        <p class="lift-card-specs text-muted mb-0 flex-grow-1">Compact, highly efficient hydraulic lifting solutions ideal for narrow shafts, mezzanine floors, and medium-duty industrial loads.</p>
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
           
            <h3 class="font-weight-bold text-uppercase mb-2" style="font-family: var(--font-condensed); font-size: 34px; color: #182c5b; letter-spacing: 0.5px;">
                Some of Our Prestigious Clients
            </h3>
            <p class="text-muted mx-auto mb-0" style="font-size: 15.5px; max-width: 650px; line-height: 1.6;">
                Powering high-volume, mission-critical vertical goods transport across pharmaceuticals, textiles, heavy engineering, ceramics, and chemicals.
            </p>
        </div>

        <div class="brand-slider-wrapper">
            <div class="brand-active">
                <div class="brand-slide-item">
                    <div class="brand-item-box rounded p-3 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('img/brand/1.jpeg') }}" alt="Client Brand" class="img-fluid">
                    </div>
                </div>
                <div class="brand-slide-item">
                    <div class="brand-item-box rounded p-3 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('img/brand/2.jpg') }}" alt="Client Brand" class="img-fluid">
                    </div>
                </div>
                <div class="brand-slide-item">
                    <div class="brand-item-box rounded p-3 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('img/brand/3.png') }}" alt="Client Brand" class="img-fluid">
                    </div>
                </div>
                <div class="brand-slide-item">
                    <div class="brand-item-box rounded p-3 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('img/brand/4.jpeg') }}" alt="Client Brand" class="img-fluid">
                    </div>
                </div>
                <div class="brand-slide-item">
                    <div class="brand-item-box rounded p-3 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('img/brand/5.jpg') }}" alt="Client Brand" class="img-fluid">
                    </div>
                </div>
                <div class="brand-slide-item">
                    <div class="brand-item-box rounded p-3 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('img/brand/6.jpg') }}" alt="Client Brand" class="img-fluid">
                    </div>
                </div>
                <div class="brand-slide-item">
                    <div class="brand-item-box rounded p-3 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('img/brand/7.jpg') }}" alt="Client Brand" class="img-fluid">
                    </div>
                </div>
                <div class="brand-slide-item">
                    <div class="brand-item-box rounded p-3 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('img/brand/8.jpeg') }}" alt="Client Brand" class="img-fluid">
                    </div>
                </div>
            </div>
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
                    Contact Us
                </h2>
                <p class="text-light mb-4" style="font-size: 16px; line-height: 1.65;">
                    Ready to optimize your facility's material handling? Contact our engineering sales team to discuss custom specifications or request a quick quote.
                </p>
                
                <div class="work-contacts-grid mb-4">
                    <!-- Phone -->
                    <a href="tel:9879028266" class="work-contact-card rounded p-3 d-flex align-items-center">
                        <div class="work-contact-icon mr-3">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <span class="work-contact-sub">24/7 OEM Direct Lines</span>
                            <span class="work-contact-main font-weight-bold">+91 98790 28266 / +91 98799 28582</span>
                        </div>
                    </a>

                    <!-- Email -->
                    <a href="mailto:info@brequipments.com" class="work-contact-card rounded p-3 d-flex align-items-center">
                        <div class="work-contact-icon mr-3">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <span class="work-contact-sub">Corporate & Technical Email</span>
                            <span class="work-contact-main font-weight-bold">info@brequipments.com</span>
                        </div>
                    </a>

                    <!-- Works Address -->
                    <a href="https://www.google.com/maps/place/B+R+Equipments+Pvt+Ltd/@22.9347479,72.5581399,21z/data=!4m12!1m5!3m4!2zMjLCsDU2JzA0LjYiTiA3MsKwMzMnMjkuNyJF!8m2!3d22.9346111!4d72.55825!3m5!1s0x395e8fa55de08599:0x8c574f6287b028eb!8m2!3d22.9347741!4d72.5581557!16s%2Fg%2F11c4868mg4" target="_blank" rel="noopener noreferrer" class="work-contact-card rounded p-3 d-flex align-items-center">
                        <div class="work-contact-icon mr-3">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <div>
                            <span class="work-contact-sub">Manufacturing Plant & Works</span>
                            <span class="work-contact-main font-weight-bold" style="font-size: 14px; line-height: 1.4;">
138 devraj industrial park pilaj pirana road piplaj vil. Lambha, Ta Daskroi Ahmedabad 382405</span>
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
                        <span class="badge badge-danger text-uppercase px-3 py-1 mb-2 font-weight-bold" style="letter-spacing: 1px; font-size: 11px;">
                            <i class="fas fa-qrcode mr-1"></i> Direct Social Scan
                        </span>
                        <h3 class="text-white font-weight-bold h4 mb-1">Scan & Connect With Us</h3>
                        <p class="text-white-50 small m-0">Scan with your smartphone camera for live installation updates & videos</p>
                    </div>

                    <div class="row">
                        <!-- Instagram QR Tile -->
                        <div class="col-sm-6 mb-3 mb-sm-0">
                            <div class="social-qr-tile tile-insta h-100 d-flex flex-column justify-content-between text-center">
                                <div>
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 44px; height: 44px; background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); color: #fff; font-size: 20px; box-shadow: 0 4px 15px rgba(225, 48, 108, 0.4);">
                                        <i class="fab fa-instagram"></i>
                                    </div>
                                    <h5 class="font-weight-bold text-white mb-0" style="font-size: 16px;">Instagram</h5>
                                    <span class="text-white-50 d-block small mb-2 font-weight-bold">@brequipmentspvtltd</span>
                                </div>

                                <div class="qr-code-frame my-3">
                                    <img src="{{ asset('img/qr-instagram.png') }}" alt="Instagram QR Code - B.R. Equipments" class="img-fluid w-100 rounded">
                                </div>

                                <div>
                                    <a href="https://www.instagram.com/brequipmentspvtltd/" target="_blank" rel="noopener noreferrer" class="btn-social-insta w-100">
                                        <i class="fab fa-instagram mr-1"></i> Visit Instagram
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Facebook QR Tile -->
                        <div class="col-sm-6">
                            <div class="social-qr-tile tile-fb h-100 d-flex flex-column justify-content-between text-center">
                                <div>
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 44px; height: 44px; background: #1877f2; color: #fff; font-size: 20px; box-shadow: 0 4px 15px rgba(24, 119, 242, 0.4);">
                                        <i class="fab fa-facebook-f"></i>
                                    </div>
                                    <h5 class="font-weight-bold text-white mb-0" style="font-size: 16px;">Facebook</h5>
                                    <span class="text-white-50 d-block small mb-2 font-weight-bold">B R Equipments Pvt Ltd</span>
                                </div>

                                <div class="qr-code-frame my-3">
                                    <img src="{{ asset('img/qr-facebook.png') }}" alt="Facebook QR Code - B.R. Equipments" class="img-fluid w-100 rounded">
                                </div>

                                <div>
                                    <a href="https://www.facebook.com/people/B-R-Equipments-Pvt-Ltd/61579208000727/" target="_blank" rel="noopener noreferrer" class="btn-social-fb w-100">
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
<div class="modal fade" id="liftSystemModal" tabindex="-1" role="dialog" aria-labelledby="liftSystemModalLabel" aria-hidden="true">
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
                        <img id="modalSystemImg" src="" alt="System Image" class="img-fluid rounded shadow-sm" style="max-height: 280px; width: 100%; object-fit: cover;">
                    </div>
                    <div class="col-md-6">
                        <h4 id="modalSystemSubTitle" class="modal-system-subtitle font-weight-bold"></h4>
                        <p id="modalSystemDesc" class="modal-system-desc text-muted mb-3" style="font-size: 14.5px;"></p>
                        
                        <div class="p-3 mb-3 modal-specs-box rounded">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="font-weight-bold modal-spec-label small">Standard Capacity:</span>
                                <span id="modalSystemCapacity" class="modal-spec-capacity font-weight-bold small"></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="font-weight-bold modal-spec-label small">Vertical Travel:</span>
                                <span id="modalSystemStroke" class="modal-spec-stroke font-weight-bold small"></span>
                            </div>
                        </div>

                        <a href="{{ route('contact_us') }}" class="btn-industrial-primary w-100 text-center" style="font-size: 16px;">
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

    var processGalleries = {
        'manufacturing': [
            {
                src: "{{ asset('img/services/cylinder_and_platform.JPG') }}",
                title: 'In-House Hydraulic Cylinder & Heavy-Duty Platform Fabrication'
            },
            {
                src: "{{ asset('img/hero-vertis-lift.jpg') }}",
                title: 'VERTIS Precision Engineering & Factory Assembly Line'
            },
            {
                src: "{{ asset('img/services/s_s_304_system_pharma_industry.jpg') }}",
                title: 'Stainless Steel SS-304 Pharma & Cleanroom Goods Lift'
            },
            {
                src: "{{ asset('img/services/flame_proof.jpg') }}",
                title: 'Flame-Proof Certified Electrical & Hydraulic Power Pack System'
            },
            {
                src: "{{ asset('img/services/direct_system_on_struture.jpg') }}",
                title: 'Heavy Structural Steel Tower Fabrication in Ahmedabad Plant'
            }
        ],
        'projects': [
            {
                src: "{{ asset('img/services/brequements-1.jpeg') }}",
                title: 'Working Project 01: Commissioned Industrial Hydraulic Goods Lift'
            },
            {
                src: "{{ asset('img/services/brequements-2.jpeg') }}",
                title: 'Working Project 02: In-Plant Material Handling & Floor-to-Floor Lift'
            },
            {
                src: "{{ asset('img/services/brequements-3.jpeg') }}",
                title: 'Working Project 03: Heavy Industrial Platform Hoist in Operation'
            },
            {
                src: "{{ asset('img/services/brequements-4.jpeg') }}",
                title: 'Working Project 04: Turnkey Warehouse Goods Lifting System'
            },
            {
                src: "{{ asset('img/services/brequements-5.jpeg') }}",
                title: 'Working Project 05: Multi-Level Industrial Goods Hoist Installation'
            },
            {
                src: "{{ asset('img/services/brequements-6.jpeg') }}",
                title: 'Working Project 06: Structural Mast Hydraulic Goods Lift Operating on Site'
            },
            {
                src: "{{ asset('img/services/brequements-7.jpeg') }}",
                title: 'Working Project 07: Heavy Freight Elevator in Active Industrial Plant'
            },
            {
                src: "{{ asset('img/services/brequements-8.jpeg') }}",
                title: 'Working Project 08: Direct Piston Hydraulic Lift Installation'
            },
            {
                src: "{{ asset('img/services/brequements-9.jpeg') }}",
                title: 'Working Project 09: Industrial Pallet & Cargo Hoist at Facility'
            },
            {
                src: "{{ asset('img/services/brequements-10.jpeg') }}",
                title: 'Working Project 10: Multi-Floor Working Goods Lift in Operation'
            },
            {
                src: "{{ asset('img/services/brequements-11.jpeg') }}",
                title: 'Working Project 11: Heavy Load Material Hoisting Platform'
            },
            {
                src: "{{ asset('img/services/brequements-12.jpeg') }}",
                title: 'Working Project 12: High-Capacity Commissioned Hydraulic Goods Lift'
            },
            {
                src: "{{ asset('img/services/brequements-13.jpeg') }}",
                title: 'Working Project 13: Industrial Warehouse Cargo Hoist System'
            },
            {
                src: "{{ asset('img/services/brequements-14.jpeg') }}",
                title: 'Working Project 14: Precision Hydraulic Lifting Platform Installation'
            },
            {
                src: "{{ asset('img/services/brequements-15.jpeg') }}",
                title: 'Working Project 15: Heavy Duty Vertical Material Handling Solution'
            }
        ],
        'capacity': [
            {
                src: "{{ asset('img/services/brequements-21.jpeg') }}",
                title: 'Capacity Factor: Heavy Payload Hydraulic Goods Lift (500 kg to 25 Tons)'
            },
            {
                src: "{{ asset('img/services/brequements-20.jpeg') }}",
                title: 'Capacity Factor: High-Capacity Reinforced Cargo Platform'
            },
            {
                src: "{{ asset('img/services/brequements-19.jpeg') }}",
                title: 'Capacity Factor: Heavy Industrial Pallet Loading System'
            },
            {
                src: "{{ asset('img/services/brequements-18.jpeg') }}",
                title: 'Capacity Factor: Dual-Cylinder High-Load Lifting Mechanism'
            },
            {
                src: "{{ asset('img/services/brequements-17.jpeg') }}",
                title: 'Capacity Factor: Robust Structural Framework for Extreme Payloads'
            },
            {
                src: "{{ asset('img/services/brequements-16.jpeg') }}",
                title: 'Capacity Factor: Industrial Heavy-Duty Carriage & Safety Locks'
            }
        ],
        'height': [
            {
                src: "{{ asset('img/services/indirect_single_mast.jpg') }}",
                title: 'Height Factor: High Vertical Single Mast System for Multi-Floor Operations'
            },
            {
                src: "{{ asset('img/services/indirect_system.jpg') }}",
                title: 'Height Factor: Indirect 2:1 Wire-Rope System Reaching Up to 100+ Feet'
            },
            {
                src: "{{ asset('img/goods-lift.jpg') }}",
                title: 'Height Factor: Multi-Tier Mezzanine Warehouse High Vertical Hoist'
            },
            {
                src: "{{ asset('img/services/direct_system_on_struture.jpg') }}",
                title: 'Height Factor: Multi-Story High Rise Industrial Steel Shaft Lift'
            }
        ]
    };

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