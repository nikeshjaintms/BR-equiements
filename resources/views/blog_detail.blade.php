@extends('layouts.layout')

@section('meta_title', isset($seo) && !empty($seo->meta_title) ? $seo->meta_title : ($blog->title . ' | B. R. Equipments'))
@section('meta_description', isset($seo) && !empty($seo->meta_description) ? $seo->meta_description : ($blog->short_description ?? Str::limit(strip_tags($blog->description), 160)))

@section('content')

<!-- =========================================================
     1. ARTICLE HERO HEADER & BREADCRUMBS
     ========================================================= -->
<section class="blog-detail-hero position-relative py-5 overflow-hidden">
    <div class="blog-hero-pattern"></div>
    <div class="container-fluid px-xl-5 px-lg-4 px-3 position-relative" style="z-index: 2;">
        <div class="row">
            <div class="col-xl-9 col-lg-10">
                
                <!-- Category & Read Time Pills -->
                <div class="d-flex align-items-center flex-wrap gap-2 mb-3">
                    <span class="blog-category-badge">
                        <i class="fas fa-tag mr-1"></i> {{ $blog->category ?? 'Technical Article' }}
                    </span>
                    <span class="blog-meta-pill">
                        <i class="far fa-calendar-alt text-danger mr-1"></i> {{ $blog->created_at ? $blog->created_at->format('M d, Y') : 'Recent' }}
                    </span>
                    <span class="blog-meta-pill">
                        <i class="far fa-clock text-danger mr-1"></i> {{ $blog->read_time }} min read
                    </span>
                </div>

                <!-- Main Article Title -->
                <h1 class="blog-detail-title mb-3">
                    {{ $blog->title }}
                </h1>

                <!-- Breadcrumb Path -->
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb blog-breadcrumb m-0 p-0 bg-transparent">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fas fa-home mr-1"></i> Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('blogs') }}">Blogs</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">{{ Str::limit($blog->title, 45) }}</li>
                    </ol>
                </nav>

            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     2. MAIN ARTICLE CONTENT & INTERACTIVE SIDEBAR
     ========================================================= -->
