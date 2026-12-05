<!-- ========== Left Sidebar Start ========== -->
<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title">Main Navigation</li>
                <li>
                    <a href="{{ route('admin_home') }}" class="{{ request()->routeIs('admin_home') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="menu-title">Catalog Management</li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect {{ request()->is('admin/products*') || request()->is('admin/product_details*') ? 'mm-active' : '' }}">
                        <i class="fas fa-boxes"></i>
                        <span>Our Products</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('products.index') }}"><i class="fas fa-list-ul"></i> Product List</a></li>
                        <li><a href="{{ route('products.create') }}"><i class="fas fa-plus"></i> Add Product</a></li>
                        <li><a href="{{ route('product_details.index') }}"><i class="fas fa-file-alt"></i> Specifications</a></li>
                    </ul>
                </li>

                <li class="menu-title">Client Management</li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect {{ request()->is('admin/client*') ? 'mm-active' : '' }}">
                        <i class="fas fa-building"></i>
                        <span>Client Base</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('client_categories.index') }}"><i class="fas fa-th-large"></i> Industry Sectors</a></li>
                        <li><a href="{{ route('client_sub_categories.index') }}"><i class="fas fa-map-marker-alt"></i> Industrial Clusters</a></li>
                        <li><a href="{{ route('client_details.index') }}"><i class="fas fa-images"></i> Client Logos</a></li>
                    </ul>
                </li>

                <li class="menu-title">Media Showcase</li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect {{ request()->is('admin/galleries*') ? 'mm-active' : '' }}">
                        <i class="fas fa-camera"></i>
                        <span>Gallery</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('galleries.index') }}"><i class="fas fa-photo-video"></i> Image List</a></li>
                        <li><a href="{{ route('galleries.create') }}"><i class="fas fa-cloud-upload-alt"></i> Upload Photo</a></li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect {{ request()->is('admin/section_galleries*') ? 'mm-active' : '' }}">
                        <i class="fas fa-layer-group"></i>
                        <span>Section Galleries</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('section_galleries.index') }}"><i class="fas fa-images"></i> Manage Section Photos</a></li>
                        <li><a href="{{ route('section_galleries.create') }}"><i class="fas fa-plus-circle"></i> Upload Section Photos</a></li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect {{ request()->is('admin/popups*') ? 'mm-active' : '' }}">
                        <i class="fas fa-window-restore"></i>
                        <span>Popup Modal</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('popups.index') }}"><i class="fas fa-list"></i> Popup List</a></li>
                        <li><a href="{{ route('popups.create') }}"><i class="fas fa-plus-circle"></i> Add Popup</a></li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect {{ request()->is('admin/brochures*') ? 'mm-active' : '' }}">
                        <i class="fas fa-file-pdf"></i>
                        <span>Brochure</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('brochures.index') }}"><i class="fas fa-list"></i> Brochure List</a></li>
                        <li><a href="{{ route('brochures.create') }}"><i class="fas fa-upload"></i> Upload Brochure</a></li>
                    </ul>
                </li>
                <li>
                    <a href="{{ route('mail_merge.index') }}" class="waves-effect {{ request()->is('admin/mail-merge*') ? 'mm-active' : '' }}">
                        <i class="fas fa-envelope-open-text"></i>
                        <span>Mail Merge</span>
                    </a>
                </li>

                <li class="menu-title">Content & Editorial</li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect {{ request()->is('admin/blogs*') ? 'mm-active' : '' }}">
                        <i class="fas fa-newspaper"></i>
                        <span>Blog & Articles</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('blogs.index') }}"><i class="fas fa-list-alt"></i> Article List</a></li>
                        <li><a href="{{ route('blogs.create') }}"><i class="fas fa-plus"></i> Add Article</a></li>
                    </ul>
                </li>

                <li class="menu-title">SEO & Metadata</li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect {{ request()->is('admin/seo*') ? 'mm-active' : '' }}">
                        <i class="fas fa-search-dollar"></i>
                        <span>SEO Settings</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('seo.index') }}"><i class="fas fa-list-alt"></i> All Pages SEO</a></li>
                        <li><a href="{{ route('seo.edit', 'about_us') }}"><i class="fas fa-info-circle"></i> About Us SEO</a></li>
                    </ul>
                </li>

                <li class="menu-title">Lead Management</li>
                <li>
                    <a href="{{ route('inquiries.index') }}" class="waves-effect {{ request()->is('admin/inquiries*') ? 'active' : '' }}">
                        <i class="fas fa-envelope-open-text"></i>
                        <span>Inquiries & Leads</span>
                    </a>
                </li>

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
<!-- Left Sidebar End -->
