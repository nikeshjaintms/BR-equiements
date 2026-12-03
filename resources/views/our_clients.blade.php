@extends('layouts.layout')
@section('content')

@php
    $hasCustomBg = !empty($clientCategory->image) && file_exists(public_path('uploads/client_categories/' . $clientCategory->image));
    $bgUrl = $hasCustomBg ? asset('uploads/client_categories/' . $clientCategory->image) : null;
@endphp

<!-- =========================================================
     1. HERO SECTOR BANNER
     ========================================================= -->
<section class="client-hero-banner position-relative py-5 overflow-hidden" 
    @if($hasCustomBg)
        style="background: url('{{ $bgUrl }}') center center / cover no-repeat !important;"
    @endif
>
    @if(!$hasCustomBg)
        <div class="client-gear-watermark"></div>
    @endif
    <div class="container-fluid px-xl-5 px-lg-4 px-3">
        <div class="row align-items-center">
            <div class="col-lg-9">
                <span class="client-hero-badge d-inline-flex align-items-center font-weight-bold text-uppercase py-1 px-3 rounded mb-3">
                    <i class="fas fa-building mr-2"></i> PROVEN INDUSTRIAL DEPLOYMENTS • 3000+ CUSTOMER UNITS
                </span>
                <h1 class="client-hero-title mb-3">
                    {{ $clientCategory->category_name }}
                </h1>
                <div class="client-breadcrumb-nav d-flex align-items-center small text-light" style="gap: 8px;">
                    <a href="{{ route('home') }}"><i class="fas fa-home mr-1"></i> Home</a>
                    <span>/</span>
                    <a href="javascript:;">Our Clients</a>
                    <span>/</span>
                    <span class="text-white font-weight-bold">{{ $clientCategory->category_name }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     2. ALL 9 INDUSTRY SECTORS NAV BAR
     ========================================================= -->
@if(isset($allClientCategories) && count($allClientCategories) > 0)
<div class="sector-nav-bar bg-light border-bottom py-3">
    <div class="container-fluid px-xl-5 px-lg-4 px-3">
        <div class="sector-pills-wrap d-flex align-items-center" style="gap: 8px;">
            <span class="small font-weight-bold text-secondary text-uppercase mr-2 text-nowrap">
                <i class="fas fa-filter text-danger mr-1"></i> Industries:
            </span>
            @foreach($allClientCategories as $cat)
                <a href="{{ route('our_clients', ['slug' => $cat->slug]) }}" class="sector-pill-item d-inline-flex align-items-center py-2 px-3 rounded font-weight-bold {{ $cat->slug == $clientCategory->slug ? 'active' : '' }}">
                    {{ $cat->category_name }}
                </a>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- =========================================================
     3. MAIN CLIENT SHOWCASE & CLUSTER FILTER TABS
     ========================================================= -->
<section class="clients-main-section bg-white py-5">
    <div class="container-fluid px-xl-5 px-lg-4 px-3">
        <div class="row">
            
            <!-- Left Sidebar: Industrial Cluster Zones -->
            <div class="col-xl-3 col-lg-4 col-md-12 mb-4 mb-lg-0">
                <div class="cluster-sidebar-card rounded p-4">
                    <div class="cluster-sidebar-title font-weight-bold text-uppercase pb-2 mb-3 small">
                        <i class="fas fa-map-marker-alt text-danger mr-1"></i> Industrial Clusters
                    </div>

                    @if(count($clientSubCategories) > 0)
                        <ul class="cluster-nav-list nav flex-column" id="clusterTab" role="tablist" style="gap: 8px;">
                            @foreach($clientSubCategories as $key => $subCategory)
                                <li class="nav-item">
                                    <a class="cluster-nav-link nav-link d-flex align-items-center justify-content-between py-2 px-3 rounded font-weight-bold {{ $key == 0 ? 'active' : '' }}" id="tab-{{ $subCategory->slug }}" data-toggle="tab" href="#content-{{ $subCategory->slug }}" role="tab" aria-controls="content-{{ $subCategory->slug }}" aria-selected="{{ $key == 0 ? 'true' : 'false' }}">
                                        <span>{{ $subCategory->sub_category }}</span>
                                        <i class="fas fa-chevron-right ml-2"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="text-muted small">All Industrial Zones</div>
                    @endif

                    <!-- Technical Assistance Card -->
                    <div class="cluster-help-card bg-white border rounded p-3 mt-4" style="border-left: 3.5px solid #c81912 !important;">
                        <div class="text-muted text-uppercase font-weight-bold" style="font-size: 11px;">Need Site Assessment?</div>
                        <div class="help-title font-weight-bold mt-1" style="color: var(--text-heading); font-size: 13.5px;">Direct Engineering Helpline</div>
                        <div class="d-block text-danger font-weight-bold mt-1" style="font-size: 14px;">
                            <i class="fas fa-phone mr-1"></i>
                            <a href="tel:+919879028266" class="text-reset text-decoration-none" draggable="false" style="user-select: text;">+91 98790 28266</a>
                            <span class="mx-1">,</span>
                            <a href="tel:+919879928582" class="text-reset text-decoration-none" draggable="false" style="user-select: text;">+91 98799 28582</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content: Client Logos for Selected Cluster -->
            <div class="col-xl-9 col-lg-8 col-md-12">
                <div class="tab-content" id="clusterTabContent">
                    @forelse ($clientSubCategories as $index => $subCategory)
                        <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}" id="content-{{ $subCategory->slug }}" role="tabpanel" aria-labelledby="tab-{{ $subCategory->slug }}">
                            
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4 pb-2 border-bottom">
                                <div>
                                    <span class="text-danger font-weight-bold text-uppercase small" style="letter-spacing: 1px;">
                                        INSTALLED CLIENT BASE
                                    </span>
                                    <h3 class="font-weight-bold mb-0 mt-1" style="font-size: 24px; color: var(--text-heading);">
                                        {{ $subCategory->sub_category }} — {{ $clientCategory->category_name }}
                                    </h3>
                                </div>
                                <span class="client-count-badge">
                                    <i class="fas fa-check-circle text-success mr-1"></i> {{ count($subCategory->getClientDetails) }} Verified Installations
                                </span>
                            </div>

                            @if(count($subCategory->getClientDetails) > 0)
                                <div class="client-logos-grid">
                                    @foreach ($subCategory->getClientDetails as $client)
                                        <div class="client-card-item rounded p-3 text-center d-flex flex-column align-items-center justify-content-center">
                                            <div class="client-card-img-wrap w-100 d-flex align-items-center justify-content-center mb-2">
                                                @if(!empty($client->image))
                                                    <img src="{{ asset('clients/' . $client->image) }}" alt="{{ $client->logo_name }}" onerror="this.src='{{ asset('img/logo/vertis_logo_new.png') }}'">
                                                @else
                                                    <img src="{{ asset('img/logo/vertis_logo_new.png') }}" alt="{{ $client->logo_name }}">
                                                @endif
                                            </div>
                                            <h4 class="client-card-name mb-0">{{ $client->logo_name }}</h4>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="empty-clients-box rounded p-5 text-center">
                                    <i class="fas fa-clipboard-list mb-3"></i>
                                    <h4 class="font-weight-bold text-dark mb-2">Active Deployments in {{ $subCategory->sub_category }}</h4>
                                    <p class="text-muted mb-0 small">
                                        Client installations are being updated. Contact technical desk for reference site visits in this zone.
                                    </p>
                                </div>
                            @endif

                        </div>
                    @empty
                        <div class="empty-clients-box rounded p-5 text-center">
                            <i class="fas fa-building mb-3"></i>
                            <h4 class="font-weight-bold text-dark mb-2">No Sub-Clusters Listed</h4>
                            <p class="text-muted mb-0 small">
                                Contact our team to view active hydraulic goods lift installations in your industrial area.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
