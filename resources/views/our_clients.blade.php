@extends('layouts.layout')
@section('content')

@php
    $cityNameMap = [];
    foreach ($allCities as $city) {
        $cityNameMap[$city['slug']] = $city['name'];
    }

    $selectedCityNames = array_values(array_filter(array_map(fn($s) => $cityNameMap[$s] ?? null, $selectedCitySlugs)));
    $cityLabelText = empty($selectedCityNames) ? 'All Cities' : $selectedCityNames[0];

    $initialVisibleCount = $allClients->filter(function ($c) use ($selectedCitySlugs) {
        return empty($selectedCitySlugs) || !empty(array_intersect($c->city_slugs ?? [$c->city_slug], $selectedCitySlugs));
    })->count();

    $initialHeading = $cityLabelText;
@endphp

<!-- =========================================================
     1. HERO SECTOR BANNER
     ========================================================= -->
<section id="clientHeroBanner" class="client-hero-banner position-relative py-5 overflow-hidden">
    <div class="client-gear-watermark" id="clientGearWatermark"></div>
    <div class="container-fluid px-xl-5 px-lg-4 px-3">
        <div class="row align-items-center">
            <div class="col-lg-9">
                <span class="client-hero-badge d-inline-flex align-items-center font-weight-bold text-uppercase py-1 px-3 rounded mb-3">
                    <i class="fas fa-building mr-2"></i> PROVEN INDUSTRIAL DEPLOYMENTS • 3000+ CUSTOMER UNITS
                </span>
                <h1 class="client-hero-title mb-3" id="clientsHeroTitle">
                    Clients
                </h1>
                <div class="client-breadcrumb-nav d-flex align-items-center small text-light" style="gap: 8px;">
                    <a href="{{ route('home') }}"><i class="fas fa-home mr-1"></i> Home</a>
                    <span>/</span>
                    <span class="text-white font-weight-bold" id="clientsBreadcrumbCurrent">Our Clients</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     2. MAIN CLIENT SHOWCASE (LEFT MULTI-SELECT CITY DROPDOWN + INDUSTRY PILLS)
     ========================================================= -->
