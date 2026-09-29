@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Upload Project Photo</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('galleries.index') }}">Gallery</a></li> / 
                        <li class="breadcrumb-item active">Upload Photo</li>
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
                    <h4 class="card-title">Project Installation Photo</h4>
                    <p class="card-title-desc">Upload a high-resolution photograph of a commissioned lift installation.</p>

                    <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="image_name" class="form-label">Photo Title / System Description *</label>
                            <input id="image_name" name="image_name" type="text" class="form-control @error('image_name') is-invalid @enderror" value="{{ old('image_name') }}" placeholder="e.g. Direct System on Structure, Flame Proof System..." required>
                            @error('image_name')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label">Installation Photo (JPG / PNG / WebP) *</label>
                            <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror" required>
                            <small class="text-muted d-block mt-1">Maximum file size: 10MB.</small>
                            @error('image')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-cloud-upload-alt mr-1"></i> Upload Photo
                            </button>
                            <a href="{{ route('galleries.index') }}" class="btn btn-secondary">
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
