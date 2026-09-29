@extends('layouts.layout')

@section('meta_title', isset($seo) && !empty($seo->meta_title) ? $seo->meta_title : 'Technical Articles & Industrial Hydraulic Lift Insights | B. R. Equipments')
@section('meta_description', isset($seo) && !empty($seo->meta_description) ? $seo->meta_description : 'Explore technical guides, industrial hoist safety standards, maintenance insights, and heavy material handling innovations from B. R. Equipments.')

@section('content')

<!-- =========================================================
     1. HERO PAGE BANNER
     ========================================================= -->
<section class="blogs-hero-section position-relative py-5 overflow-hidden">
    <div class="blogs-hero-pattern"></div>
    <div class="container-fluid px-xl-5 px-lg-4 px-3 position-relative" style="z-index: 2;">
        <div class="row align-items-center">
            <div class="col-xl-8 col-lg-9">
                <span class="blogs-hero-badge d-inline-flex align-items-center py-1 px-3 rounded-pill text-uppercase font-weight-bold small mb-3">
                    <i class="fas fa-book-open mr-2 text-danger"></i> VERTIS ENGINEERING KNOWLEDGE HUB • SINCE 1994
                </span>
                <h1 class="blogs-hero-title font-weight-bold text-white mb-2">
                    Industrial Lift Insights & Technical Guides
                </h1>
                <p class="blogs-hero-subtitle text-light mb-4">
                    Authoritative technical articles, material elevator engineering standards, payload safety benchmarks, and preventive maintenance guides for manufacturing plants across India.
                </p>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb blog-breadcrumb m-0 p-0 bg-transparent">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fas fa-home mr-1"></i> Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Blog & Technical Articles</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     2. BLOGS LISTING & SEARCH / FILTER SECTION
     ========================================================= -->