<section class="clients-main-section bg-white py-5">
    <div class="container-fluid px-xl-5 px-lg-4 px-3">
        <div class="row">

            <!-- Left Sidebar: City Filter List -->
            <div class="col-xl-3 col-lg-4 col-md-12 mb-4 mb-lg-0">
                <div class="cluster-sidebar-card rounded p-4">
                    <div class="cluster-sidebar-title font-weight-bold text-uppercase pb-2 mb-3 small">
                        <i class="fas fa-map-marker-alt text-danger mr-1"></i> Filter by City
                    </div>

                    <ul class="cluster-nav-list nav flex-column cluster-city-scroll" id="cityNavList" style="gap: 8px;">
                        <li class="nav-item">
                            <a href="javascript:void(0)"
                               role="button"
                               id="cityAllNavBtn"
                               class="cluster-nav-link nav-link d-flex align-items-center justify-content-between py-2 px-3 rounded font-weight-bold {{ empty($selectedCitySlugs) ? 'active' : '' }}">
                                <span>All Cities</span>
                                <i class="fas fa-chevron-right ml-2"></i>
                            </a>
                        </li>
                        @foreach($allCities as $city)
                            @php $isActiveCity = in_array($city['slug'], $selectedCitySlugs, true); @endphp
                            <li class="nav-item">
                                <a href="javascript:void(0)"
                                   role="button"
                                   class="cluster-nav-link nav-link city-nav-btn d-flex align-items-center justify-content-between py-2 px-3 rounded font-weight-bold {{ $isActiveCity ? 'active' : '' }}"
                                   data-city-slug="{{ $city['slug'] }}"
                                   data-city-name="{{ $city['name'] }}">
                                    <span>{{ $city['name'] }}</span>
                                    <i class="fas fa-chevron-right ml-2"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>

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

            <!-- Right Content: Industry-Wise Grouped Client Showcase -->
            <div class="col-xl-9 col-lg-8 col-md-12">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4 pb-2 border-bottom">
                    <div>
                        <span class="text-danger font-weight-bold text-uppercase small" style="letter-spacing: 1px;">
                            INSTALLED CLIENT BASE
                        </span>
                        <h3 class="font-weight-bold mb-0 mt-1" id="clientsMainHeading" style="font-size: 24px; color: var(--text-heading);">
                            {{ $initialHeading }}
                        </h3>
                    </div>
                    <span class="client-count-badge">
                        <i class="fas fa-check-circle text-success mr-1"></i>
                        <span id="clientsCountNum">{{ $initialVisibleCount }}</span> Verified Installations
                    </span>
                </div>

                @if($allClients->count() > 0)
                    <div id="industryGroupsWrap">
                        @foreach($allClientCategories as $cat)
                            @php
                                $industryClients = $allClients->where('industry_slug', $cat->slug);
                                $visibleInGroup = $industryClients->filter(function ($c) use ($selectedCitySlugs) {
                                    return empty($selectedCitySlugs) || !empty(array_intersect($c->city_slugs ?? [$c->city_slug], $selectedCitySlugs));
                                })->count();
                            @endphp
                            @if($industryClients->count() > 0)
                                <div class="industry-group-section mb-4"
                                     data-industry-group="{{ $cat->slug }}"
                                     @if($visibleInGroup === 0) style="display: none;" @endif>
                                    <div class="industry-group-header d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 pb-2">
                                        <h4 class="industry-group-title font-weight-bold mb-0">
                                            <i class="fas fa-industry text-danger mr-2"></i>{{ $cat->category_name }}
                                        </h4>
                                        <span class="industry-group-count">
                                            <span class="industry-group-count-num">{{ $visibleInGroup }}</span>
                                            <span class="industry-group-count-label">{{ $visibleInGroup === 1 ? 'Client' : 'Clients' }}</span>
                                        </span>
                                    </div>
                                    <div class="client-logos-grid">
                                        @foreach($industryClients as $client)
                                            @php
                                                $clientSlugs = $client->city_slugs ?? [$client->city_slug];
                                                $isHidden = !empty($selectedCitySlugs) && empty(array_intersect($clientSlugs, $selectedCitySlugs));
                                            @endphp
                                            <div class="client-card-item rounded p-3 text-center d-flex flex-column align-items-center justify-content-center client-filter-card"
                                                 data-cities="{{ implode(',', $clientSlugs) }}"
                                                 @if($isHidden) style="display: none !important;" @endif>
                                                <div class="client-card-img-wrap w-100 d-flex align-items-center justify-content-center mb-2">
                                                    @if(!empty($client->image))
                                                        <img src="{{ asset('clients/' . $client->image) }}" alt="{{ $client->logo_name }}" onerror="this.src='{{ asset('img/logo/vertis_logo_new.png') }}'">
                                                    @else
                                                        <img src="{{ asset('img/logo/vertis_logo_new.png') }}" alt="{{ $client->logo_name }}">
                                                    @endif
                                                </div>
                                                <h4 class="client-card-name mb-1">{{ $client->logo_name }}</h4>
                                                <span class="client-card-industry-tag"><i class="fas fa-map-marker-alt text-danger mr-1"></i>{{ $client->city_name }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <div id="clientsEmptyFilterMsg" class="empty-clients-box rounded p-5 text-center" style="display: none;">
                        <i class="fas fa-clipboard-list mb-3"></i>
                        <h4 class="font-weight-bold text-dark mb-2">No Installations Match This City</h4>
                        <p class="text-muted mb-0 small">Try choosing another city or click All Cities on the left.</p>
                    </div>
                @else
                    <div class="empty-clients-box rounded p-5 text-center">
                        <i class="fas fa-building mb-3"></i>
                        <h4 class="font-weight-bold text-dark mb-2">Client Installations Coming Soon</h4>
                        <p class="text-muted mb-0 small">
                            Contact our team to view active hydraulic goods lift installations in your area.
                        </p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var activeCities = @json($selectedCitySlugs);

    var allCitiesBtn = document.getElementById('cityAllNavBtn');
    var cityNavBtns = Array.prototype.slice.call(document.querySelectorAll('.city-nav-btn'));
    var industryGroups = document.querySelectorAll('.industry-group-section');
    var headingEl = document.getElementById('clientsMainHeading');
    var countEl = document.getElementById('clientsCountNum');
    var emptyMsg = document.getElementById('clientsEmptyFilterMsg');

    function getSelectedCityName() {
        if (!activeCities.length) return 'All Cities';
        for (var i = 0; i < cityNavBtns.length; i++) {
            if (cityNavBtns[i].getAttribute('data-city-slug') === activeCities[0]) {
                return cityNavBtns[i].getAttribute('data-city-name');
            }
        }
        return 'All Cities';
    }

    function updateCityNavActiveState() {
        if (allCitiesBtn) {
            allCitiesBtn.classList.toggle('active', activeCities.length === 0);
        }
        cityNavBtns.forEach(function(btn) {
            var slug = btn.getAttribute('data-city-slug');
            btn.classList.toggle('active', activeCities.indexOf(slug) !== -1);
        });
    }

    function applyFilters() {
        updateCityNavActiveState();

        var visibleCount = 0;
        industryGroups.forEach(function(group) {
            var groupVisible = 0;
            var groupCards = group.querySelectorAll('.client-filter-card');
            groupCards.forEach(function(card) {
                var cSlugs = (card.getAttribute('data-cities') || '').split(',').filter(Boolean);
                var cityMatch = (!activeCities.length || cSlugs.indexOf(activeCities[0]) !== -1);
                if (cityMatch) {
                    card.style.removeProperty('display');
                    groupVisible++;
                    visibleCount++;
                } else {
                    card.style.setProperty('display', 'none', 'important');
                }
            });

            group.style.display = groupVisible > 0 ? 'block' : 'none';
            var groupCountEl = group.querySelector('.industry-group-count-num');
            var groupLabelEl = group.querySelector('.industry-group-count-label');
            if (groupCountEl) {
                groupCountEl.textContent = groupVisible;
            }
            if (groupLabelEl) {
                groupLabelEl.textContent = groupVisible === 1 ? 'Client' : 'Clients';
            }
        });

        if (emptyMsg) {
            emptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
        }
        if (countEl) {
            countEl.textContent = visibleCount;
        }
        if (headingEl) {
            headingEl.textContent = getSelectedCityName();
        }

        if (window.history && window.history.replaceState) {
            var url = new URL(window.location.href);
            if (!activeCities.length) {
                url.searchParams.delete('city');
            } else {
                url.searchParams.set('city', activeCities[0]);
            }
            url.searchParams.delete('industry');
            window.history.replaceState({}, '', url.toString());
        }
    }

    if (allCitiesBtn) {
        allCitiesBtn.addEventListener('click', function() {
            activeCities = [];
            applyFilters();
        });
    }

    cityNavBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            var slug = btn.getAttribute('data-city-slug');
            activeCities = [slug];
            applyFilters();
        });
    });

    applyFilters();
});
</script>

@endsection
