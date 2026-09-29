<header id="page-topbar">
    <div class="navbar-header d-flex align-items-center justify-content-between px-0">
        <div class="d-flex align-items-center">
            <!-- LOGO BOX (Crisp White Minimalist) -->
            <div class="navbar-brand-box d-flex align-items-center justify-content-center" style="background: #ffffff; border-right: 1px solid #e2e8f0; width: 250px; height: 70px;">
                <a href="{{ route('admin_home') }}" class="d-flex align-items-center justify-content-center">
                    <img src="{{ asset('img/logo/vertis_logo_new.png') }}" alt="VERTIS Logo" style="max-height: 48px; max-width: 190px; object-fit: contain;">
                </a>
            </div>

            <button type="button" class="btn btn-sm px-3 font-size-18 header-item waves-effect text-dark ms-2" id="vertical-menu-btn">
                <i class="fa fa-fw fa-bars" style="color: #475569;"></i>
            </button>

            <div class="d-none d-md-flex align-items-center ms-3">
                <span class="badge" style="background: #f8fafc; color: #334155; font-weight: 700; border: 1px solid #e2e8f0; padding: 6px 12px; font-size: 11.5px; text-transform: uppercase;">
                    <i class="fas fa-shield-alt text-danger me-1"></i> OEM Control Center
                </span>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 pe-3">
            <!-- Visit Live Website Button -->
            <a href="{{ route('home') }}" target="_blank" class="btn btn-sm d-none d-sm-inline-flex align-items-center gap-1 font-size-13 py-1 px-3 me-2" style="background: #ffffff; color: #334155; border: 1.5px solid #e2e8f0; border-radius: 6px; font-weight: 600;">
                <i class="fas fa-external-link-alt text-danger mr-1"></i> Live Website
            </a>

            <!-- User Profile Dropdown -->
            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item waves-effect d-flex align-items-center gap-2" id="page-header-user-dropdown"
                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="padding: 6px 12px; border-radius: 6px; background: transparent;">
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #c81912; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;">
                        A
                    </div>
                    <div class="text-start d-none d-xl-block">
                        <span class="d-block font-size-13 font-weight-bold" style="font-weight: 700; color: #0f172a;">Administrator</span>
                        <span class="d-block font-size-11 text-muted" style="line-height: 1;">B. R. Equipments</span>
                    </div>
                    <i class="mdi mdi-chevron-down d-none d-xl-inline-block text-muted"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end shadow-sm" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                    <div class="px-3 py-2 border-bottom">
                        <p class="mb-0 font-size-12 text-muted">Signed in as</p>
                        <p class="mb-0 font-weight-bold font-size-13" style="font-weight: 700; color: #0f172a;">admin@brequipments.com</p>
                    </div>
                    <a class="dropdown-item py-2 text-danger font-weight-bold" href="{{ route('logout') }}">
                        <i class="fas fa-power-off mr-2 text-danger"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>