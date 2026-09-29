@extends('layouts.layout')

@section('meta_title', isset($seo) && !empty($seo->meta_title) ? $seo->meta_title : 'Contact B. R. Equipments Pvt Ltd | Get Lift Quotation & Support')
@section('meta_description', isset($seo) && !empty($seo->meta_description) ? $seo->meta_description : 'Get in touch with B.R. Equipments Pvt Ltd for custom industrial hydraulic goods lifts, technical consultations, price quotations, and factory visits in Ahmedabad.')

@section('content')

<!-- =========================================================
     1. HERO BANNER
     ========================================================= -->
<section class="contact-hero-banner position-relative py-5 overflow-hidden">
    <div class="contact-gear-watermark"></div>
    <div class="container-fluid px-xl-5 px-lg-4 px-3">
        <div class="row align-items-center">
            <div class="col-lg-10">
                <span class="contact-hero-badge d-inline-flex align-items-center py-1 px-3 rounded text-uppercase font-weight-bold small mb-3">
                    <i class="fas fa-headset mr-2"></i> DIRECT FACTORY INQUIRIES & SUPPORT
                </span>
                <h1 class="contact-hero-title font-weight-bold text-white mb-2">
                    Contact B. R. Equipments Pvt Ltd
                </h1>
                <div class="contact-hero-subtitle mb-3">
                    Consult with our senior lift engineers, request customized quotes, or visit our manufacturing facility in Ahmedabad.
                </div>
                <div class="contact-breadcrumb-nav d-flex align-items-center small">
                    <a href="{{ route('home') }}" class="text-decoration-none"><i class="fas fa-home mr-1"></i> Home</a>
                    <span class="mx-2 text-white-50">/</span>
                    <span class="text-white font-weight-bold">Contact Us</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     3. MAIN INQUIRY FORM & DETAILED CONTACT INFO
     ========================================================= -->
