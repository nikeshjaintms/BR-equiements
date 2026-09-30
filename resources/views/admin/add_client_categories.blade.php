@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Add Industry Sector</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('client_categories.index') }}">Industry Sectors</a></li> / 
                        <li class="breadcrumb-item active">Add Sector</li>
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
                    <h4 class="card-title">Industry Sector Information</h4>
                    <p class="card-title-desc">Enter the title of the industry sector (e.g. Pharma, Textile, Engineering).</p>

                    <form action="{{ route('client_categories.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="category_name" class="form-label">Sector Name *</label>
                            <input id="category_name" name="category_name" type="text" class="form-control @error('category_name') is-invalid @enderror" value="{{ old('category_name') }}" placeholder="e.g. Pharma Sector, Textile Industry, Engineering..." required autofocus>
                            @error('category_name')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label">Sector Hero Banner Background Image (Optional)</label>
                            <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                            <small class="text-muted d-block mt-1">Recommended: 1920x600 px high-resolution industrial banner (JPG, PNG, WebP, max 5MB). This image will appear as the background of the hero banner when this industry is viewed.</small>
                            @error('image')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check mr-1"></i> Save Sector
                            </button>
                            <a href="{{ route('client_categories.index') }}" class="btn btn-secondary">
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
