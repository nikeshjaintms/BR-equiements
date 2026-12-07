@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
                        
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Product Catalog</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> / 
                        <li class="breadcrumb-item active">Products</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                        <div>
                            <h4 class="card-title mb-1">Industrial Lift Product Models</h4>
                            <p class="text-muted font-size-13 mb-0">Manage core product entries and route slugs for website pages.</p>
                        </div>
                        <div>
                            <a href="{{ route('products.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i> Add New Product
                            </a>
                        </div>
                    </div>

                    @include('flash_data')

                    <div class="table-responsive">
                        <table class="table table-hover align-middle custom-datatable">
                            <thead>
                                <tr>
                                    <th style="width: 70px;">#</th>
                                    <th>Product Name</th>
                                    <th>Images</th>
                                    <th>Slug / Route</th>
                                    <th style="width: 150px;">Created Date</th>
                                    <th style="width: 100px;" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $index => $product)
                                <tr>
                                    <td style="color: #64748b; font-weight: 700;">{{ $index + 1 }}</td>
                                    <td>
                                        <span style="font-weight: 700; color: #182c5b; font-size: 14.5px;">{{ $product->product_name }}</span>
                                    </td>
                                    <td>
                                        @if($product->images->isNotEmpty())
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="{{ $product->images->first()->image_url }}" alt="{{ $product->product_name }}" style="height: 36px; width: 48px; object-fit: cover; border-radius: 4px; border: 1px solid #e2e8f0;">
                                                <span class="badge bg-info">{{ $product->images->count() }} {{ $product->images->count() === 1 ? 'Image' : 'Images' }}</span>
                                            </div>
                                        @else
                                            <span class="badge bg-secondary">0 Images</span>
                                        @endif
                                    </td>
                                    <td>
                                        <code style="background: #f1f5fa; padding: 4px 8px; border-radius: 4px; color: #0369a1; font-size: 12.5px;">{{ $product->slug }}</code>
                                    </td>
                                    <td>{{ $product->created_at ? $product->created_at->format('d M Y') : '—' }}</td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('products.edit', $product->id) }}" class="btn-action-edit" title="Edit Product">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-delete" title="Delete Product">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection