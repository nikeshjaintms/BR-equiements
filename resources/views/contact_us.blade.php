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
                        
                        <div id="contact_ajax_alert"></div>
                        @include('flash_data')

                        <form action="{{ route('send_email') }}" method="post" id="contactInquiryForm" class="mt-3" novalidate>
                            @csrf
                            <!-- Honeypot anti-spam protection -->
                            <div style="display:none;" aria-hidden="true">
                                <input type="text" name="website_hp" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="form-row">
                                <div class="col-md-6 form-group mb-3">
                                    <label for="contact_name" class="contact-form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" id="contact_name" name="name" class="contact-input @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Enter your full name" minlength="2" maxlength="100" required autocomplete="name">
                                    <div class="invalid-feedback text-danger small mt-1" id="name_error_client" style="display: none;"></div>
                                    @error('name')
                                        <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label for="contact_email" class="contact-form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" id="contact_email" name="email" class="contact-input @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="name@company.com" maxlength="150" required autocomplete="email">
                                    <div class="invalid-feedback text-danger small mt-1" id="email_error_client" style="display: none;"></div>
                                    @error('email')
                                        <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-md-6 form-group mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="contact_phone" class="contact-form-label mb-0">Mobile No.</label>
                                        <span class="text-muted small" style="font-size: 11px;">Optional (10-digit Indian Mobile)</span>
                                    </div>
                                    <div class="position-relative">
                                        <input type="tel" id="contact_phone" name="phone" class="contact-input @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="+91 98790 28266 / 9879028266" maxlength="16" autocomplete="tel" inputmode="tel">
                                        <span id="phone_status_icon" class="position-absolute" style="right: 12px; top: 50%; transform: translateY(-50%); pointer-events: none; font-size: 13px; display: none;"></span>
                                    </div>
                                    <div class="invalid-feedback text-danger small mt-1" id="phone_error_client" style="display: none;"></div>
                                    @error('phone')
                                        <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label for="contact_subject" class="contact-form-label">Requirement / Lift Type</label>
                                    <input type="text" id="contact_subject" name="subject" class="contact-input @error('subject') is-invalid @enderror" value="{{ old('subject') }}" placeholder="e.g. 2 Ton Hydraulic Goods Lift" maxlength="150">
                                    @error('subject')
                                        <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="contact_msg" class="contact-form-label mb-0">Project & Lift Specifications <span class="text-danger">*</span></label>
                                    <span id="msg_counter" class="text-muted small" style="font-size: 11px;">Min 10 characters</span>
                                </div>
                                <textarea id="contact_msg" name="msg" class="contact-input contact-textarea @error('msg') is-invalid @enderror" placeholder="Please mention capacity (e.g. 1000 kg), platform size, travel height, number of stops/floors, or site location..." rows="4" minlength="10" maxlength="3000" required>{{ old('msg') }}</textarea>
                                <div class="invalid-feedback text-danger small mt-1" id="msg_error_client" style="display: none;"></div>
                                @error('msg')
                                    <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit button bar with properly proportioned button -->
                            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between pt-2">
                                <button type="submit" id="contactSubmitBtn" class="contact-submit-btn">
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

                                <a href="https://www.google.com/maps/place/B+R+Equipments+Pvt+Ltd/@22.9347479,72.5581399,21z/data=!4m12!1m5!3m4!2zMjLCsDU2JzA0LjYiTiA3MsKwMzMnMjkuNyJF!8m2!3d22.9346111!4d72.55825!3m5!1s0x395e8fa55de08599:0x8c574f6287b028eb!8m2!3d22.9347741!4d72.5581557!16s%2Fg%2F11c4868mg4" target="_blank" rel="noopener noreferrer" class="d-inline-flex align-items-center mt-1 text-danger font-weight-bold small text-decoration-none">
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
        {{-- <div class="row mt-4 pt-3">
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
        </div> --}}