<section class="py-5" style="background: var(--bg-page, #ffffff);">
    <div class="container-fluid px-xl-5 px-lg-4 px-3">
        <div class="row">
            
            <!-- Left Column: Inquiry Form -->
            <div class="col-lg-7 mb-4 mb-lg-0">
                <div class="contact-form-card p-4 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                            <div>
                                <h2 class="font-weight-bold mb-1" style="color: var(--text-heading, #182c5b); font-size: 1.45rem;">
                                    Send Us a Message
                                </h2>
                               
                            </div>
                            <span class="d-none d-sm-inline-flex badge badge-light text-muted border px-2 py-1 small">
                                <i class="fas fa-bolt text-warning mr-1"></i> Quick Response
                            </span>
                        </div>
                        
                        @include('flash_data')

                        <form action="{{ route('send_email') }}" method="post" class="mt-3">
                            @csrf
                            <div class="form-row">
                                <div class="col-md-6 form-group mb-3">
                                    <label class="contact-form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="contact-input @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Enter your full name" required>
                                    @error('name')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label class="contact-form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="contact-input @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="name@company.com" required>
                                    @error('email')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-md-6 form-group mb-3">
                                    <label class="contact-form-label">Mobile No. <span class="text-danger">*</span></label>
                                    <input type="text" name="phone" class="contact-input @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="+91 XXXXX XXXXX" required>
                                    @error('phone')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label class="contact-form-label">Requirement / Lift Type</label>
                                    <input type="text" name="subject" class="contact-input @error('subject') is-invalid @enderror" value="{{ old('subject') }}" placeholder="e.g. 2 Ton Hydraulic Goods Lift">
                                    @error('subject')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label class="contact-form-label">Project & Lift Specifications <span class="text-danger">*</span></label>
                                <textarea name="msg" class="contact-input contact-textarea @error('msg') is-invalid @enderror" placeholder="Please mention capacity (e.g. 1000 kg), platform size, travel height, number of stops/floors, or site location..." rows="4" required>{{ old('msg') }}</textarea>
                                @error('msg')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit button bar with properly proportioned button -->
                            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between pt-2">
                                <button type="submit" class="contact-submit-btn">
                                    <i class="fas fa-paper-plane mr-2"></i> Send Inquiry
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column: Direct Info & Social QR Cards -->
            <div class="col-lg-5">
                <div class="d-flex flex-column h-100 justify-content-between">
                    
                    <!-- Direct Contact Card -->
                    <div class="contact-side-card mb-4">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                            <h3 class="font-weight-bold m-0" style="color: var(--text-heading, #182c5b); font-size: 1.15rem;">
                                Direct Contact Details
                            </h3>
                            <span class="badge badge-danger px-2 py-1 text-uppercase font-weight-bold" style="background: rgba(200, 25, 18, 0.1); color: #c81912; font-size: 10px;">
                                OEM Head Office
                            </span>
                        </div>

                        <!-- Phone -->
                        <div class="contact-item-box mb-2">
                            <div class="contact-item-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <div class="text-muted small font-weight-bold text-uppercase" style="font-size: 11px;">Sales & Inquiries</div>
                                <div class="font-weight-bold" style="font-size: 14px;">
                                    <a href="tel:9879028266" class="text-decoration-none text-reset hover-red">+91 98790 28266</a> &bull; 
                                    <a href="tel:9879928582" class="text-decoration-none text-reset hover-red">+91 98799 28582</a>
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="contact-item-box mb-2">
                            <div class="contact-item-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <div class="text-muted small font-weight-bold text-uppercase" style="font-size: 11px;">Direct Email</div>
                                <div class="font-weight-bold" style="font-size: 14px;">
                                    <a href="mailto:info@brequipments.com" class="text-decoration-none text-reset hover-red">info@brequipments.com</a>
                                </div>
                            </div>
                        </div>

                        <!-- Works Address -->
                        <div class="contact-item-box">
                            <div class="contact-item-icon">
                                <i class="fas fa-industry"></i>
                            </div>
                            <div>
                                <div class="text-muted small font-weight-bold text-uppercase" style="font-size: 11px;">Works & Factory</div>
                                <div class="small font-weight-bold" style="line-height: 1.5; font-size: 13px; color: var(--text-main, #334155);">
                                    138 Devraj Industrial Park, Piplaj, Pirana Road, Piplaj, Lambha, Ta. Daskroi, Ahmedabad - 382405, Gujarat, India.
                                </div>
                                <a href="https://maps.google.com/?q=22.934613,72.555673" target="_blank" rel="noopener noreferrer" class="d-inline-flex align-items-center mt-1 text-danger font-weight-bold small text-decoration-none">
                                    <i class="fas fa-directions mr-1"></i> Get Driving Directions
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media Connect & QR Code Box -->
                    <div class="contact-side-card">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                            <h3 class="font-weight-bold m-0" style="color: var(--text-heading, #182c5b); font-size: 1.15rem;">
                                <i class="fas fa-qrcode mr-2 text-danger"></i> Connect on Social Media
                            </h3>
                            <span class="badge badge-light text-muted border px-2 py-1 font-weight-normal" style="font-size: 11px;">Scan QR / Tap</span>
                        </div>

                        <div class="row">
                            <!-- Instagram QR -->
                            <div class="col-6 pr-2">
                                <a href="https://www.instagram.com/brequipmentspvtltd/" target="_blank" rel="noopener noreferrer" class="contact-qr-link">
                                    <div class="d-flex align-items-center justify-content-center mb-1 text-danger font-weight-bold small">
                                        <i class="fab fa-instagram mr-1.5" style="font-size: 16px;"></i> Instagram
                                    </div>
                                    <div class="contact-qr-img-wrapper my-1">
                                        <img src="{{ asset('img/qr-instagram.png') }}" alt="Instagram QR" class="img-fluid rounded" style="display: block; width: 100%;">
                                    </div>
                                    <div class="text-muted small text-truncate mt-1" style="font-size: 11px; font-weight: 600;">@brequipmentspvtltd</div>
                                </a>
                            </div>

                            <!-- Facebook QR -->
                            <div class="col-6 pl-2">
                                <a href="https://www.facebook.com/people/B-R-Equipments-Pvt-Ltd/61579208000727/" target="_blank" rel="noopener noreferrer" class="contact-qr-link">
                                    <div class="d-flex align-items-center justify-content-center mb-1 text-primary font-weight-bold small">
                                        <i class="fab fa-facebook-f mr-1.5" style="font-size: 15px;"></i> Facebook
                                    </div>
                                    <div class="contact-qr-img-wrapper my-1">
                                        <img src="{{ asset('img/qr-facebook.png') }}" alt="Facebook QR" class="img-fluid rounded" style="display: block; width: 100%;">
                                    </div>
                                    <div class="text-muted small text-truncate mt-1" style="font-size: 11px; font-weight: 600;">B R Equipments</div>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- =========================================================
             4. GOOGLE MAP SECTION
             ========================================================= -->
        <div class="row mt-4 pt-3">
            <div class="col-12">
                <div class="contact-map-card p-2">
                    <div class="d-flex align-items-center justify-content-between p-2 px-3 border-bottom mb-2">
                        <div class="font-weight-bold small" style="color: var(--text-heading, #182c5b);">
                            <i class="fas fa-map-marked-alt text-danger mr-1.5"></i> Works & Manufacturing Plant Location (Ahmedabad, Gujarat)
                        </div>
                        <a href="https://maps.google.com/?q=22.934613,72.555673" target="_blank" rel="noopener noreferrer" class="text-danger small font-weight-bold text-decoration-none">
                            <i class="fas fa-external-link-alt mr-1"></i> Open in Google Maps
                        </a>
                    </div>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3674.423824166584!2d72.55567307531115!3d22.93461337923563!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjLCsDU2JzA0LjYiTiA3MsKwMzMnMjkuNyJF!5e0!3m2!1sen!2sin!4v1698922869887!5m2!1sen!2sin" class="w-100 rounded" style="height: 380px; border: 0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection
