    <!-- footer -->
    <footer class="industrial-footer position-relative overflow-hidden">
        
        <!-- Top Industrial Strip -->
        <div class="footer-top-strip py-4">
            <div class="container-fluid px-xl-5 px-lg-4 px-3" style="max-width: 1720px;">
                <div class="row align-items-center">
                    <div class="col-lg-7 mb-3 mb-lg-0">
                        <div class="d-flex align-items-center gap-3">
                            <span class="header-top-badge"><i class="fas fa-industry mr-1"></i> SINCE 1994</span>
                            <h4 class="h4 font-weight-bold text-white text-uppercase m-0" style="letter-spacing: 0.5px;">
                                India’s Foremost <span class="text-danger">Industrial Hydraulic Goods Lift</span> Manufacturer
                            </h4>
                        </div>
                    </div>
                    <div class="col-lg-5 text-lg-right">
                        <a href="{{ route('contact_us') }}" class="btn-industrial-primary mb-2">
                            Request Proposal <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Footer Columns -->
        <div class="footer-main py-5">
            <div class="container-fluid px-xl-5 px-lg-4 px-3" style="max-width: 1720px;">
                <div class="row">
                    
                    <!-- 1. Brand & Credentials -->
                    <div class="col-xl-4 col-lg-4 col-md-6 mb-4 mb-lg-0 pr-xl-4">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('img/logo/white-logo.png') }}" class="footer-brand-logo mb-3" alt="VERTIS B. R. Equipments Logo">
                        </a>
                        <p class="footer-about-text mb-4">
                            <strong>B. R. EQUIPMENTS PVT. LTD.® (VERTIS)</strong> is India’s premier manufacturer specializing in heavy-duty industrial hydraulic goods lifts, flame-proof vertical handling systems, and customized industrial material elevators with complete in-house fabrication since 1994.
                        </p>
                        {{-- <div class="d-flex align-items-center flex-wrap">
                            <a href="{{ asset('img/vertis_flyer_one.pdf') }}" target="_blank" class="footer-btn-flyer">
                                <i class="fas fa-file-pdf"></i> Download Technical Flyer
                            </a>
                        </div> --}}
                    </div>

                    <!-- 2. Products & Systems -->
                    <div class="col-xl-3 col-lg-3 col-md-6 mb-4 mb-lg-0">
                        <h4 class="footer-heading">Lift Systems</h4>
                        <ul class="list-unstyled p-0 m-0">
                            @if(isset($products) && count($products) > 0)
                                @foreach($products as $prod)
                                    <li class="footer-link-item mb-2"><a href="{{ route('product', ['products' => $prod->slug]) }}" class="d-inline-flex align-items-center"><i class="fas fa-chevron-right mr-2"></i> {{ $prod->product_name }}</a></li>
                                @endforeach
                            @else
                                <li class="footer-link-item mb-2"><a href="{{ route('product', ['products' => 'hydraulic-goods-lift']) }}" class="d-inline-flex align-items-center"><i class="fas fa-chevron-right mr-2"></i> Hydraulic Goods Lift</a></li>
                            @endif
                            <li class="footer-link-item mb-2"><a href="{{ route('about_us') }}" class="d-inline-flex align-items-center"><i class="fas fa-chevron-right mr-2"></i> In-House Manufacturing</a></li>
                        </ul>
                    </div>

                    <!-- 3. Industry Sectors -->
                    <div class="col-xl-2 col-lg-2 col-md-6 mb-4 mb-lg-0">
                        <h4 class="footer-heading">Industry Sectors</h4>
                        <ul class="list-unstyled p-0 m-0">
                            @if(isset($clientCategories) && count($clientCategories) > 0)
                                @foreach($clientCategories->take(6) as $cat)
                                    <li class="footer-link-item mb-2"><a href="{{ route('our_clients', ['slug' => $cat->slug]) }}" class="d-inline-flex align-items-center"><i class="fas fa-chevron-right mr-2"></i> {{ $cat->category_name }}</a></li>
                                @endforeach
                            @else
                                <li class="footer-link-item mb-2"><a href="{{ url('/our_clients/pharma-sector') }}" class="d-inline-flex align-items-center"><i class="fas fa-chevron-right mr-2"></i> Pharma Sector</a></li>
                            @endif
                            <li class="footer-link-item mb-2"><a href="{{ route('image_gallery') }}" class="d-inline-flex align-items-center"><i class="fas fa-chevron-right mr-2"></i> Installation Gallery</a></li>
                            <li class="footer-link-item mb-2"><a href="{{ route('blogs') }}" class="d-inline-flex align-items-center"><i class="fas fa-chevron-right mr-2"></i> Technical Articles</a></li>
                        </ul>
                    </div>

                    <!-- 4. Factory Works & Contact -->
                    <div class="col-xl-3 col-lg-3 col-md-6">
                        <h4 class="footer-heading">Factory Works</h4>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="footer-contact-icon d-flex align-items-center justify-content-center rounded flex-shrink-0 mr-3 mt-1">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="footer-contact-info small text-muted">
                                <a href="https://www.google.com/maps/place/B+R+Equipments+Pvt+Ltd/@22.9347479,72.5581399,21z/data=!4m12!1m5!3m4!2zMjLCsDU2JzA0LjYiTiA3MsKwMzMnMjkuNyJF!8m2!3d22.9346111!4d72.55825!3m5!1s0x395e8fa55de08599:0x8c574f6287b028eb!8m2!3d22.9347741!4d72.5581557!16s%2Fg%2F11c4868mg4?hl=en&entry=ttu&g_ep=EgoyMDI2MDkxMy4wIKXMDSoASAFQAw%3D%3D" target="_blank">
                                   138 devraj industrial park pilaj pirana road piplaj vil. Lambha, Ta Daskroi Ahmedabad  382405
                                </a>
                            </div>
                        </div>

                        <div class="d-flex align-items-start mb-3">
                            <div class="footer-contact-icon d-flex align-items-center justify-content-center rounded flex-shrink-0 mr-3 mt-1">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="footer-contact-info small text-muted">
                                <div><a href="tel:9879028266">+91 98790 28266</a></div>
                                <div><a href="tel:9879928582">+91 98799 28582</a></div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start mb-3">
                            <div class="footer-contact-icon d-flex align-items-center justify-content-center rounded flex-shrink-0 mr-3 mt-1">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="footer-contact-info small text-muted">
                                <a href="mailto:info@brequipments.com">info@brequipments.com</a>
                            </div>
                        </div>

                        {{-- <div class="footer-qr-widget d-inline-flex align-items-center bg-white rounded p-2 mt-2">
                            <img src="{{ asset('img/scanner.png') }}" class="footer-qr-img mr-3" alt="Direct Technical Card QR">
                            <div class="d-flex flex-column justify-content-center">
                                <span class="font-weight-bold text-dark text-uppercase small" style="letter-spacing: 0.5px; line-height: 1.2;">Scan to Save</span>
                                <span class="text-muted small" style="line-height: 1.3;">Direct Technical Card</span>
                            </div>
                        </div> --}}

                    </div>

                </div>
            </div>
        </div>

        <!-- Bottom Copyright Bar -->
        <div class="footer-bottom-bar py-3">
            <div class="container-fluid px-xl-5 px-lg-4 px-3" style="max-width: 1720px;">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-left mb-2 mb-md-0">
                        © {{ date('Y') }} <strong>B. R. EQUIPMENTS PVT. LTD.®</strong> (VERTIS). All rights reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-right">
                        <span>Designed & Developed By 
                            <a href="https://www.techomaxsolution.com/index.php" target="_blank" class="font-weight-bold">Techomax Solution</a>.
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- footer-end -->

    <div class="floating_btn">
        <a target="_blank" href="https://wa.me/+919879028266" class="text-decoration-none">
          <div class="contact_icon rounded-circle d-flex align-items-center justify-content-center">
            <img src="{{ asset('img/whatsapp.svg') }}" alt="WhatsApp" style="width: 32px; height: 32px;">
          </div>
        </a>
    </div>