<div class="row mt-4 pt-3">
    <div class="col-12">
        <div class="contact-map-card p-2">

            <div class="d-flex align-items-center justify-content-between p-2 px-3 border-bottom mb-2">
                <div class="font-weight-bold small"
                     style="color: var(--text-heading, #182c5b);">

                    <i class="fas fa-map-marked-alt text-danger mr-1"></i>
                    Works & Manufacturing Plant Location (Ahmedabad, Gujarat)

                </div>

                <a href="https://www.google.com/maps/place/B+R+Equipments+Pvt+Ltd/@22.9347479,72.5581399,21z/data=!4m12!1m5!3m4!2zMjLCsDU2JzA0LjYiTiA3MsKwMzMnMjkuNyJF!8m2!3d22.9346111!4d72.55825!3m5!1s0x395e8fa55de08599:0x8c574f6287b028eb!8m2!3d22.9347741!4d72.5581557!16s%2Fg%2F11c4868mg4"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="text-danger small font-weight-bold text-decoration-none">

                    <i class="fas fa-external-link-alt mr-1"></i>
                    Open in Google Maps

                </a>
            </div>

            <iframe
                src="https://www.google.com/maps?q=B%20R%20Equipments%20Pvt%20Ltd%2C%20Ahmedabad%2C%20Gujarat&output=embed"
                class="w-100 rounded"
                style="height: 380px; border: 0;"
                allowfullscreen
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>

        </div>
    </div>
