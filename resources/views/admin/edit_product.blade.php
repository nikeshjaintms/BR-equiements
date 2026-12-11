@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Edit Catalog Product & SEO</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('products.index') }}">Products</a></li> / 
                        <li class="breadcrumb-item active">Edit Product</li>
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

                    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- 1. Basic Product Info -->
                        <div class="mb-4 pb-3 border-bottom">
                            <h4 class="card-title text-dark fw-bold mb-1">Product Details</h4>
                            <p class="card-title-desc text-muted mb-3">Update product name and primary route URL identifier.</p>

                            <div class="mb-3">
                                <label for="product_name" class="form-label fw-semibold">Product Name *</label>
                                <input id="product_name" name="product_name" type="text" class="form-control form-control-lg" value="{{ old('product_name', $product->product_name) }}" required>
                                <small class="text-muted">Slug: <code>/product/{{ $product->slug }}</code></small>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label fw-semibold">Product Description</label>
                                <textarea id="description" name="description" class="form-control" rows="4" placeholder="Enter detailed product overview / description...">{{ old('description', $product->description) }}</textarea>
                                <small class="text-muted">Displayed in the Product Overview section on the product page.</small>
                            </div>
                        </div>

                        @include('admin.partials.product_images_fields', ['product' => $product])

                        <!-- 2. SEO & Metadata Section -->
                        <div class="mb-4">
                            <h4 class="card-title text-dark fw-bold mb-1 d-flex align-items-center gap-2">
                                <i class="fas fa-search-dollar text-primary"></i> Product SEO & Search Metadata
                            </h4>
                            <p class="card-title-desc text-muted mb-4">Configure the Google Search title, snippet description, and keywords for this product page.</p>

                            <!-- Meta Title -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="meta_title" class="form-label fw-semibold mb-0">
                                        Meta Title (Search Engine Title)
                                    </label>
                                    <span id="titleCounterBadge" class="char-counter-badge char-good">
                                        <span id="titleCharCount">0</span> / 60 chars (optimal: 50-60)
                                    </span>
                                </div>
                                <input type="text" class="form-control" name="meta_title" id="meta_title" value="{{ old('meta_title', $product->meta_title ?? ($seo->meta_title ?? 'Industrial Hydraulic Goods Lift Manufacturer | B.R. Equipments')) }}" placeholder="e.g. Industrial Hydraulic Goods Lift Manufacturer | B.R. Equipments">
                                <small class="text-muted">The main clickable blue headline in Google search results.</small>
                            </div>

                            <!-- Meta Description -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="meta_description" class="form-label fw-semibold mb-0">
                                        Meta Description (Snippet Summary)
                                    </label>
                                    <span id="descCounterBadge" class="char-counter-badge char-good">
                                        <span id="descCharCount">0</span> / 160 chars (optimal: 120-160)
                                    </span>
                                </div>
                                <textarea class="form-control" name="meta_description" id="meta_description" rows="3" placeholder="e.g. Custom Hydraulic Goods Lifts built for heavy industrial loads (500 kg to 25 Tons). Low maintenance, power-efficient, & flameproof options. Request a quote today!">{{ old('meta_description', $product->meta_description ?? ($seo->meta_description ?? 'Custom Hydraulic Goods Lifts built for heavy industrial loads (500 kg to 25 Tons). Low maintenance, power-efficient, & flameproof options. Request a quote today!')) }}</textarea>
                                <small class="text-muted">Summary snippet shown beneath the title in search engine results.</small>
                            </div>

                            <!-- Meta Keywords -->
                            <div class="mb-3">
                                <label for="meta_keywords" class="form-label fw-semibold">Meta Keywords (Comma separated)</label>
                                <input type="text" class="form-control" name="meta_keywords" id="meta_keywords" value="{{ old('meta_keywords', $product->meta_keywords ?? ($seo->meta_keywords ?? 'industrial hydraulic goods lift manufacturer, hydraulic goods lift, custom material hoist, 25 ton lift, flameproof lift')) }}" placeholder="e.g. hydraulic goods lift, industrial material hoist, 25 ton lift, flameproof lift">
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2 pt-3 border-top">
                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                <i class="fas fa-save me-1"></i> Update Product & SEO
                            </button>
                            <a href="{{ route('products.index') }}" class="btn btn-light btn-lg px-4">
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
                    <small class="text-muted">Simulated appearance on Google search results</small>
                </div>
                <div class="card-body">
                    <div class="serp-preview-box">
                        <div class="serp-url-row">
                            <span class="serp-favicon">BR</span>
                            <div>
                                <div class="serp-site-name">B. R. Equipments Pvt. Ltd.</div>
                                <div class="serp-url-display" id="serpUrlPreview">
                                    https://brequipments.com/product/<span id="serpSlugPreview">{{ $product->slug }}</span>
                                </div>
                            </div>
                        </div>
                        <a href="javascript:void(0)" class="serp-title-preview" id="serpTitlePreview">
                            {{ $product->meta_title ?? ($seo->meta_title ?? 'Industrial Hydraulic Goods Lift Manufacturer | B.R. Equipments') }}
                        </a>
                        <div class="serp-desc-preview" id="serpDescPreview">
                            {{ $product->meta_description ?? ($seo->meta_description ?? 'Custom Hydraulic Goods Lifts built for heavy industrial loads (500 kg to 25 Tons). Low maintenance, power-efficient, & flameproof options. Request a quote today!') }}
                        </div>
                    </div>

                    <div class="alert alert-info mt-3 mb-0 small py-2 px-3 border-0">
                        <i class="fas fa-lightbulb me-1"></i> <strong>SEO Tip:</strong> High click-through rate (CTR) titles are concise (50–60 characters) and include your target keywords such as <em>"Industrial Hydraulic Goods Lift Manufacturer"</em>.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const productNameInput = document.getElementById('product_name');
        const titleInput = document.getElementById('meta_title');
        const descInput = document.getElementById('meta_description');
        const serpTitle = document.getElementById('serpTitlePreview');
        const serpDesc = document.getElementById('serpDescPreview');
        const serpSlug = document.getElementById('serpSlugPreview');
        const titleCharCount = document.getElementById('titleCharCount');
        const descCharCount = document.getElementById('descCharCount');
        const titleBadge = document.getElementById('titleCounterBadge');
        const descBadge = document.getElementById('descCounterBadge');

        function slugify(text) {
            return text.toString().toLowerCase().trim()
                .replace(/\s+/g, '-')
                .replace(/[^\w\-]+/g, '')
                .replace(/\-\-+/g, '-');
        }

        function updateTitlePreview() {
            let val = titleInput.value.trim();
            if (!val && productNameInput.value.trim()) {
                val = productNameInput.value.trim() + ' | B. R. Equipments Pvt Ltd';
            }
            const len = titleInput.value.length;
            titleCharCount.textContent = len;
            serpTitle.textContent = val.length > 0 ? val : 'Industrial Hydraulic Goods Lift Manufacturer | B.R. Equipments';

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
            serpDesc.textContent = val.length > 0 ? val : 'Custom Hydraulic Goods Lifts built for heavy industrial loads (500 kg to 25 Tons). Low maintenance, power-efficient, & flameproof options. Request a quote today!';

            if (len >= 120 && len <= 165) {
                descBadge.className = 'char-counter-badge char-good';
            } else if (len > 165) {
                descBadge.className = 'char-counter-badge char-over';
            } else {
                descBadge.className = 'char-counter-badge char-warn';
            }
        }

        function updateSlugPreview() {
            const val = productNameInput.value.trim();
            if (val) {
                serpSlug.textContent = slugify(val);
            }
        }

        productNameInput.addEventListener('input', updateSlugPreview);
        titleInput.addEventListener('input', updateTitlePreview);
        descInput.addEventListener('input', updateDescPreview);

        // Initial trigger
        updateTitlePreview();
        updateDescPreview();
    });
</script>

@endsection