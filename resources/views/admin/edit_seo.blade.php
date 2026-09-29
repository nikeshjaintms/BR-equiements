@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>{{ isset($isNew) && $isNew ? 'Create New Page SEO' : 'Edit SEO — ' . $pageSeo->page_label }}</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('seo.index') }}">SEO Settings</a></li> /
                        <li class="breadcrumb-item active">{{ isset($isNew) && $isNew ? 'Create' : 'Edit' }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    @include('flash_data')

                    <h4 class="card-title mb-1 text-dark fw-bold">Search Engine Optimization Tags</h4>
                    <p class="card-title-desc text-muted mb-4">
                        Update the Meta Title, Meta Description, and Search Engine index parameters for <strong>{{ $pageSeo->page_label ?? 'this page' }}</strong>.
                    </p>

                    <form action="{{ isset($isNew) && $isNew ? route('seo.store') : route('seo.update', $pageSeo->id) }}" method="POST">
                        @if(!isset($isNew) || !$isNew)
                            @method('PUT')
                        @endif
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="page_label" class="form-label fw-semibold">Page Display Name *</label>
                                <input type="text" class="form-control" name="page_label" id="page_label" value="{{ old('page_label', $pageSeo->page_label) }}" required placeholder="e.g. About Us">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="page_name" class="form-label fw-semibold">Page Slug / Route Key *</label>
                                <input type="text" class="form-control font-monospace" name="page_name" id="page_name" value="{{ old('page_name', $pageSeo->page_name) }}" {{ (!isset($isNew) || !$isNew) ? 'readonly' : 'required' }} placeholder="e.g. about_us">
                                <small class="text-muted">Unique system route key.</small>
                            </div>
                        </div>

                        <!-- Meta Title Input -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="meta_title" class="form-label fw-semibold mb-0">
                                    Meta Title (Title Tag) *
                                </label>
                                <span id="titleCounterBadge" class="char-counter-badge char-good">
                                    <span id="titleCharCount">0</span> / 60 chars (optimal: 50-60)
                                </span>
                            </div>
                            <input type="text" class="form-control form-control-lg" name="meta_title" id="meta_title" value="{{ old('meta_title', $pageSeo->meta_title) }}" required placeholder="e.g. About B. R. Equipments Pvt Ltd | Hydraulic Goods Lift Manufacturer">
                            <small class="text-muted">This is the blue clickable headline that appears in Google Search results.</small>
                        </div>

                        <!-- Meta Description Input -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="meta_description" class="form-label fw-semibold mb-0">
                                    Meta Description (Snippet Summary) *
                                </label>
                                <span id="descCounterBadge" class="char-counter-badge char-good">
                                    <span id="descCharCount">0</span> / 160 chars (optimal: 120-160)
                                </span>
                            </div>
                            <textarea class="form-control" name="meta_description" id="meta_description" rows="4" required placeholder="Concise summary of the page for search engine users...">{{ old('meta_description', $pageSeo->meta_description) }}</textarea>
                            <small class="text-muted">Appears below the title in Google search results. Keep it engaging with a strong value proposition.</small>
                        </div>

                        <!-- Meta Keywords -->
                        <div class="mb-4">
                            <label for="meta_keywords" class="form-label fw-semibold">Meta Keywords (Comma separated)</label>
                            <input type="text" class="form-control" name="meta_keywords" id="meta_keywords" value="{{ old('meta_keywords', $pageSeo->meta_keywords) }}" placeholder="e.g. hydraulic goods lift manufacturer, industrial lifts India, goods elevator">
                            <small class="text-muted">Relevant search terms and phrases for indexing.</small>
                        </div>

                        <!-- Advanced OpenGraph & Canonical (Collapsible) -->
                        <div class="accordion mb-4" id="advancedSeoAccordion">
                            <div class="accordion-item border rounded-3 overflow-hidden">
                                <h2 class="accordion-header" id="headingAdvanced">
                                    <button class="accordion-button collapsed py-2 px-3 bg-light text-dark fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdvanced" aria-expanded="false" aria-controls="collapseAdvanced">
                                        <i class="fas fa-sliders-h me-2 text-primary"></i> Advanced Social Media & Canonical Tags (Optional)
                                    </button>
                                </h2>
                                <div id="collapseAdvanced" class="accordion-collapse collapse" aria-labelledby="headingAdvanced" data-bs-parent="#advancedSeoAccordion">
                                    <div class="accordion-body bg-white">
                                        <div class="mb-3">
                                            <label for="canonical_url" class="form-label fw-semibold">Canonical URL</label>
                                            <input type="url" class="form-control" name="canonical_url" id="canonical_url" value="{{ old('canonical_url', $pageSeo->canonical_url) }}" placeholder="https://brequipments.com/about_us">
                                        </div>
                                        <div class="mb-3">
                                            <label for="og_title" class="form-label fw-semibold">Social Share Title (og:title)</label>
                                            <input type="text" class="form-control" name="og_title" id="og_title" value="{{ old('og_title', $pageSeo->og_title) }}" placeholder="Leave blank to use Meta Title">
                                        </div>
                                        <div class="mb-3">
                                            <label for="og_description" class="form-label fw-semibold">Social Share Description (og:description)</label>
                                            <textarea class="form-control" name="og_description" id="og_description" rows="2" placeholder="Leave blank to use Meta Description">{{ old('og_description', $pageSeo->og_description) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2 pt-2 border-top">
                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                <i class="fas fa-save me-1"></i> Save SEO Settings
                            </button>
                            <a href="{{ route('seo.index') }}" class="btn btn-light btn-lg px-4">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Side: Live SERP Simulation Card -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow-sm border-0 sticky-top" style="top: 90px;">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold d-flex align-items-center gap-2 text-dark">
                        <i class="fab fa-google text-danger"></i> Live Google Search Preview
                    </h5>
                    <small class="text-muted">Simulated appearance on Google desktop & mobile search</small>
                </div>
                <div class="card-body">
                    <div class="serp-preview-box">
                        <div class="serp-url-row">
                            <span class="serp-favicon">BR</span>
                            <div>
                                <div class="serp-site-name">B. R. Equipments Pvt. Ltd.</div>
                                <div class="serp-url-display" id="serpUrlPreview">
                                    https://brequipments.com/{{ $pageSeo->page_name === 'home' ? '' : ($pageSeo->page_name ?? 'about_us') }}
                                </div>
                            </div>
                        </div>
                        <a href="javascript:void(0)" class="serp-title-preview" id="serpTitlePreview">
                            {{ $pageSeo->meta_title ?? 'About B. R. Equipments Pvt Ltd | Hydraulic Goods Lift Manufacturer' }}
                        </a>
                        <div class="serp-desc-preview" id="serpDescPreview">
                            {{ $pageSeo->meta_description ?? 'Learn about B.R. Equipments Pvt Ltd, India\'s leading industrial hydraulic goods lift manufacturer since 1994. Custom engineering, installation & nationwide maintenance.' }}
                        </div>
                    </div>

                    <div class="alert alert-info mt-3 mb-0 small py-2 px-3 border-0">
                        <i class="fas fa-lightbulb me-1"></i> <strong>SEO Tip:</strong> High click-through rate (CTR) titles are concise (50–60 characters) and include your target keywords such as <em>"Hydraulic Goods Lift Manufacturer"</em>.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const titleInput = document.getElementById('meta_title');
        const descInput = document.getElementById('meta_description');
        const serpTitle = document.getElementById('serpTitlePreview');
        const serpDesc = document.getElementById('serpDescPreview');
        const titleCharCount = document.getElementById('titleCharCount');
        const descCharCount = document.getElementById('descCharCount');
        const titleBadge = document.getElementById('titleCounterBadge');
        const descBadge = document.getElementById('descCounterBadge');

        function updateTitlePreview() {
            const val = titleInput.value.trim();
            const len = titleInput.value.length;
            titleCharCount.textContent = len;
            serpTitle.textContent = val.length > 0 ? val : 'About B. R. Equipments Pvt Ltd | Hydraulic Goods Lift Manufacturer';

            if (len >= 45 && len <= 65) {
                titleBadge.className = 'char-counter-badge char-good';
            } else if (len > 65) {
                titleBadge.className = 'char-counter-badge char-over';
            } else {
                titleBadge.className = 'char-counter-badge char-warn';
            }
        }

        function updateDescPreview() {
            const val = descInput.value.trim();
            const len = descInput.value.length;
            descCharCount.textContent = len;
            serpDesc.textContent = val.length > 0 ? val : 'Learn about B.R. Equipments Pvt Ltd, India\'s leading industrial hydraulic goods lift manufacturer since 1994. Custom engineering, installation & nationwide maintenance.';

            if (len >= 120 && len <= 165) {
                descBadge.className = 'char-counter-badge char-good';
            } else if (len > 165) {
                descBadge.className = 'char-counter-badge char-over';
            } else {
                descBadge.className = 'char-counter-badge char-warn';
            }
        }

        titleInput.addEventListener('input', updateTitlePreview);
        descInput.addEventListener('input', updateDescPreview);

        // Initial trigger
        updateTitlePreview();
        updateDescPreview();
    });
</script>

@endsection
