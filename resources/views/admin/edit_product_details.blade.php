@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Edit Product Specifications</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('product_details.index') }}">Specifications</a></li> / 
                        <li class="breadcrumb-item active">Edit Specs</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-xl-9 col-lg-11">
            <div class="card">
                <div class="card-body">
                    @include('flash_data')
                    <h4 class="card-title">Edit Technical Specifications</h4>
                    <p class="card-title-desc">Update product copy, engineering capabilities, or bullet points.</p>

                    <form action="{{ route('product_details.update', $productDetail->id) }}" method="POST">
                        @method('PUT')
                        @csrf
                        
                        <div class="mb-3">
                            <label for="product" class="form-label">Product Model *</label>
                            <select id="product" name="product" class="form-select" required>
                                <option value="">Select Product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" @if ($productDetail->product == $product->id) selected @endif>
                                        {{ $product->product_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Introductory Paragraph / Summary *</label>
                            <textarea class="form-control" name="description" id="description" rows="4" required>{!! $productDetail->description !!}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="tinymce" class="form-label">Key Details & Engineering Points (Bullet Points / Paragraphs)</label>
                            <p class="text-muted fs-7 mb-2">Each bullet point or paragraph entered here will automatically be styled with an icon badge on the product page under <strong>"Key Details of Our Product"</strong>.</p>
                            <textarea name="meta_description" id="tinymce" cols="30" rows="12" class="form-control">{!! $productDetail->meta_description !!}</textarea>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-check me-1"></i> Update Specifications
                            </button>
                            <a href="{{ route('product_details.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
