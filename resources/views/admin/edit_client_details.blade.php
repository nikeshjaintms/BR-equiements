@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Edit Client Deployment</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('client_details.index') }}">Clients</a></li> / 
                        <li class="breadcrumb-item active">Edit Client</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-xl-8 col-lg-10">
            <div class="card">
                <div class="card-body">
                    @include('flash_data')
                    <h4 class="card-title">Edit Client: {{ $clientDetail->logo_name }}</h4>
                    <p class="card-title-desc">Update client name, industry sector, cluster, or replace the logo file.</p>

                    <form action="{{ route('client_details.update', $clientDetail->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="category" class="form-label">Industry Sector *</label>
                            <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="">Select Industry Sector</option>
                                @foreach($clientCategories as $clientCategory)
                                    <option value="{{ $clientCategory->id }}" {{ (old('category', $clientDetail->category) == $clientCategory->id) ? 'selected' : '' }}>
                                        {{ $clientCategory->category_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="sub_category" class="form-label">Regional Manufacturing Cluster / Zone *</label>
                            <select id="sub_category" name="sub_category" class="form-select @error('sub_category') is-invalid @enderror" required>
                                <option value="">Select Industrial Cluster</option>
                                @foreach($clientSubCategories as $clientSubCategory)
                                    <option value="{{ $clientSubCategory->id }}" {{ (old('sub_category', $clientDetail->sub_category) == $clientSubCategory->id) ? 'selected' : '' }}>
                                        {{ $clientSubCategory->sub_category }}
                                    </option>
                                @endforeach
                            </select>
                            @error('sub_category')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="logo_name" class="form-label">Client / Company Name *</label>
                            <input id="logo_name" name="logo_name" type="text" class="form-control @error('logo_name') is-invalid @enderror" value="{{ old('logo_name', $clientDetail->logo_name) }}" required>
                            @error('logo_name')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label">Replace Logo Image (Leave empty to keep existing)</label>
                            @if(!empty($clientDetail->image))
                                <div class="mb-2 p-2 rounded bg-light d-inline-block border">
                                    <span class="d-block font-size-12 text-muted mb-1">Current Logo:</span>
                                    <img src="{{ asset('clients/' . $clientDetail->image) }}" alt="" height="40" style="max-width: 120px; object-fit: contain;">
                                </div>
                            @endif
                            <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror">
                            @error('image')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-flex align-items-center gap-2 pt-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check mr-1"></i> Update Client Record
                            </button>
                            <a href="{{ route('client_details.index') }}" class="btn btn-secondary">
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