</div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactInquiryForm');
    if (!form) return;

    const nameInput = document.getElementById('contact_name');
    const emailInput = document.getElementById('contact_email');
    const phoneInput = document.getElementById('contact_phone');
    const subjectInput = document.getElementById('contact_subject');
    const msgInput = document.getElementById('contact_msg');
    const submitBtn = document.getElementById('contactSubmitBtn');
    const ajaxAlert = document.getElementById('contact_ajax_alert');

    const phoneIcon = document.getElementById('phone_status_icon');
    const phoneError = document.getElementById('phone_error_client');
    const nameError = document.getElementById('name_error_client');
    const emailError = document.getElementById('email_error_client');
    const msgError = document.getElementById('msg_error_client');
    const msgCounter = document.getElementById('msg_counter');

    // Phone validation helper (optional field: valid when empty, validated if entered)
    function validatePhoneValue(val) {
        if (!val || val.trim() === '') {
            return { valid: true, msg: '' };
        }
        const clean = val.replace(/[\s\-\(\)]/g, '');
        if (clean.length > 13) {
            return { valid: false, msg: 'Mobile number cannot exceed 10 digits (or 13 with +91).' };
        }
        const regex = /^(?:(?:\+?91)|0)?[6-9]\d{9}$/;
        if (!regex.test(clean)) {
            if (/^[0-5]/.test(clean.replace(/^(\+?91|0)/, ''))) {
                return { valid: false, msg: 'Mobile number must start with 6, 7, 8, or 9.' };
            }
            return { valid: false, msg: 'Please enter a valid 10-digit mobile number (e.g. 98790 28266).' };
        }
        return { valid: true, msg: '' };
    }

    // Live phone input sanitization & validation
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            let raw = this.value;
            let filtered = raw.replace(/[^0-9+\s\-]/g, '');
            if (filtered.indexOf('+') > 0) {
                filtered = filtered.charAt(0) + filtered.slice(1).replace(/\+/g, '');
            }
            if (filtered.length > 16) {
                filtered = filtered.substring(0, 16);
            }
            if (raw !== filtered) {
                this.value = filtered;
            }

            if (this.value.trim().length > 0) {
                const res = validatePhoneValue(this.value);
                if (res.valid) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                    if (phoneIcon) {
                        phoneIcon.style.display = 'block';
                        phoneIcon.innerHTML = '<i class="fas fa-check-circle text-success"></i>';
                    }
                    if (phoneError) {
                        phoneError.style.display = 'none';
                        phoneError.textContent = '';
                    }
                } else {
                    if (this.value.replace(/[\s\-\(\)+]/g, '').length >= 10) {
                        this.classList.remove('is-valid');
                        this.classList.add('is-invalid');
                        if (phoneIcon) {
                            phoneIcon.style.display = 'block';
                            phoneIcon.innerHTML = '<i class="fas fa-times-circle text-danger"></i>';
                        }
                        if (phoneError) {
                            phoneError.style.display = 'block';
                            phoneError.textContent = res.msg;
                        }
                    } else {
                        this.classList.remove('is-valid', 'is-invalid');
                        if (phoneIcon) phoneIcon.style.display = 'none';
                        if (phoneError) phoneError.style.display = 'none';
                    }
                }
            } else {
                this.classList.remove('is-valid', 'is-invalid');
                if (phoneIcon) phoneIcon.style.display = 'none';
                if (phoneError) phoneError.style.display = 'none';
            }
        });
    }

    // Name input validation
    if (nameInput) {
        nameInput.addEventListener('input', function() {
            let raw = this.value;
            let filtered = raw.replace(/[^a-zA-Z\s\.\'-]/g, '');
            if (raw !== filtered) {
                this.value = filtered;
            }
            if (this.value.trim().length >= 2) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                if (nameError) nameError.style.display = 'none';
            } else {
                this.classList.remove('is-valid');
            }
        });
    }

    // Email validation
    if (emailInput) {
        emailInput.addEventListener('input', function() {
            const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            if (emailRegex.test(this.value.trim())) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                if (emailError) emailError.style.display = 'none';
            } else {
                this.classList.remove('is-valid');
            }
        });
    }

    // Message length counter
    if (msgInput && msgCounter) {
        msgInput.addEventListener('input', function() {
            const len = this.value.trim().length;
            if (len < 10) {
                msgCounter.textContent = (10 - len) + ' more chars needed';
                msgCounter.className = 'text-danger small';
                this.classList.remove('is-valid');
            } else {
                msgCounter.textContent = len + ' characters';
                msgCounter.className = 'text-success small';
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                if (msgError) msgError.style.display = 'none';
            }
        });
    }

    // AJAX API Form Submission Handler
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Clear previous alert
        if (ajaxAlert) ajaxAlert.innerHTML = '';

        let hasError = false;
        let firstInvalid = null;

        // 1. Validate Name
        if (nameInput) {
            const nameVal = nameInput.value.trim();
            if (!nameVal || nameVal.length < 2) {
                nameInput.classList.add('is-invalid');
                if (nameError) {
                    nameError.textContent = 'Please enter your full name (at least 2 characters).';
                    nameError.style.display = 'block';
                }
                hasError = true;
                if (!firstInvalid) firstInvalid = nameInput;
            }
        }

        // 2. Validate Email
        if (emailInput) {
            const emailVal = emailInput.value.trim();
            const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            if (!emailVal || !emailRegex.test(emailVal)) {
                emailInput.classList.add('is-invalid');
                if (emailError) {
                    emailError.textContent = 'Please enter a valid email address (e.g. name@company.com).';
                    emailError.style.display = 'block';
                }
                hasError = true;
                if (!firstInvalid) firstInvalid = emailInput;
            }
        }

        // 3. Validate Phone (optional)
        if (phoneInput) {
            const phoneRes = validatePhoneValue(phoneInput.value);
            if (!phoneRes.valid) {
                phoneInput.classList.add('is-invalid');
                phoneInput.classList.remove('is-valid');
                if (phoneIcon) {
                    phoneIcon.style.display = 'block';
                    phoneIcon.innerHTML = '<i class="fas fa-times-circle text-danger"></i>';
                }
                if (phoneError) {
                    phoneError.textContent = phoneRes.msg;
                    phoneError.style.display = 'block';
                }
                hasError = true;
                if (!firstInvalid) firstInvalid = phoneInput;
            } else if (!phoneInput.value || phoneInput.value.trim() === '') {
                phoneInput.classList.remove('is-invalid', 'is-valid');
                if (phoneIcon) phoneIcon.style.display = 'none';
                if (phoneError) {
                    phoneError.textContent = '';
                    phoneError.style.display = 'none';
                }
            }
        }

        // 4. Validate Message
        if (msgInput) {
            const msgVal = msgInput.value.trim();
            if (!msgVal || msgVal.length < 10) {
                msgInput.classList.add('is-invalid');
                if (msgError) {
                    msgError.textContent = 'Please enter your project specifications (at least 10 characters).';
                    msgError.style.display = 'block';
                }
                hasError = true;
                if (!firstInvalid) firstInvalid = msgInput;
            }
        }

        if (hasError) {
            if (firstInvalid) firstInvalid.focus();
            return false;
        }

        // Loading state
        const originalBtnHtml = submitBtn ? submitBtn.innerHTML : 'Send Inquiry';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Sending Inquiry...';
        }

        // Perform AJAX API POST request
        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function(res) {
            return res.json().then(function(data) {
                return { status: res.status, ok: res.ok, data: data };
            });
        })
        .then(function(result) {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            }

            if (result.ok && result.data.success && result.data.mail_sent !== false) {
                // Success alert
                if (ajaxAlert) {
                    ajaxAlert.innerHTML = `
                        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center justify-content-between p-3 mb-3" role="alert" style="border-radius: 8px; border-left: 4px solid #16a34a;">
                            <div>
                                <i class="fas fa-check-circle mr-2 text-success font-size-16"></i> <strong>Success:</strong> ${result.data.message}
                            </div>
                            <button type="button" class="close position-relative p-0" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close" style="background: none; border: none; font-size: 1.5rem; line-height: 1; cursor: pointer;">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    `;
                    ajaxAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }

                // Reset form inputs & validation classes
                form.reset();
                [nameInput, emailInput, phoneInput, subjectInput, msgInput].forEach(function(el) {
                    if (el) el.classList.remove('is-valid', 'is-invalid');
                });
                if (phoneIcon) phoneIcon.style.display = 'none';
                if (msgCounter) {
                    msgCounter.textContent = 'Min 10 characters';
                    msgCounter.className = 'text-muted small';
                }
            } else {
                // Server validation or logical error
                let errMsg = result.data.message || 'An error occurred while submitting your message.';
                if (result.data.errors) {
                    // Highlight individual error fields
                    Object.keys(result.data.errors).forEach(function(field) {
                        const inputEl = document.getElementById('contact_' + field);
                        const errEl = document.getElementById(field + '_error_client');
                        if (inputEl) inputEl.classList.add('is-invalid');
                        if (errEl) {
                            errEl.textContent = result.data.errors[field][0];
                            errEl.style.display = 'block';
                        }
                    });
                }

                if (ajaxAlert) {
                    ajaxAlert.innerHTML = `
                        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center justify-content-between p-3 mb-3" role="alert" style="border-radius: 8px; border-left: 4px solid #dc2626;">
                            <div>
                                <i class="fas fa-exclamation-circle mr-2 text-danger"></i> <strong>Error:</strong> ${errMsg}
                            </div>
                            <button type="button" class="close position-relative p-0" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close" style="background: none; border: none; font-size: 1.5rem; line-height: 1; cursor: pointer;">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    `;
                }
            }
        })
        .catch(function(err) {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            }
            if (ajaxAlert) {
                ajaxAlert.innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center justify-content-between p-3 mb-3" role="alert" style="border-radius: 8px; border-left: 4px solid #dc2626;">
                        <div>
                            <i class="fas fa-exclamation-triangle mr-2 text-danger"></i> <strong>Notice:</strong> Unable to connect to the server. Please check your internet connection or call our hotline: +91 98790 28266.
                        </div>
                        <button type="button" class="close position-relative p-0" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close" style="background: none; border: none; font-size: 1.5rem; line-height: 1; cursor: pointer;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                `;
            }
        });
    });
});
</script>

@endsection
