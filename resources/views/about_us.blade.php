@extends('layouts.layout')

@section('meta_title', isset($seo) && !empty($seo->meta_title) ? $seo->meta_title : 'About B. R. Equipments Pvt Ltd | Hydraulic Goods Lift Manufacturer')
@section('meta_description', isset($seo) && !empty($seo->meta_description) ? $seo->meta_description : 'Learn about B.R. Equipments Pvt Ltd, India\'s leading industrial hydraulic goods lift manufacturer since 1994. Custom engineering, installation & nationwide maintenance.')

@section('content')

<!-- =========================================================
     1. HERO PAGE BANNER (H1 & H2)
     ========================================================= -->
<section class="about-hero-banner position-relative py-5 overflow-hidden">
    <div class="about-gear-watermark"></div>
    <div class="container-fluid px-xl-5 px-lg-4 px-3">
        <div class="row align-items-center">
            <div class="col-lg-9">
                <span class="about-hero-badge d-inline-flex align-items-center py-1 px-3 rounded text-uppercase font-weight-bold small mb-3">
                    <i class="fas fa-check-circle mr-2"></i> ESTABLISHED 1994 • OEM SPECIALISTS
                </span>
                <h1 class="about-hero-title font-weight-bold text-white mb-2">
                   About B. R. Equipments 
                </h1>
                <div class="about-hero-subtitle font-weight-bold mb-3">
                   Pioneers in Hydraulic Goods Lifts
                </div>
                <div class="about-breadcrumb-nav d-flex align-items-center small">
                    <a href="{{ route('home') }}"><i class="fas fa-home mr-1"></i> Home</a>
                    <span class="mx-2 text-white-50">/</span>
                    <span class="text-white font-weight-bold">About Us</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     2. COMPANY OVERVIEW & HERITAGE
     ========================================================= -->
<section class="heritage-section py-5 bg-white">
    <div class="container-fluid px-xl-5 px-lg-4 px-3">
        <div class="row align-items-center">
                     <!-- Left Narrative -->
            <div class="col-12 col-lg-6 mb-4 mb-lg-0 pr-lg-4">
                {{-- <span class="section-tag-red d-inline-flex align-items-center font-weight-bold text-uppercase small mb-2">
                    <i class="fas fa-award mr-2"></i> OVER THREE DECADES OF EXPERIENCE
                </span> --}}
                <h2 class="section-heading-h2 font-weight-bold mb-3">
                    OVER THREE DECADES OF EXPERIENCE 
                </h2>
                 <p class="body-lead-text mb-3">
                 We Design, Build, Install and Service Hydraulic Goods Lifts.
                </p>
                <p class="body-lead-text mb-3">
                 <a href="https://www.brequipments.com/" target="_blank"> B. R. Equipments Pvt Ltd</a> is a hydraulic goods lift manufacturer founded in Ahmedabad in 1994, building every lift entirely in-house, from our own designs, in our own factory.
                </p>

                <p class="body-lead-text mb-3">
                    Three decades later, we still handle every stage ourselves: design, fabrication, installation and after-sales service. One team is responsible for your lift, from the first drawing to its last service visit.

                <div class="heritage-signature-box rounded p-3 p-md-4 mt-4 bg-light border">
                    <div class="heritage-signature-quote font-weight-bold font-italic text-danger">"Low Running Cost. Minimal Downtime. Built To Last."</div>
                    <div class="heritage-signature-sub text-muted font-weight-bold text-uppercase mt-1 small">Core Design Philosophy & Value Since 1994</div>
                </div>
            </div>

            <!-- Right: Video Console (From Starting) -->
            <div class="col-12 col-lg-6">
                <div class="video-console-box rounded p-3 shadow-lg border" style="border-color: #182c5b !important;">
                    <div class="video-console-header d-flex align-items-center justify-content-between mb-3 px-1">
                        <div class="video-console-live d-inline-flex align-items-center text-white font-weight-bold text-uppercase small">
                            <span class="pulse-dot mr-2"></span> A Message from Our Director
                        </div>
        
                    </div>

                    <video class="video-console-player w-100 rounded d-block" controls autoplay muted loop playsinline preload="auto">
                        <source src="{{ asset('img/director-sppech.mp4') }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>

                    <div class="video-console-badges d-flex align-items-center flex-wrap mt-3">
                        <span class="video-console-badge-item d-inline-flex align-items-center py-1 px-3 rounded small font-weight-bold mr-2 mb-2"><i class="fas fa-shield-alt mr-2"></i> 30+ Years Industry Trust</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- =========================================================
     3. MOVING INDIA'S INDUSTRY FORWARD & KEY METRICS (H2)
     ========================================================= -->
<section class="heritage-section pt-0 bg-white">
    <div class="container-fluid px-xl-5 px-lg-4 px-3">
        <div class="row mb-4">
            <div class="col-lg-8">
                <span class="section-tag-red d-inline-flex align-items-center font-weight-bold text-uppercase small mb-2">
                    <i class="fas fa-chart-line mr-2"></i> OUR SCALE
                </span>
                <h2 class="section-heading-h2 font-weight-bold mb-3">
                    Moving India’s Industry Forward
                </h2>
                <p class="body-lead-text mb-0">
                    Three decades, thousands of goods lifts, and every one still backed by the team that built it.
                </p>
            </div>
        </div>

        <!-- 4 Key Impact Metric Cards -->
        <div class="mobile-scroll-wrap">
        <div class="row metric-cards-row auto-scroll-row" data-manual-scroll="true">
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-6 mb-3 mb-md-4">
                <div class="metric-card d-flex flex-column h-100 rounded p-3 p-md-4">
                    <div class="metric-card-icon d-inline-flex align-items-center justify-content-center rounded mb-2 mb-md-3 text-danger" style="font-size: 24px;">
                        <i class="fas fa-history"></i>
                    </div>
                    <div class="metric-num font-weight-bold mb-1 mb-md-2">30<span class="text-danger">+</span> Years</div>
                    <div class="h6 font-weight-bold mb-1 mb-md-2">Manufacturing Excellence</div>
                    <p class="small text-muted m-0">Building hydraulic goods lifts in Ahmedabad since 1994</p>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-6 mb-3 mb-md-4">
                <div class="metric-card d-flex flex-column h-100 rounded p-3 p-md-4">
                    <div class="metric-card-icon d-inline-flex align-items-center justify-content-center rounded mb-2 mb-md-3 text-danger" style="font-size: 24px;">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <div class="metric-num font-weight-bold mb-1 mb-md-2">3,000<span class="text-danger">+</span></div>
                    <div class="h6 font-weight-bold mb-1 mb-md-2">Lifts Installed</div>
                    <p class="small text-muted m-0">At plants and warehouses across India, and serviced by our own team.</p>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-6 mb-3 mb-md-4">
                <div class="metric-card d-flex flex-column h-100 rounded p-3 p-md-4">
                    <div class="metric-card-icon d-inline-flex align-items-center justify-content-center rounded mb-2 mb-md-3 text-danger" style="font-size: 24px;">
                        <i class="fas fa-weight-hanging"></i>
                    </div>
                    <div class="metric-num font-weight-bold mb-1 mb-md-2">4,000<span class="text-danger">+</span></div>
                    <div class="h6 font-weight-bold mb-1 mb-md-2">Tons Moved Daily</div>
                    <p class="small text-muted m-0">By our lifts, from 500 kg units to 25-ton heavy lifts.</p>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-6 mb-3 mb-md-4">
                <div class="metric-card d-flex flex-column h-100 rounded p-3 p-md-4">
                    <div class="metric-card-icon d-inline-flex align-items-center justify-content-center rounded mb-2 mb-md-3 text-danger" style="font-size: 24px;">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <div class="metric-num font-weight-bold mb-1 mb-md-2">100<span class="text-danger">%</span></div>
                    <div class="h6 font-weight-bold mb-1 mb-md-2">Made In-House</div>
                    <p class="small text-muted m-0">From CAD design and fabrication to installation and commissioning.</p>
                </div>
            </div>
        </div>
        @include('partials.mobile_scroll_controls')
        </div>
    </div>
</section>

