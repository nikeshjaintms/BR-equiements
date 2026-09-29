<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>VERTIS Admin Portal — B. R. Equipments Pvt. Ltd.</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="VERTIS Industrial Hydraulic Goods Lift CMS Login" name="description" />
    
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('img/logo/vertis_logo.png') }}">

    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Bootstrap Css -->
    <link href="{{ asset('admin_assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Custom Admin Styles -->
    <link href="{{ asset('admin_assets/css/admin-custom.css') }}" rel="stylesheet" type="text/css" />
</head>

<body class="login-body-page">

    <div class="login-master-card">
        <div class="row g-0">
            
            <!-- Left Brand & Information -->
            <div class="col-lg-5 login-info-side d-none d-lg-flex">
                <div>
                    <span style="font-size: 11px; font-weight: 800; background: rgba(200,25,18,0.3); color: #fca5a5; padding: 4px 12px; border-radius: 4px; text-transform: uppercase; letter-spacing: 1px; border: 1px solid rgba(200,25,18,0.4);">
                        ESTD. 1994 • OEM CONTROL
                    </span>
                    <h2 style="font-size: 28px; font-weight: 800; color: #ffffff; margin: 16px 0 12px 0; line-height: 1.2;">
                        VERTIS™ Industrial Lift Management
                    </h2>
                    <p style="color: #cbd5e1; font-size: 14px; line-height: 1.6; margin-bottom: 30px;">
                        Authorized portal for managing enterprise hydraulic lift product catalogs, technical specifications, and industrial client portfolios.
                    </p>

                    <div>
                        <div class="feature-pill">
                            <i class="bx bx-shield-quarter"></i>
                            <span>Protected Authentication System</span>
                        </div>
                        <div class="feature-pill">
                            <i class="bx bx-package"></i>
                            <span>Catalog & Specifications Control</span>
                        </div>
                        <div class="feature-pill">
                            <i class="bx bx-photo-album"></i>
                            <span>Real Project Installation Showcase</span>
                        </div>
                    </div>
                </div>

                <div style="font-size: 12px; color: #94a3b8; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 16px;">
                    © {{ date('Y') }} <strong>B. R. Equipments Pvt. Ltd.®</strong> (VERTIS). All rights reserved.
                </div>
            </div>

            <!-- Right Login Form -->
            <div class="col-lg-7 login-form-side">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('img/logo/vertis_logo_new.png') }}" alt="VERTIS Logo" class="login-logo">
                </a>

                <h3 class="login-title">Administrator Login</h3>
                <p class="login-sub">Enter your credentials to access the management dashboard.</p>

                @include('flash_data')

                <form action="{{ route('authenticate') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="username" class="form-label" style="font-weight: 700; font-size: 13.5px; color: #1e293b;">Username / Account</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bx bx-user"></i></span>
                            <input name="username" id="username" type="text" class="form-control form-control-custom" placeholder="Enter username" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label" style="font-weight: 700; font-size: 13.5px; color: #1e293b;">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bx bx-lock-alt"></i></span>
                            <input name="password" id="password" type="password" class="form-control form-control-custom" autocomplete="off" placeholder="Enter password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-login-submit">
                        <i class="bx bx-log-in me-1"></i> Sign In to Dashboard
                    </button>
                </form>

                <div class="mt-4 pt-2 text-center text-muted" style="font-size: 12.5px;">
                    <a href="{{ route('home') }}" style="color: #64748b; text-decoration: none; font-weight: 600;">
                        <i class="bx bx-arrow-back me-1"></i> Return to Main Website
                    </a>
                </div>
            </div>

        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script src="{{ asset('admin_assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admin_assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