<section class="blogs-listing-section py-5" style="background: #f8fafc;">
    <div class="container-fluid px-xl-5 px-lg-4 px-3">
        
        <!-- Filter & Search Toolbar -->
        <div class="row align-items-center justify-content-between mb-4 pb-2">
            
            <!-- Category Filter Pills -->
            <div class="col-lg-8 col-md-7 mb-3 mb-md-0">
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <a href="{{ route('blogs') }}" class="category-filter-pill {{ !request('category') ? 'active' : '' }}">
                        <i class="fas fa-th-large mr-1"></i> All Topics
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('blogs', ['category' => $cat]) }}" class="category-filter-pill {{ request('category') == $cat ? 'active' : '' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Search Bar -->
            <div class="col-lg-4 col-md-5">
                <form action="{{ route('blogs') }}" method="GET" class="d-flex align-items-center">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <div class="search-box-pill w-100 position-relative d-flex align-items-center">
                        <span class="search-leading-icon position-absolute">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" name="search" class="form-control search-pill-input" placeholder="Search articles, guides, lifts..." value="{{ request('search') }}">
                        @if(request('search'))
                            <a href="{{ route('blogs', request('category') ? ['category' => request('category')] : []) }}" class="search-clear-btn" title="Clear search">
                                <i class="fas fa-times-circle"></i>
                            </a>
                        @endif
                        <button type="submit" class="search-pill-btn" aria-label="Search" title="Search">
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if(request('search'))
            <div class="alert alert-info d-flex align-items-center justify-content-between mb-4 p-3 rounded" style="background: #e0f2fe; border-color: #bae6fd; color: #0369a1;">
                <div>
                    <i class="fas fa-search mr-2"></i> Showing results matching: <strong>"{{ request('search') }}"</strong>
                </div>
                <a href="{{ route('blogs', request('category') ? ['category' => request('category')] : []) }}" class="btn btn-sm btn-outline-primary font-weight-bold" style="border-radius: 4px;">
                    <i class="fas fa-times mr-1"></i> Clear Search
                </a>
            </div>
        @endif

        <!-- Blog Cards Grid -->
        <div class="row">
            @forelse($blogs as $blog)
                <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
                    <article class="card blog-card h-100 border-0 shadow-sm rounded-lg overflow-hidden d-flex flex-column bg-white">
                        
                        <!-- Featured Cover Media -->
                        <div class="position-relative overflow-hidden blog-card-media" style="height: 220px; background: #0f172a;">
                            <a href="{{ route('blog_detail', $blog->slug) }}">
                                <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="w-100 h-100 blog-card-img" style="object-fit: cover; transition: transform 0.4s ease;">
                            </a>
                            <span class="badge position-absolute blog-card-tag" style="top: 14px; left: 14px;">
                                {{ $blog->category ?? 'Technical Guide' }}
                            </span>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body p-4 d-flex flex-column flex-grow-1">
                            
                            <!-- Meta Bar -->
                            <div class="d-flex align-items-center justify-content-between text-muted small mb-2" style="font-size: 12.5px;">
                                <span><i class="far fa-calendar-alt mr-1 text-danger"></i> {{ $blog->created_at ? $blog->created_at->format('M d, Y') : 'Recent' }}</span>
                                <span><i class="far fa-clock mr-1 text-danger"></i> {{ $blog->read_time }} min read</span>
                            </div>

                            <!-- Title -->
                            <h3 class="card-title h5 font-weight-bold mb-2" style="line-height: 1.38;">
                                <a href="{{ route('blog_detail', $blog->slug) }}" class="text-dark text-decoration-none blog-title-link">
                                    {{ $blog->title }}
                                </a>
                            </h3>

                            <!-- Excerpt -->
                            <p class="card-text text-muted mb-4 flex-grow-1" style="font-size: 14px; line-height: 1.65;">
                                {{ $blog->short_description ?? Str::limit(strip_tags($blog->description), 125) }}
                            </p>

                            <!-- Footer Author & Action -->
                            <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-auto">
                                <span class="small font-weight-bold text-muted text-truncate mr-2" style="max-width: 60%;">
                                    <i class="fas fa-user-shield text-danger mr-1"></i> {{ $blog->author ?? 'VERTIS Team' }}
                                </span>
                                <a href="{{ route('blog_detail', $blog->slug) }}" class="font-weight-bold text-danger d-inline-flex align-items-center small text-decoration-none read-guide-btn">
                                    Read Guide <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>

                    </article>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="py-5 bg-white rounded shadow-sm border">
                        <i class="fas fa-newspaper text-muted mb-3" style="font-size: 48px; opacity: 0.3;"></i>
                        <h4 class="font-weight-bold text-dark">No Articles Found</h4>
                        <p class="text-muted mb-4">We couldn't find any articles matching your search criteria. Explore our full library of industrial guides.</p>
                        <a href="{{ route('blogs') }}" class="btn btn-danger px-4 py-2 font-weight-bold" style="border-radius: 6px;">
                            <i class="fas fa-sync-alt mr-1"></i> View All Articles
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($blogs->hasPages())
            <div class="d-flex justify-content-center mt-4 pt-2">
                {{ $blogs->links('pagination::bootstrap-4') }}
            </div>
        @endif

    </div>
</section>

<!-- =========================================================
     3. BOTTOM CONSULTATION CTA BANNER
     ========================================================= -->
<section class="py-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #091224 0%, #11203d 100%); color: #ffffff;">
    <div class="container-fluid px-xl-5 px-lg-4 px-3 position-relative" style="z-index: 2;">
        <div class="row align-items-center justify-content-between">
            <div class="col-lg-8 mb-4 mb-lg-0">
                <span class="text-danger font-weight-bold text-uppercase small d-block mb-1" style="letter-spacing: 0.5px;">CUSTOM HEAVY INDUSTRIAL LIFT MANUFACTURING</span>
                <h2 class="h3 font-weight-bold text-white mb-2">Hydraulic Goods Elevators Custom Sized for 500 Kg to 25 Ton Loads</h2>
                <p class="text-light mb-0" style="opacity: 0.85; font-size: 15.5px;">Over 3000+ commissioned hydraulic goods lift installations across India with 100% in-house fabrication since 1994.</p>
            </div>
            <div class="col-lg-4 text-lg-right">
                <a href="{{ route('contact_us') }}" class="btn btn-danger btn-lg font-weight-bold px-4 py-3 shadow text-white" style="border-radius: 6px; text-transform: uppercase; font-size: 14px; letter-spacing: 0.5px; color: #ffffff !important; background-color: #e63946 !important; border-color: #e63946 !important;">
                    <span class="text-white" style="color: #ffffff !important;">Request Technical Proposal</span> <i class="fas fa-arrow-right ml-2 text-white"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     4. STYLES
     ========================================================= -->
<style>
.blogs-hero-section {
    background: linear-gradient(135deg, #091224 0%, #11203d 60%, #182c5b 100%);
}
.blogs-hero-pattern {
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
    background-size: 24px 24px;
    opacity: 0.6;
}
.blogs-hero-badge {
    background: rgba(255, 255, 255, 0.12);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.2);
    letter-spacing: 0.5px;
}
.blogs-hero-title {
    font-size: clamp(2rem, 4vw, 2.9rem);
    line-height: 1.25;
    letter-spacing: -0.5px;
}
.blogs-hero-subtitle {
    font-size: 16px;
    opacity: 0.88;
    max-width: 720px;
    line-height: 1.65;
}

/* Category Filter Pills */
.category-filter-pill {
    display: inline-block;
    padding: 7px 18px;
    border-radius: 25px;
    font-size: 13.5px;
    font-weight: 600;
    color: #475569;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    text-decoration: none;
    transition: all 0.2s ease;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}
.category-filter-pill:hover {
    color: #e63946;
    border-color: #e63946;
    background: #fff;
    transform: translateY(-1px);
}
.category-filter-pill.active {
    background: #e63946;
    color: #ffffff !important;
    border-color: #e63946;
    box-shadow: 0 3px 10px rgba(230, 57, 70, 0.35);
}

/* Search Bar Pill Design */
.search-box-pill {
    background: #ffffff;
    border: 1.5px solid #cbd5e1;
    border-radius: 50px;
    padding: 3px 4px 3px 14px;
    height: 42px;
    transition: all 0.25s ease;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
}
.search-box-pill:focus-within {
    border-color: #e63946;
    box-shadow: 0 0 0 3px rgba(230, 57, 70, 0.15);
}
.search-leading-icon {
    left: 14px;
    color: #94a3b8;
    font-size: 13px;
    pointer-events: none;
}
.search-pill-input {
    border: none !important;
    background: transparent !important;
    box-shadow: none !important;
    padding-left: 26px !important;
    padding-right: 8px !important;
    height: 100% !important;
    font-size: 13.5px !important;
    color: #1e293b !important;
}
.search-pill-input:focus {
    outline: none !important;
    box-shadow: none !important;
}
.search-pill-input::placeholder {
    color: #94a3b8 !important;
}
.search-pill-btn {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #182c5b;
    border: none;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    flex-shrink: 0;
    cursor: pointer;
    transition: all 0.2s ease;
}
.search-pill-btn:hover {
    background: #e63946;
    color: #ffffff;
    transform: scale(1.05);
}
.search-clear-btn {
    color: #94a3b8;
    margin-right: 6px;
    font-size: 14px;
    text-decoration: none;
    transition: color 0.2s ease;
}
.search-clear-btn:hover {
    color: #e63946;
}

/* Blog Cards */
.blog-card {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    border-radius: 12px;
}
.blog-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 30px rgba(0, 0, 0, 0.08) !important;
}
.blog-card:hover .blog-card-img {
    transform: scale(1.05);
}
.blog-card-tag {
    background: #e63946;
    color: #ffffff;
    font-size: 11px;
    font-weight: 700;
    padding: 5px 12px;
    border-radius: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.25);
}
.blog-title-link {
    color: #0f172a !important;
    transition: color 0.2s ease;
}
.blog-title-link:hover {
    color: #e63946 !important;
}
.read-guide-btn {
    transition: transform 0.2s ease;
}
.read-guide-btn:hover {
    transform: translateX(3px);
}