<!-- =========================================================
     4. CUSTOM VERTICAL MATERIAL HANDLING SOLUTIONS (H2)
     ========================================================= -->
<section class="solutions-section py-5 bg-light border-top border-bottom">
    <div class="container-fluid px-xl-5 px-lg-4 px-3">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-xl-8 col-lg-9">
                <span class="section-tag-red d-inline-flex align-items-center justify-content-center font-weight-bold text-uppercase small mb-2">
                    <i class="fas fa-tools mr-2"></i> WHERE OUR LIFTS WORK
                </span>
                <h2 class="section-heading-h2 font-weight-bold mb-3">
                    Goods Lifts for Every Industrial Site
                </h2>
                <p class="body-lead-text mb-0">
                    Every site moves different loads, in different spaces. Here's where our lifts are working today
                </p>
            </div>
        </div>

        <div class="mobile-scroll-wrap mb-4">
        <div class="row solutions-cards-row auto-scroll-row" data-manual-scroll="true">
            <!-- 1. Manufacturing Plants -->
            <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
                <div class="solution-card d-flex flex-column h-100 bg-white rounded p-4">
                    <div class="solution-card-icon d-inline-flex align-items-center justify-content-center rounded text-danger mb-3" style="font-size: 24px;">
                        <i class="fas fa-industry"></i>
                    </div>
                    <h3 class="solution-card-title h5 font-weight-bold mb-2">Manufacturing Plants & Production Units</h3>
                    <p class="small text-muted m-0" style="line-height: 1.6;">
                        Seamlessly move raw materials, work-in-progress components, and finished heavy inventory across production floors.
                    </p>
                </div>
            </div>

            <!-- 2. Warehouses & Distribution -->
            <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
                <div class="solution-card d-flex flex-column h-100 bg-white rounded p-4">
                    <div class="solution-card-icon red-icon d-inline-flex align-items-center justify-content-center rounded text-danger mb-3" style="font-size: 24px;">
                        <i class="fas fa-warehouse"></i>
                    </div>
                    <h3 class="solution-card-title h5 font-weight-bold mb-2">Warehouses & Distribution Centers</h3>
                    <p class="small text-muted m-0" style="line-height: 1.6;">
                        High-throughput vertical transfer for pallets, crates, and bulk packages to maximize mezzanine and racking utilization.
                    </p>
                </div>
            </div>

            <!-- 3. Multi-Storey Industrial Storage -->
            <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
                <div class="solution-card d-flex flex-column h-100 bg-white rounded p-4">
                    <div class="solution-card-icon d-inline-flex align-items-center justify-content-center rounded text-danger mb-3" style="font-size: 24px;">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3 class="solution-card-title h5 font-weight-bold mb-2">Multi-Storey Industrial & Commercial Storage Facilities</h3>
                    <p class="small text-muted m-0" style="line-height: 1.6;">
                        Reliable floor-to-floor logistics engineered to integrate within tight shaft dimensions or external self-supporting structures.
                    </p>
                </div>
            </div>

            <!-- 4. Flame-Proof / Hazardous Environments -->
            <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
                <div class="solution-card d-flex flex-column h-100 bg-white rounded p-4">
                    <div class="solution-card-icon red-icon d-inline-flex align-items-center justify-content-center rounded text-danger mb-3" style="font-size: 24px;">
                        <i class="fas fa-shield-virus"></i>
                    </div>
                    <h3 class="solution-card-title h5 font-weight-bold mb-2">Hazardous Environments Requiring Flame-Proof Lift Systems</h3>
                    <p class="small text-muted m-0" style="line-height: 1.6;">
                        Custom flame-proof and explosion-protected electrical components and hydraulic safety valves for chemical and pharmaceutical plants.
                    </p>
                </div>
            </div>
        </div>
        @include('partials.mobile_scroll_controls')
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="p-4 rounded text-center bg-white border shadow-sm">
                    <p class="mb-0 text-dark font-weight-bold" style="font-size: 16px;">
                        <i class="fas fa-check-circle text-success mr-2"></i> Our solutions are engineered to minimize operating costs, maximize safety, and deliver long-term reliability without compromising on speed or structural integrity.
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection
