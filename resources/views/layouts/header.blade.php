<!-- header -->
<header class="header-area">
    <!-- Top info bar (desktop only) -->
    <div class="header-top-bar d-none d-lg-block">
        <div class="container-fluid px-3 px-lg-5">
            <div class="d-flex align-items-center justify-content-between flex-nowrap w-100">
                <!-- Left Hotline -->
               

                <!-- Center Tagline Details -->
                <div class="d-flex align-items-center justify-content-center flex-nowrap flex-grow-1 header-top-center px-2" style="gap: 10px;">
                    <span class="header-top-badge flex-shrink-0">
                        <i class="fas fa-check-circle mr-1"></i> SINCE 1994
                    </span>
                    <span class="header-top-tagline text-truncate">
                        100% IN-HOUSE INDUSTRIAL HYDRAULIC GOODS LIFT MANUFACTURERS
                    </span>
                </div>

                <!-- Right Hotline -->
                 <div class="d-flex align-items-center flex-nowrap header-top-left" style="min-width: 140px;">
                    <a href="tel:9879028266" class="top-phone-link d-inline-flex align-items-center">
                        <span class="header-phone-icon-wrap mr-2">
                            <i class="fas fa-phone"></i>
                        </span>
                        <span>+91 98790 28266,  +91 98799 28582</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Sticky Bootstrap Navbar -->
    <div id="header-sticky" class="menu-area">
        <div class="container-fluid px-3 px-lg-5">
            <nav class="navbar navbar-expand-lg p-0">
                <!-- Top Brand + Action Toggle Bar (always 1 row) -->
                <div class="d-flex align-items-center justify-content-between flex-nowrap navbar-header-bar">
                    <!-- Brand / Logo -->
                    <a class="navbar-brand brand-container m-0" href="{{ route('home') }}">
                        <img src="{{ asset('img/logo/vertis_logo_new.png') }}" alt="VERTIS Logo" class="brand-logo-light">
                        <img src="{{ asset('img/logo/white-logo.png') }}" alt="VERTIS Logo" class="brand-logo-dark">
                        <div class="brand-meta">
                            <span class="brand-meta-title">B. R. Equipments Pvt. Ltd.®</span>
                            <span class="brand-meta-sub">Industrial Hydraulic Goods Lifts</span>
                            <span class="brand-meta-since">SINCE 1994</span>
                        </div>
                    </a>

                    <!-- Mobile Header Right Actions (Theme Switcher + Mobile Toggler) -->
                    <div class="d-flex d-lg-none align-items-center flex-shrink-0 ml-auto navbar-right-actions">
                        <!-- Theme Switcher -->
                        <div class="theme-toggle-wrap mr-2">
                            <button type="button" class="theme-toggle-btn" id="themeToggleBtnMobile" onclick="toggleTheme()" aria-label="Toggle Light/Dark Theme" title="Toggle Light/Dark Theme">
                                <span class="theme-icon-box">
                                    <!-- Sun Icon (Light Mode) -->
                                    <svg class="theme-svg-sun" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2.25a.75.75 0 01.75.75v2.25a.75.75 0 01-1.5 0V3a.75.75 0 01.75-.75zM7.5 12a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM18.894 6.166a.75.75 0 00-1.06-1.06l-1.591 1.59a.75.75 0 101.06 1.061l1.591-1.59zM21.75 12a.75.75 0 01-.75.75h-2.25a.75.75 0 010-1.5H21a.75.75 0 01.75.75zM17.834 18.894a.75.75 0 001.06-1.06l-1.59-1.591a.75.75 0 10-1.061 1.06l1.59 1.591zM12 18a.75.75 0 01.75.75V21a.75.75 0 01-1.5 0v-2.25A.75.75 0 0112 18zM7.758 17.303a.75.75 0 00-1.061-1.06l-1.591 1.59a.75.75 0 001.06 1.061l1.591-1.59zM6 12a.75.75 0 01-.75.75H3a.75.75 0 010-1.5h2.25A.75.75 0 016 12zM6.697 7.757a.75.75 0 001.06-1.06l-1.59-1.591a.75.75 0 00-1.061 1.06l1.59 1.591z" />
                                    </svg>
                                    <!-- Moon Icon (Dark Mode) -->
                                    <svg class="theme-svg-moon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9.528 1.718a.75.75 0 01.162.819A8.97 8.97 0 009 6a9 9 0 009 9 8.97 8.97 0 003.463-.69.75.75 0 01.981.98 10.503 10.503 0 01-9.694 6.46c-5.799 0-10.5-4.701-10.5-10.5 0-4.368 2.667-8.112 6.46-9.694a.75.75 0 01.818.162z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                            </button>
                        </div>

                        <!-- Bootstrap Mobile Navbar Toggler -->
                        <button class="navbar-toggler custom-navbar-toggler d-lg-none" type="button" data-toggle="collapse" data-target="#mainNavbarCollapse" aria-controls="mainNavbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="toggler-bar"></span>
                            <span class="toggler-bar"></span>
                            <span class="toggler-bar"></span>
                        </button>
                    </div>
                </div>

                <!-- Collapsible Navbar Content -->
                <div class="collapse navbar-collapse" id="mainNavbarCollapse">
                    <ul class="navbar-nav custom-bootstrap-nav ml-auto align-items-lg-center">
                        <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('about_us') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('about_us') }}">About Us</a>
                        </li>
                        <li class="nav-item dropdown {{ request()->is('product*') ? 'active' : '' }}">
                            <a class="nav-link dropdown-toggle" href="javascript:;" id="productsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Our Products <i class="fas fa-chevron-down ml-1" style="font-size: 11px;"></i>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="productsDropdown">
                                @if(isset($products) && count($products) > 0)
                                    @foreach($products as $product)
                                        <a class="dropdown-item" href="{{ route('product', ['products' => $product->slug]) }}">
                                             <span>{{ $product->product_name }}</span>
                                        </a>
                                    @endforeach
                                @else
                                    <a class="dropdown-item" href="{{ url('/product/hydraulic-goods-lift') }}">
                                        <span>Hydraulic Goods Lift</span>
                                    </a>
                                @endif
                            </div>
                        </li>
                        <li class="nav-item {{ request()->routeIs('our_clients') || request()->is('our_clients*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ url('/our_clients/pharma-sector') }}">Our Clients</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('image_gallery') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('image_gallery') }}">Gallery</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('blogs') || request()->routeIs('blog_detail') || request()->is('blog*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('blogs') }}">Blogs</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('contact_us') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('contact_us') }}">Contact Us</a>
                        </li>

                        <!-- Desktop Brochure Dropdown (2 PDFs) -->
                        <li class="nav-item dropdown d-none d-lg-flex align-items-center ml-lg-2">
                            <a class="header-brochure-btn dropdown-toggle" href="javascript:;" id="brochureDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-file-pdf mr-1"></i> Brochure <i class="fas fa-chevron-down ml-1" style="font-size: 10px; opacity: 0.85;"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="brochureDropdown" style="min-width: 290px; right: 0; left: auto;">
                                <a class="dropdown-item py-2.5 px-3 d-flex align-items-center" href="{{ asset('img/vertis_flyer_one.pdf') }}" target="_blank">
                                    <div class="mr-3 text-danger" style="font-size: 18px;">
                                        <i class="fas fa-file-pdf"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; font-size: 13.5px; line-height: 1.2;">Product Brochure</div>
                                        <div class="text-muted small" style="font-size: 11px;">Goods Lift Models & Specs (Flyer)</div>
                                    </div>
                                </a>
                                <a class="dropdown-item py-2.5 px-3 d-flex align-items-center" href="{{ asset('img/vertis_profile.pdf') }}" target="_blank">
                                    <div class="mr-3 text-danger" style="font-size: 18px;">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; font-size: 13.5px; line-height: 1.2;">Company Profile</div>
                                        <div class="text-muted small" style="font-size: 11px;">Corporate Overview & Credentials</div>
                                    </div>
                                </a>
                            </div>
                        </li>
                    
                        <!-- Desktop Theme Switcher (Far Right) -->
                        <li class="nav-item d-none d-lg-flex align-items-center ml-lg-2">
                            <div class="theme-toggle-wrap">
                                <button type="button" class="theme-toggle-btn" id="themeToggleBtnDesktop" onclick="toggleTheme()" aria-label="Toggle Light/Dark Theme" title="Toggle Light/Dark Theme">
                                    <span class="theme-icon-box">
                                        <!-- Sun Icon (Light Mode) -->
                                        <svg class="theme-svg-sun" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 2.25a.75.75 0 01.75.75v2.25a.75.75 0 01-1.5 0V3a.75.75 0 01.75-.75zM7.5 12a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM18.894 6.166a.75.75 0 00-1.06-1.06l-1.591 1.59a.75.75 0 101.06 1.061l1.591-1.59zM21.75 12a.75.75 0 01-.75.75h-2.25a.75.75 0 010-1.5H21a.75.75 0 01.75.75zM17.834 18.894a.75.75 0 001.06-1.06l-1.59-1.591a.75.75 0 10-1.061 1.06l1.59 1.591zM12 18a.75.75 0 01.75.75V21a.75.75 0 01-1.5 0v-2.25A.75.75 0 0112 18zM7.758 17.303a.75.75 0 00-1.061-1.06l-1.591 1.59a.75.75 0 001.06 1.061l1.591-1.59zM6 12a.75.75 0 01-.75.75H3a.75.75 0 010-1.5h2.25A.75.75 0 016 12zM6.697 7.757a.75.75 0 001.06-1.06l-1.59-1.591a.75.75 0 00-1.061 1.06l1.59 1.591z" />
                                        </svg>
                                        <!-- Moon Icon (Dark Mode) -->
                                        <svg class="theme-svg-moon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                            <path fill-rule="evenodd" d="M9.528 1.718a.75.75 0 01.162.819A8.97 8.97 0 009 6a9 9 0 009 9 8.97 8.97 0 003.463-.69.75.75 0 01.981.98 10.503 10.503 0 01-9.694 6.46c-5.799 0-10.5-4.701-10.5-10.5 0-4.368 2.667-8.112 6.46-9.694a.75.75 0 01.818.162z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </li>
                    </ul>

                    <!-- Mobile Contact Action Strip (Inside Mobile Drawer) -->
                    <div class="d-lg-none mt-3 pt-3 border-top" style="border-color: var(--border-color, #e2e8f0) !important;">
                        <div class="d-flex flex-column gap-2">
                            <a href="tel:9879028266" class="btn btn-sm btn-outline-danger text-left font-weight-bold mb-2 d-flex align-items-center" style="border-radius: 6px;">
                                <span class="mr-2 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 26px; height: 26px; border-radius: 50%; background: rgba(230,57,70,0.15); color: #e63946;">
                                    <i class="fas fa-phone" style="font-size: 11px;"></i>
                                </span>
                                <span>+91 98790 28266,  +91 98799 28582</span>
                            </a>
                            <div class="row no-gutters">
                                <div class="col-6 pr-1">
                                    <a href="{{ asset('img/vertis_flyer_one.pdf') }}" target="_blank" class="btn btn-sm btn-danger text-white font-weight-bold text-center w-100" style="font-size: 11.5px; padding: 7px 6px;">
                                        <i class="fas fa-file-pdf mr-1"></i> Product Flyer
                                    </a>
                                </div>
                                <div class="col-6 pl-1">
                                    <a href="{{ asset('img/vertis_profile.pdf') }}" target="_blank" class="btn btn-sm btn-outline-danger font-weight-bold text-center w-100" style="font-size: 11.5px; padding: 7px 6px; background: rgba(200, 25, 18, 0.08);">
                                        <i class="fas fa-building mr-1"></i> Profile PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</header>
<!-- header-end -->

<script>
function toggleTheme() {
    var currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
    var nextTheme = currentTheme === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', nextTheme);
    localStorage.setItem('theme', nextTheme);
    updateThemeToggleUI(nextTheme);
}

function updateThemeToggleUI(theme) {
    var toggleBtns = document.querySelectorAll('.theme-toggle-btn');
    toggleBtns.forEach(function(btn) {
        if (theme === 'dark') {
            btn.classList.add('is-dark');
            btn.setAttribute('title', 'Switch to Light Theme');
            btn.setAttribute('aria-label', 'Switch to Light Theme');
        } else {
            btn.classList.remove('is-dark');
            btn.setAttribute('title', 'Switch to Dark Theme');
            btn.setAttribute('aria-label', 'Switch to Dark Theme');
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    var currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
    updateThemeToggleUI(currentTheme);

    var headerSticky = document.getElementById('header-sticky');
    if (headerSticky) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 160) {
                headerSticky.classList.add('sticky-menu');
            } else {
                headerSticky.classList.remove('sticky-menu');
            }
        });
    }

    // Auto-close mobile navbar when a regular link is clicked
    var navLinks = document.querySelectorAll('#mainNavbarCollapse .nav-link:not(.dropdown-toggle), #mainNavbarCollapse .dropdown-item');
    navLinks.forEach(function(link) {
        link.addEventListener('click', function() {
            if (window.innerWidth < 992) {
                var collapseElement = $('#mainNavbarCollapse');
                if (collapseElement.length && collapseElement.hasClass('show')) {
                    collapseElement.collapse('hide');
                }
            }
        });
    });
});
</script>