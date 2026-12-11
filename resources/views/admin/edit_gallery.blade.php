@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Edit Project Photo</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('galleries.index') }}">Gallery</a></li> / 
                        <li class="breadcrumb-item active">Edit Photo</li>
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
                    <h4 class="card-title">Edit Photo Title & File</h4>
                    <p class="card-title-desc">Update the caption or replace the image file.</p>

                    <form action="{{ route('galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="image_name" class="form-label">Photo Title / System Description *</label>
                            <input id="image_name" name="image_name" type="text" class="form-control @error('image_name') is-invalid @enderror" value="{{ old('image_name', $gallery->image_name) }}" required>
                            @error('image_name')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        @if($hasOrderColumns ?? false)
                        <div class="row mb-3">
                            <div class="col-sm-6 mb-2 mb-sm-0">
                                <label for="album_order" class="form-label">Gallery Card Order</label>
                                <input id="album_order" name="album_order" type="number" min="0" max="99999" class="form-control @error('album_order') is-invalid @enderror" value="{{ old('album_order', $gallery->album_order ?? 1) }}">
                                <div class="text-muted font-size-12 mt-1">Controls where this card appears on the Gallery page.</div>
                                @error('album_order')
                                    <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-6">
                                <label for="sort_order" class="form-label">Photo Order (Within Card)</label>
                                <input id="sort_order" name="sort_order" type="number" min="0" max="99999" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $gallery->sort_order ?? 1) }}">
                                <div class="text-muted font-size-12 mt-1">Lowest order photo becomes the card cover image.</div>
                                @error('sort_order')
                                    <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        @endif

                        <div class="mb-4">
                            <label for="image" class="form-label">Replace Image (Leave empty to keep current photo)</label>
                            @if(!empty($gallery->image))
                                <div class="mb-2 p-2 rounded bg-light d-inline-block border">
                                    <span class="d-block font-size-12 text-muted mb-1">Current Photo:</span>
                                    <img src="{{ asset('gallery/' . $gallery->image) }}" alt="" style="height: 60px; width: 90px; object-fit: cover; border-radius: 4px;">
                                </div>
                            @endif
                            <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror">
                            @error('image')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check mr-1"></i> Update Photo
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