<section class="blog-detail-section py-5" style="background: #f8fafc;">
    <div class="container-fluid px-xl-5 px-lg-4 px-3">
        <div class="row">
            
            <!-- Left: Main Article Body -->
            <div class="col-xl-8 col-lg-8 mb-5 mb-lg-0 pr-xl-4">
                <article class="blog-main-card bg-white rounded-lg shadow-sm border p-4 p-md-5">

                    <!-- Featured Cover Image (if uploaded) -->
                    @if($blog->image && file_exists(public_path('uploads/blogs/' . $blog->image)))
                        <div class="blog-featured-media mb-4 rounded overflow-hidden shadow-sm border">
                            <img src="{{ asset('uploads/blogs/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-100 h-100" style="object-fit: cover;">
                        </div>
                    @endif

                    <!-- Executive Summary Box -->
                    @if($blog->short_description)
                        <div class="blog-summary-callout mb-4">
                            <div class="d-flex align-items-start">
                                <div class="summary-icon-wrap mr-3 mt-1">
                                    <i class="fas fa-info-circle text-danger"></i>
                                </div>
                                <div>
                                    <h4 class="h6 font-weight-bold text-dark mb-1 text-uppercase" style="letter-spacing: 0.5px;">Executive Summary</h4>
                                    <p class="mb-0 text-secondary" style="font-size: 15.5px; line-height: 1.65;">
                                        {{ $blog->short_description }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Rich Article Content -->
                    <div class="blog-typography-content">
                        {!! $blog->description !!}
                    </div>

                    <!-- Bottom Article Footer & Sharing CTA -->
                    <div class="blog-article-footer pt-4 mt-5 border-top d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div>
                            <span class="text-muted small d-block mb-1">Found this guide helpful?</span>
                            <span class="font-weight-bold text-dark" style="font-size: 14.5px;">Share with colleagues in plant & operations:</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <a href="https://api.whatsapp.com/send?text={{ urlencode($blog->title . ' - ' . request()->url()) }}" target="_blank" class="btn btn-sm btn-outline-success font-weight-bold px-3 py-2" style="border-radius: 6px;">
                                <i class="fab fa-whatsapp mr-1"></i> WhatsApp
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}" target="_blank" class="btn btn-sm btn-outline-primary font-weight-bold px-3 py-2" style="border-radius: 6px;">
                                <i class="fab fa-linkedin mr-1"></i> LinkedIn
                            </a>
                        </div>
                    </div>

                    <!-- Navigation Action Buttons -->
                    <div class="pt-4 mt-4 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <a href="{{ route('blogs') }}" class="btn btn-outline-dark font-weight-bold px-4 py-2" style="border-radius: 6px;">
                            <i class="fas fa-arrow-left mr-2"></i> All Technical Articles
                        </a>
                        <a href="{{ route('contact_us') }}" class="btn btn-danger font-weight-bold px-4 py-2" style="border-radius: 6px;">
                            <i class="fas fa-paper-plane mr-2"></i> Request Custom Lift Proposal
                        </a>
                    </div>

                </article>
            </div>

            <!-- Right: Sticky Industrial Sidebar -->
            <div class="col-xl-4 col-lg-4">
                <aside class="blog-sticky-sidebar">
                    
                    <!-- 1. Custom Sizing / Consultation Card -->
                    <div class="sidebar-widget quote-widget p-4 rounded-lg shadow-sm mb-4">
                        <div class="d-inline-flex align-items-center quote-badge mb-3">
                            <span class="pulse-dot mr-2"></span> CUSTOM FABRICATION SPECIALISTS
                        </div>
                        <h4 class="h5 font-weight-bold text-white mb-2" style="color: #ffffff !important;">Need an Industrial Goods Lift for Your Facility?</h4>
                        <p class="small mb-4 quote-desc-text" style="color: #e2e8f0 !important; line-height: 1.6; font-size: 13.5px;">
                            Engineered for 500 kg to 25 Metric Ton heavy payloads with 100% in-house design and fabrication since 1994.
                        </p>
                        <div class="btn btn-quote-phone btn-block font-weight-bold py-2 small" style="border-radius: 6px; color: #ffffff !important; background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.3); display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 6px;">
                            <i class="fas fa-phone text-white" style="color: #ffffff !important; font-size: 13px;"></i>
                            <a href="tel:+919879028266" class="text-white text-decoration-none" draggable="false" style="color: #ffffff !important; font-size: 13px; user-select: text;">+91 98790 28266</a>
                            <span class="text-white-50">/</span>
                            <a href="tel:+919879928582" class="text-white text-decoration-none" draggable="false" style="color: #ffffff !important; font-size: 13px; user-select: text;">+91 98799 28582</a>
                        </div>
                    </div>

                    <!-- 2. Recent Articles Widget -->
                    @if(isset($recentBlogs) && $recentBlogs->count() > 0)
                        <div class="sidebar-widget bg-white rounded-lg shadow-sm border p-4 mb-4">
                            <h4 class="h6 font-weight-bold text-dark mb-3 pb-2 border-bottom d-flex align-items-center">
                                <i class="fas fa-newspaper text-danger mr-2"></i> Recent Articles
                            </h4>
                            <div class="sidebar-articles-list">
                                @foreach($recentBlogs as $recent)
                                    <div class="sidebar-article-item d-flex align-items-center mb-3 pb-3 border-bottom">
                                        <a href="{{ route('blog_detail', $recent->slug) }}" class="sidebar-thumb-wrap flex-shrink-0 mr-3 rounded overflow-hidden">
                                            <img src="{{ $recent->image_url }}" alt="" class="w-100 h-100" style="object-fit: cover;">
                                        </a>
                                        <div>
                                            <span class="badge bg-light text-danger font-weight-bold mb-1" style="font-size: 10.5px;">{{ $recent->category ?? 'Guide' }}</span>
                                            <h5 class="h6 mb-1" style="font-size: 13.5px; line-height: 1.35;">
                                                <a href="{{ route('blog_detail', $recent->slug) }}" class="text-dark font-weight-bold text-decoration-none hover-red">
                                                    {{ Str::limit($recent->title, 55) }}
                                                </a>
                                            </h5>
                                            <span class="text-muted small" style="font-size: 11px;">
                                                <i class="far fa-calendar-alt mr-1"></i> {{ $recent->created_at ? $recent->created_at->format('M d, Y') : '' }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- 3. Lift Products Showcase -->
                    <div class="sidebar-widget bg-white rounded-lg shadow-sm border p-4 mb-4">
                        <h4 class="h6 font-weight-bold text-dark mb-3 pb-2 border-bottom d-flex align-items-center">
                            <i class="fas fa-boxes text-danger mr-2"></i> Industrial Lift Models
                        </h4>
                        <ul class="list-unstyled mb-0">
                            @if(isset($products) && $products->count() > 0)
                                @foreach($products as $prod)
                                    <li class="mb-2">
                                        <a href="{{ route('product', ['products' => $prod->slug]) }}" class="sidebar-product-link text-decoration-none small">
                                            <span class="prod-title"><i class="fas fa-chevron-right text-danger mr-2" style="font-size: 10px;"></i> {{ $prod->product_name }}</span>
                                            <i class="fas fa-arrow-right prod-arrow" style="font-size: 11px;"></i>
                                        </a>
                                    </li>
                                @endforeach
                            @else
                                <li class="mb-2">
                                    <a href="{{ url('/product/hydraulic-goods-lift') }}" class="sidebar-product-link text-decoration-none small">
                                        <span class="prod-title"><i class="fas fa-chevron-right text-danger mr-2" style="font-size: 10px;"></i> Hydraulic Goods Lift</span>
                                        <i class="fas fa-arrow-right prod-arrow" style="font-size: 11px;"></i>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>

                    @if(!empty($brochureUrl))
                    <!-- 4. Download Company Profile Brochure -->
                    <div class="sidebar-widget bg-white rounded-lg shadow-sm border p-4 text-center">
                        <div class="pdf-icon-circle mx-auto mb-3">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <h4 class="h6 font-weight-bold text-dark mb-1">{{ $activeBrochure->title ?? 'Company Profile Brochure' }}</h4>
                        <p class="small text-muted mb-3 brochure-desc-text" style="line-height: 1.5;">Corporate overview, engineering capabilities &amp; credentials.</p>
                        <a href="{{ $brochureUrl }}" target="_blank" class="btn btn-brochure-action font-weight-bold" style="border-radius: 6px; font-size: 13px;">
                            <i class="fas fa-download mr-1"></i> Download PDF
                        </a>
                    </div>
                    @endif

                </aside>
            </div>

        </div>
    </div>
</section>

<!-- =========================================================
     3. RELATED ARTICLES SECTION (BOTTOM GRID)
     ========================================================= -->
@if(isset($relatedBlogs) && $relatedBlogs->count() > 0)
<section class="related-section-dark py-5" style="background: #ffffff; border-top: 1px solid #e2e8f0;">
    <div class="container-fluid px-xl-5 px-lg-4 px-3">
        <div class="mb-4">
            <span class="text-danger font-weight-bold text-uppercase small d-block">KEEP EXPLORING</span>
            <h3 class="h4 font-weight-bold text-dark">Related Technical Guides & Comparisons</h3>
        </div>

        <div class="row">
            @foreach($relatedBlogs as $rel)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-lg overflow-hidden bg-white d-flex flex-column related-blog-card">
                        <div class="position-relative overflow-hidden" style="height: 190px; background: #0f172a;">
                            <a href="{{ route('blog_detail', $rel->slug) }}">
                                <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}" class="w-100 h-100" style="object-fit: cover; transition: transform 0.35s ease;">
                            </a>
                            <span class="badge position-absolute" style="top: 10px; left: 10px; background: #e63946; color: #fff; font-size: 10.5px; padding: 4px 10px; border-radius: 4px; text-transform: uppercase;">
                                {{ $rel->category ?? 'Guide' }}
                            </span>
                        </div>
                        <div class="card-body p-3 d-flex flex-column flex-grow-1">
                            <div class="text-muted small mb-1" style="font-size: 11.5px;">
                                <i class="far fa-calendar-alt text-danger mr-1"></i> {{ $rel->created_at ? $rel->created_at->format('M d, Y') : '' }}
                            </div>
                            <h4 class="h6 font-weight-bold mb-2">
                                <a href="{{ route('blog_detail', $rel->slug) }}" class="text-dark text-decoration-none hover-red" style="line-height: 1.4;">
                                    {{ $rel->title }}
                                </a>
                            </h4>
                            <p class="text-muted small mb-3 flex-grow-1" style="line-height: 1.6;">
                                {{ $rel->short_description ?? Str::limit(strip_tags($rel->description), 95) }}
                            </p>
                            <a href="{{ route('blog_detail', $rel->slug) }}" class="font-weight-bold text-danger small mt-auto text-decoration-none">
                                Read Guide <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- =========================================================
     4. STYLES & INTERACTION SCRIPT
     ========================================================= -->
