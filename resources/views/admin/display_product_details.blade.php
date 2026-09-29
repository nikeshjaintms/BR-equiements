@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
                        
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Product Technical Specifications</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> / 
                        <li class="breadcrumb-item active">Specifications</li>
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
                            <h4 class="card-title mb-1">Configured Product Specifications</h4>
                            <p class="text-muted font-size-13 mb-0">Manage technical bullet points, safety details, and descriptions for product pages.</p>
                        </div>
                        <div>
                            <a href="{{ route('product_details.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i> Add Specifications
                            </a>
                        </div>
                    </div>

                    @include('flash_data')

                    <div class="table-responsive">
                        <table class="table table-hover align-middle custom-datatable">
                            <thead>
                                <tr>
                                    <th style="width: 70px;">#</th>
                                    <th>Product Model</th>
                                    <th>Overview Description</th>
                                    <th style="width: 150px;">Created Date</th>
                                    <th style="width: 100px;" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($productDetails as $index => $productDetail)
                                <tr>
                                    <td style="color: #64748b; font-weight: 700;">{{ $index + 1 }}</td>
                                    <td>
                                        <span style="font-weight: 700; color: #182c5b; font-size: 14.5px;">{{ $productDetail->getProduct->product_name ?? '—' }}</span>
                                    </td>
                                    <td style="max-width: 420px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #64748b;">
                                        {{ strip_tags($productDetail->description) }}
                                    </td>
                                    <td>{{ $productDetail->created_at ? $productDetail->created_at->format('d M Y') : '—' }}</td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('product_details.edit', $productDetail->id) }}" class="btn-action-edit" title="Edit Specifications">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('product_details.destroy', $productDetail->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete these specifications?');" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-delete" title="Delete Specifications">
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