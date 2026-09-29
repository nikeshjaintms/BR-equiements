@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Edit Industrial Cluster</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('client_sub_categories.index') }}">Clusters</a></li> / 
                        <li class="breadcrumb-item active">Edit Cluster</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-xl-7 col-lg-9">
            <div class="card">
                <div class="card-body">
                    @include('flash_data')
                    <h4 class="card-title">Edit Cluster: {{ $clientSubCategory->sub_category }}</h4>
                    <p class="card-title-desc">Update the parent industry sector or cluster name.</p>

                    <form action="{{ route('client_sub_categories.update', $clientSubCategory->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="category" class="form-label">Parent Industry Sector *</label>
                            <select id="category" name="category" class="form-select" required>
                                <option value="">Select Industry Sector</option>
                                @foreach($clientCategories as $clientCategory)
                                    <option value="{{ $clientCategory->id }}" {{ $clientCategory->id == $clientSubCategory->category ? 'selected' : '' }}>
                                        {{ $clientCategory->category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="sub_category" class="form-label">Cluster / Region Name *</label>
                            <input id="sub_category" name="sub_category" type="text" class="form-control" value="{{ $clientSubCategory->sub_category }}" required>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-check me-1"></i> Update Cluster
                            </button>
                            <a href="{{ route('client_sub_categories.index') }}" class="btn btn-secondary">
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