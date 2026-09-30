@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Edit Industry Sector</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('client_categories.index') }}">Industry Sectors</a></li> / 
                        <li class="breadcrumb-item active">Edit Sector</li>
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
                    <h4 class="card-title">Edit Sector: {{ $clientCategory->category_name }}</h4>
                    <p class="card-title-desc">Update the sector title and route slug.</p>

                    <form action="{{ route('client_categories.update', $clientCategory->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="category_name" class="form-label">Sector Name *</label>
                            <input id="category_name" name="category_name" type="text" class="form-control @error('category_name') is-invalid @enderror" value="{{ old('category_name', $clientCategory->category_name) }}" required>
                            @error('category_name')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label">Sector Hero Banner Background Image</label>
                            
                            @if($clientCategory->image && file_exists(public_path('uploads/client_categories/' . $clientCategory->image)))
                                <div class="mb-2 p-2 border rounded bg-light" style="max-width: 480px;">
                                    <div class="text-muted small mb-1 font-weight-bold">Current Background Image:</div>
                                    <div style="height: 140px; border-radius: 6px; overflow: hidden; position: relative;">
                                        <img src="{{ asset('uploads/client_categories/' . $clientCategory->image) }}" alt="" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                    </div>
                                </div>
                            @endif

                            <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                            <small class="text-muted d-block mt-1">Recommended: 1920x600 px high-resolution industrial banner (JPG, PNG, WebP, max 5MB). Uploading a new image will replace the current one.</small>
                            @error('image')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check mr-1"></i> Update Sector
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