<style>
/* Hero Header */
.blog-detail-hero {
    background: linear-gradient(135deg, #091224 0%, #11203d 60%, #182c5b 100%);
}
.blog-hero-pattern {
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
    background-size: 24px 24px;
    opacity: 0.6;
}
.blog-category-badge {
    background: #e63946;
    color: #ffffff;
    font-size: 11.5px;
    font-weight: 700;
    padding: 5px 14px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 8px rgba(230, 57, 70, 0.4);
}
.blog-meta-pill {
    background: rgba(255, 255, 255, 0.12);
    color: #e2e8f0;
    font-size: 12.5px;
    font-weight: 600;
    padding: 5px 12px;
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.15);
}
.blog-detail-title {
    font-size: clamp(1.8rem, 3.5vw, 2.75rem);
    font-weight: 800;
    color: #ffffff;
    line-height: 1.28;
    letter-spacing: -0.5px;
}
.blog-breadcrumb .breadcrumb-item a {
    color: rgba(255, 255, 255, 0.75);
    text-decoration: none;
    transition: color 0.2s ease;
}
.blog-breadcrumb .breadcrumb-item a:hover {
    color: #ffffff;
}
.blog-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
    color: rgba(255, 255, 255, 0.4);
}

/* Author & Social Bar */
.blog-author-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: linear-gradient(135deg, #182c5b 0%, #e63946 100%);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    box-shadow: 0 4px 10px rgba(24, 44, 91, 0.2);
}
.blog-author-name {
    font-weight: 700;
    font-size: 15.5px;
    color: #0f172a;
    line-height: 1.3;
}
.social-share-btn {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    color: #ffffff;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
}
.social-share-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(0, 0, 0, 0.2);
    color: #ffffff;
}
.share-whatsapp { background: #25d366; }
.share-linkedin { background: #0077b5; }
.share-twitter { background: #0f1419; }
.share-copy { background: #64748b; }

/* Summary Box */
.blog-summary-callout {
    background: #f1f5f9;
    border-left: 4px solid #e63946;
    border-radius: 8px;
    padding: 18px 22px;
}
.summary-icon-wrap {
    font-size: 20px;
}

/* Typography Body */
.blog-typography-content {
    font-size: 17px;
    line-height: 1.85;
    color: #334155;
}
.blog-typography-content h2 {
    font-size: 1.6rem;
    font-weight: 800;
    color: #0f172a;
    margin-top: 2.2rem;
    margin-bottom: 1rem;
    padding-bottom: 0.6rem;
    border-bottom: 2px solid #e2e8f0;
    letter-spacing: -0.3px;
}
.blog-typography-content h3 {
    font-size: 1.35rem;
    font-weight: 700;
    color: #1e293b;
    margin-top: 1.8rem;
    margin-bottom: 0.8rem;
}
.blog-typography-content h4 {
    font-size: 1.15rem;
    font-weight: 700;
    color: #334155;
    margin-top: 1.4rem;
    margin-bottom: 0.6rem;
}
.blog-typography-content p {
    margin-bottom: 1.35rem;
}
.blog-typography-content ul, .blog-typography-content ol {
    margin-bottom: 1.6rem;
    padding-left: 1.5rem;
}
.blog-typography-content li {
    margin-bottom: 0.6rem;
}
.blog-typography-content strong {
    color: #0f172a;
}
.blog-typography-content blockquote {
    margin: 1.8rem 0;
    padding: 1.25rem 1.75rem;
    background: #f8fafc;
    border-left: 4px solid #182c5b;
    border-radius: 6px;
    font-style: italic;
    color: #334155;
    font-size: 1.08rem;
    line-height: 1.7;
    position: relative;
}
.blog-typography-content table {
    width: 100%;
    margin: 2rem 0;
    border-collapse: collapse;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
}
.blog-typography-content table th {
    background: #182c5b;
    color: #ffffff;
    font-weight: 700;
    padding: 12px 16px;
    font-size: 14.5px;
    text-align: left;
    border: none;
}
.blog-typography-content table td {
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    font-size: 14.5px;
    color: #334155;
}
.blog-typography-content table tbody tr:nth-child(even) {
    background: #f8fafc;
}

/* Sidebar Styling */
.quote-widget {
    background: linear-gradient(135deg, #11203d 0%, #182c5b 100%);
    color: #ffffff;
    position: relative;
    overflow: hidden;
}
.quote-badge {
    background: rgba(230, 57, 70, 0.2);
    border: 1px solid rgba(230, 57, 70, 0.4);
    color: #ff8585;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 20px;
    letter-spacing: 0.5px;
}
.pulse-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #e63946;
    display: inline-block;
    box-shadow: 0 0 0 rgba(230, 57, 70, 0.7);
    animation: pulse 1.6s infinite;
}
@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(230, 57, 70, 0.7); }
    70% { box-shadow: 0 0 0 8px rgba(230, 57, 70, 0); }
    100% { box-shadow: 0 0 0 0 rgba(230, 57, 70, 0); }
}
.sidebar-thumb-wrap {
    width: 72px;
    height: 56px;
    background: #0f172a;
}
.sidebar-product-link {
    background: #f8fafc !important;
    border: 1px solid #e2e8f0 !important;
    padding: 10px 14px !important;
    border-radius: 6px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    transition: all 0.22s ease !important;
}
.sidebar-product-link .prod-title {
    color: #1e293b !important;
    font-weight: 600 !important;
    font-size: 13.5px !important;
}
.sidebar-product-link .prod-arrow {
    color: #94a3b8 !important;
    transition: transform 0.2s ease, color 0.2s ease !important;
}
.sidebar-product-link:hover {
    background: #182c5b !important;
    border-color: #182c5b !important;
    color: #ffffff !important;
    transform: translateX(4px) !important;
    box-shadow: 0 4px 12px rgba(24, 44, 91, 0.18) !important;
}
.sidebar-product-link:hover .prod-title,
.sidebar-product-link:hover .prod-arrow {
    color: #ffffff !important;
}
.sidebar-product-link:hover .prod-arrow {
    transform: translateX(3px) !important;
}
.sidebar-product-link:hover i.fa-chevron-right {
    color: #ff6b6b !important;
}
.pdf-icon-circle {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: #fee2e2;
    color: #dc2626;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}
/* =========================================================
   DARK THEME STYLES ([data-theme="dark"])
   ========================================================= */
[data-theme="dark"] .blog-detail-section {
    background: #090e17 !important;
}
[data-theme="dark"] .blog-main-card {
    background: #111c30 !important;
    border-color: #1e293b !important;
    color: #cbd5e1 !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4) !important;
}
[data-theme="dark"] .blog-author-share-bar {
    border-color: #1e293b !important;
}
[data-theme="dark"] .blog-author-name {
    color: #f8fafc !important;
}
[data-theme="dark"] .blog-author-role {
    color: #94a3b8 !important;
}
[data-theme="dark"] .blog-summary-callout {
    background: #162544 !important;
    border-left-color: #e63946 !important;
}
[data-theme="dark"] .blog-summary-callout h4 {
    color: #f8fafc !important;
}
[data-theme="dark"] .blog-summary-callout p {
    color: #cbd5e1 !important;
}
[data-theme="dark"] .blog-typography-content {
    color: #cbd5e1 !important;
}
[data-theme="dark"] .blog-typography-content h2 {
    color: #ffffff !important;
    border-color: #1e293b !important;
}
[data-theme="dark"] .blog-typography-content h3 {
    color: #f1f5f9 !important;
}
[data-theme="dark"] .blog-typography-content h4 {
    color: #e2e8f0 !important;
}
[data-theme="dark"] .blog-typography-content strong {
    color: #ffffff !important;
}
[data-theme="dark"] .blog-typography-content blockquote {
    background: #162544 !important;
    border-left-color: #e63946 !important;
    color: #e2e8f0 !important;
}
[data-theme="dark"] .blog-typography-content table {
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5) !important;
}
[data-theme="dark"] .blog-typography-content table th {
    background: #182c5b !important;
    color: #ffffff !important;
}
[data-theme="dark"] .blog-typography-content table td {
    background: #111c30 !important;
    border-color: #1e293b !important;
    color: #cbd5e1 !important;
}
[data-theme="dark"] .blog-typography-content table tbody tr:nth-child(even) td {
    background: #162544 !important;
}
[data-theme="dark"] .blog-article-footer {
    border-color: #1e293b !important;
}
[data-theme="dark"] .blog-article-footer span.font-weight-bold {
    color: #f8fafc !important;
}
[data-theme="dark"] .sidebar-widget.bg-white {
    background: #111c30 !important;
    border-color: #1e293b !important;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3) !important;
}
[data-theme="dark"] .sidebar-widget h4.h6 {
    color: #f8fafc !important;
    border-color: #1e293b !important;
}
[data-theme="dark"] .sidebar-article-item {
    border-color: #1e293b !important;
}
[data-theme="dark"] .sidebar-article-item a.text-dark {
    color: #f1f5f9 !important;
}
[data-theme="dark"] .sidebar-article-item .badge.bg-light {
    background: #1e293b !important;
    color: #ff6b6b !important;
}
[data-theme="dark"] .sidebar-product-link {
    background: #162544 !important;
    border-color: #1e293b !important;
}
[data-theme="dark"] .sidebar-product-link .prod-title {
    color: #e2e8f0 !important;
}
[data-theme="dark"] .sidebar-product-link .prod-arrow {
    color: #94a3b8 !important;
}
[data-theme="dark"] .sidebar-product-link:hover {
    background: #e63946 !important;
    border-color: #e63946 !important;
    box-shadow: 0 4px 12px rgba(230, 57, 70, 0.3) !important;
}
[data-theme="dark"] .sidebar-product-link:hover .prod-title,
[data-theme="dark"] .sidebar-product-link:hover .prod-arrow,
[data-theme="dark"] .sidebar-product-link:hover i.fa-chevron-right {
    color: #ffffff !important;
}
[data-theme="dark"] .pdf-icon-circle {
    background: rgba(230, 57, 70, 0.15) !important;
    color: #ff6b6b !important;
}
[data-theme="dark"] .related-section-dark {
    background: #090e17 !important;
    border-color: #1e293b !important;
}
[data-theme="dark"] .related-section-dark h3 {
    color: #f8fafc !important;
}
[data-theme="dark"] .related-blog-card {
    background: #111c30 !important;
    border-color: #1e293b !important;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3) !important;
}
[data-theme="dark"] .related-blog-card a.text-dark {
    color: #f8fafc !important;
}
[data-theme="dark"] .related-blog-card p.text-muted {
    color: #94a3b8 !important;
}
[data-theme="dark"] .btn-outline-dark {
    color: #e2e8f0 !important;
    border-color: #475569 !important;
}
[data-theme="dark"] .btn-outline-dark:hover {
    background: #e2e8f0 !important;
    color: #0f172a !important;
}

/* =========================================================
   EXPLICIT CONTRAST FOR QUOTE & BROCHURE WIDGETS
   ========================================================= */
.quote-widget {
    background: linear-gradient(135deg, #11203d 0%, #182c5b 100%) !important;
    color: #ffffff !important;
}
.quote-desc-text {
    color: #e2e8f0 !important;
}
.btn-quote-action,
[data-theme="dark"] .btn-quote-action {
    background-color: #e63946 !important;
    border-color: #e63946 !important;
    color: #ffffff !important;
}
.btn-quote-action span,
[data-theme="dark"] .btn-quote-action span {
    color: #ffffff !important;
}
.btn-quote-action:hover,
[data-theme="dark"] .btn-quote-action:hover {
    background-color: #d62828 !important;
    border-color: #d62828 !important;
    color: #ffffff !important;
}
.btn-quote-phone,
[data-theme="dark"] .btn-quote-phone {
    background: rgba(255, 255, 255, 0.12) !important;
    border: 1px solid rgba(255, 255, 255, 0.3) !important;
    color: #ffffff !important;
}
.btn-quote-phone i,
[data-theme="dark"] .btn-quote-phone i,
.btn-quote-phone span,
[data-theme="dark"] .btn-quote-phone span {
    color: #ffffff !important;
}
.btn-quote-phone:hover,
[data-theme="dark"] .btn-quote-phone:hover {
    background: rgba(255, 255, 255, 0.22) !important;
    border-color: rgba(255, 255, 255, 0.5) !important;
    color: #ffffff !important;
}

/* Brochure Download Action */
.btn-brochure-action {
    background: #ffffff !important;
    border: 1.5px solid #e63946 !important;
    color: #e63946 !important;
}
.btn-brochure-action:hover {
    background: #e63946 !important;
    color: #ffffff !important;
}
[data-theme="dark"] .btn-brochure-action {
    background: rgba(230, 57, 70, 0.2) !important;
    border: 1.5px solid #ef4444 !important;
    color: #ffffff !important;
}
[data-theme="dark"] .btn-brochure-action:hover {
    background: #ef4444 !important;
    color: #ffffff !important;
}
[data-theme="dark"] .brochure-desc-text {
    color: #cbd5e1 !important;
}
</style>

<script>
function copyArticleUrl(btn) {
    var dummy = document.createElement('input');
    var text = window.location.href;
    document.body.appendChild(dummy);
    dummy.value = text;
    dummy.select();
    document.execCommand('copy');
    document.body.removeChild(dummy);

    var origHTML = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-check"></i>';
    btn.style.background = '#10b981';
    setTimeout(function() {
        btn.innerHTML = origHTML;
        btn.style.background = '#64748b';
    }, 2000);
}
</script>

@endsection
