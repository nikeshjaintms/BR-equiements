@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Edit Section Photo</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('section_galleries.index', ['section' => $section_gallery->section_key]) }}">Section Galleries</a></li> /
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-7 col-lg-9">
            <div class="card">
                <div class="card-body">
                    @include('flash_data')
                    <h4 class="card-title">Update Photo, Section &amp; Display Settings</h4>
                    <p class="card-title-desc">Replace the photo, change its section, adjust sort order, or set it as the card cover.</p>

                    <form action="{{ route('section_galleries.update', $section_gallery->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="section_key" class="form-label">Target Section *</label>
                            <select id="section_key" name="section_key" class="form-select @error('section_key') is-invalid @enderror" required>
                                @foreach ($sections as $key => $meta)
                                    <option value="{{ $key }}" {{ old('section_key', $section_gallery->section_key) === $key ? 'selected' : '' }}>
                                        {{ $meta['label'] }} ({{ $meta['group'] }})
                                    </option>
                                @endforeach
                            </select>
                            @error('section_key')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label">Caption / Photo Title</label>
                            <input id="title" name="title" type="text" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $section_gallery->title) }}">
                            @error('title')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Replace Photo (Leave empty to keep current)</label>
                            <div class="mb-2 p-2 rounded bg-light d-inline-block border">
                                <span class="d-block font-size-12 text-muted mb-1">Current Photo:</span>
                                <img src="{{ \App\Models\SectionGallery::imageUrl($section_gallery->image) }}" alt="" style="height: 80px; width: 120px; object-fit: cover; border-radius: 4px;">
                            </div>
                            <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                            @error('image')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-4">
                            <div class="col-sm-4">
                                <label for="sort_order" class="form-label">Sort Order</label>
                                <input id="sort_order" name="sort_order" type="number" min="0" class="form-control" value="{{ old('sort_order', $section_gallery->sort_order) }}">
                            </div>
                            <div class="col-sm-4 d-flex align-items-end">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="is_cover" name="is_cover" value="1" {{ old('is_cover', $section_gallery->is_cover) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_cover">Set as Card Cover</label>
                                </div>
                            </div>
                            <div class="col-sm-4 d-flex align-items-end">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $section_gallery->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Active (Visible)</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check mr-1"></i> Update Photo
                            </button>
                            <a href="{{ route('section_galleries.index', ['section' => $section_gallery->section_key]) }}" class="btn btn-secondary">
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