/* =========================================================
   DARK THEME STYLES ([data-theme="dark"])
   ========================================================= */
[data-theme="dark"] .blogs-listing-section {
    background: #090e17 !important;
}
[data-theme="dark"] .category-filter-pill {
    background: #111c30 !important;
    border-color: #1e293b !important;
    color: #cbd5e1 !important;
}
[data-theme="dark"] .category-filter-pill:hover {
    background: #162544 !important;
    border-color: #e63946 !important;
    color: #ff6b6b !important;
}
[data-theme="dark"] .category-filter-pill.active {
    background: #e63946 !important;
    color: #ffffff !important;
    border-color: #e63946 !important;
    box-shadow: 0 4px 14px rgba(230, 57, 70, 0.4) !important;
}
[data-theme="dark"] .search-box-pill {
    background: #111c30 !important;
    border-color: #1e293b !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4) !important;
}
[data-theme="dark"] .search-box-pill:focus-within {
    border-color: #ef4444 !important;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.25) !important;
}
[data-theme="dark"] .search-pill-input {
    color: #f8fafc !important;
}
[data-theme="dark"] .search-leading-icon {
    color: #64748b !important;
}
[data-theme="dark"] .search-pill-btn {
    background: #1e293b !important;
    color: #e2e8f0 !important;
}
[data-theme="dark"] .search-pill-btn:hover {
    background: #e63946 !important;
    color: #ffffff !important;
}
[data-theme="dark"] .blog-card {
    background: #111c30 !important;
    border-color: #1e293b !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4) !important;
}
[data-theme="dark"] .blog-title-link {
    color: #f8fafc !important;
}
[data-theme="dark"] .blog-title-link:hover {
    color: #ff6b6b !important;
}
[data-theme="dark"] .blog-card .card-text {
    color: #94a3b8 !important;
}
[data-theme="dark"] .blog-card .border-top {
    border-color: #1e293b !important;
}
[data-theme="dark"] .blog-card span.text-muted {
    color: #cbd5e1 !important;
}
[data-theme="dark"] .page-item .page-link {
    background: #111c30;
    border-color: #1e293b;
    color: #cbd5e1;
}
[data-theme="dark"] .page-item.active .page-link {
    background: #e63946;
    border-color: #e63946;
    color: #ffffff;
}
</style>

@endsection
