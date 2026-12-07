@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Upload Popup Image</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('popups.index') }}">Popup Modal</a></li> /
                        <li class="breadcrumb-item active">Add Popup</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">New Popup Modal</h4>
                    @include('flash_data')

                    <form action="{{ route('popups.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label">Title (Optional)</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" placeholder="e.g., Special Offer or Announcement">
                        </div>

                        <div class="mb-3">
                            <label for="link" class="form-label">Redirect Link (Optional)</label>
                            <input type="url" name="link" id="link" class="form-control" value="{{ old('link') }}" placeholder="https://example.com/promo">
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Popup Image <span class="text-danger">*</span></label>
                            <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
                            <small class="text-muted">Supported: JPG, PNG, GIF, SVG, WebP (max 10MB)</small>
                        </div>

                        @include('admin.partials.popup_size_fields')

                        <div class="mb-4 form-check">
                            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" checked>
                            <label for="is_active" class="form-check-label">Set as Active Popup (deactivates other popups)</label>
                        </div>

                        <button type="submit" class="btn btn-primary">Upload Popup</button>
                        <a href="{{ route('popups.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
