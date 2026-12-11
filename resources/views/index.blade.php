@extends('layouts.layout')

@section('meta_title',
    isset($seo) && !empty($seo->meta_title)
    ? $seo->meta_title
    : 'Industrial Hydraulic Lifts
    Manufacturer | B. R. Equipments Pvt Ltd')
@section('meta_description',
    isset($seo) && !empty($seo->meta_description)
    ? $seo->meta_description
    : 'Pioneer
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

            <div class="mobile-scroll-wrap">
                <div class="row process-steps-row auto-scroll-row" data-manual-scroll="true">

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

                <!-- Step 03: Capacity Factor -->
                <div class="col-xl-3 col-lg-6 col-md-6 mb-4 mb-xl-0">
                    <div class="process-step-card rounded p-4 h-100 d-flex flex-column"
                        onclick="openProcessGallery('capacity')" title="Click to View Heavy Payload Capacity Photos">
                        <div class="process-step-top d-flex align-items-center justify-content-between mb-3">
                            <span class="process-step-num">02</span>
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
                            <span class="process-step-num">03</span>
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
                <div class="col-xl-3 col-lg-6 col-md-6 mb-4 mb-xl-0">
                    <div class="process-step-card rounded p-4 h-100 d-flex flex-column"
                        onclick="openProcessGallery('projects')" title="Click to View Real Working Project Photos">
                        <div class="process-step-top d-flex align-items-center justify-content-between mb-3">
                            <span class="process-step-num">04</span>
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

            </div>
            @include('partials.mobile_scroll_controls')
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
    @include('partials.lift_systems_section')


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
                    ['src' => 'clients/p_1529679846.jpg', 'alt' => 'Sun Pharma'],
                    ['src' => 'img/brand/selected/godrej.png', 'alt' => 'Godrej'],
                    ['src' => 'img/brand/selected/gfl.png', 'alt' => 'GFL'],
                    ['src' => 'clients/p_1355326896.jpg', 'alt' => 'Welspun Group'],
                    ['src' => 'img/brand/selected/kp_group.png', 'alt' => 'KP Group'],
                    ['src' => 'clients/p_1039173574.png', 'alt' => 'Hikal Ltd'],
                    ['src' => 'clients/p_973605412.svg', 'alt' => 'RR Kabel'],
                    ['src' => 'clients/p_714675887.png', 'alt' => 'Astral Pipes'],
                    ['src' => 'img/brand/selected/orient_electric.png', 'alt' => 'Orient Electric'],
                    ['src' => 'clients/p_1929327259.gif', 'alt' => 'Cera'],
                ];
                $firstClientSlug =
                    isset($clientCategories) && $clientCategories->isNotEmpty()
                        ? $clientCategories->first()->slug
                        : 'pharma-sector';
            @endphp

            <div class="brand-logos-grid">
                @foreach ($featuredBrandLogos as $brand)
                    <div class="brand-item-box rounded p-3 d-flex align-items-center justify-content-center" title="{{ $brand['alt'] }}">
                        <img src="{{ asset($brand['src']) }}" alt="{{ $brand['alt'] }}" class="img-fluid">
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
                           <div class="work-contact-main font-weight-bold d-flex flex-column align-items-start"
                                style="gap: 6px;">
                                <a href="tel:+919879028266" class="text-reset text-decoration-none" draggable="false"
                                    style="user-select: text;">+91 98790 28266</a>

                                <a href="tel:+919879928582" class="text-reset text-decoration-none" draggable="false"
                                    style="user-select: text;">+91 98799 28582</a>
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

    @if (isset($popup) && $popup->image)
        @php
            $pcWidth = (int) ($popup->pc_width ?: 600);
            $pcHeightCss = !empty($popup->pc_height) ? ('min(' . (int) $popup->pc_height . 'px, 88vh)') : '85vh';
            $mobileWidth = (int) ($popup->mobile_width ?: 340);
            $mobileHeightCss = !empty($popup->mobile_height) ? ('min(' . (int) $popup->mobile_height . 'px, 85vh)') : '80vh';
        @endphp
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
                width: {{ !empty($popup->pc_height) ? 'fit-content' : '100%' }};
                max-width: min({{ $pcWidth }}px, calc(100vw - 32px));
                background: #fff;
                border-radius: 10px;
                overflow: visible;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
                opacity: 0;
                transform: translateY(40px) scale(0.95);
                transition: opacity 0.4s ease, transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
            }

            #sitePopupModal.is-visible .popup-card {
                opacity: 1;
                transform: translateY(0) scale(1);
            }

            #sitePopupModal .popup-modal-img {
                width: {{ !empty($popup->pc_height) ? 'auto' : '100%' }};
                max-width: 100%;
                height: auto;
                display: block;
                border-radius: 10px;
                max-height: {{ $pcHeightCss }};
                object-fit: contain;
            }

            @media (max-width: 767.98px) {
                #sitePopupModal .popup-card {
                    width: {{ !empty($popup->mobile_height) ? 'fit-content' : '100%' }};
                    max-width: min({{ $mobileWidth }}px, calc(100vw - 32px));
                }

                #sitePopupModal .popup-modal-img {
                    width: {{ !empty($popup->mobile_height) ? 'auto' : '100%' }};
                    max-height: {{ $mobileHeightCss }};
                }
            }

            #closeSitePopupModal {
                position: absolute;
                top: -9px;
                right: -9px;
                z-index: 3;
                width: 22px;
                height: 22px;
                padding: 0;
                border: 2px solid #fff;
                border-radius: 50%;
                background: rgba(15, 23, 42, 0.9);
                color: #fff;
                font-size: 13px;
                line-height: 1;
                cursor: pointer;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
                display: flex;
                align-items: center;
                justify-content: center;
                transition: background 0.2s ease, transform 0.2s ease;
            }

            @media (max-width: 767.98px) {
                #closeSitePopupModal {
                    top: -8px;
                    right: -8px;
                    width: 20px;
                    height: 20px;
                    font-size: 12px;
                }
            }

            #closeSitePopupModal:hover {
                background: #b91c1c;
                transform: rotate(90deg) scale(1.08);
            }
        </style>
        <div id="sitePopupModal">
            <div class="popup-card">
                <button type="button" id="closeSitePopupModal" aria-label="Close popup">&times;</button>
                @if ($popup->link)
                    <a href="{{ $popup->link }}" target="_blank" rel="noopener noreferrer" style="display:block;">
                        <img src="{{ asset('popup/' . $popup->image) }}" alt="{{ $popup->title ?? 'Popup' }}" class="popup-modal-img">
                    </a>
                @else
                    <img src="{{ asset('popup/' . $popup->image) }}" alt="{{ $popup->title ?? 'Popup' }}" class="popup-modal-img">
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
