@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Edit Popup Image</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('popups.index') }}">Popup Modal</a></li> /
                        <li class="breadcrumb-item active">Edit Popup</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Update Popup Modal</h4>
                    @include('flash_data')

                    <form action="{{ route('popups.update', $popup->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label">Title (Optional)</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $popup->title) }}">
                        </div>

                        <div class="mb-3">
                            <label for="link" class="form-label">Redirect Link (Optional)</label>
                            <input type="url" name="link" id="link" class="form-control" value="{{ old('link', $popup->link) }}">
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Popup Image</label>
                            @if($popup->image)
                                <div class="mb-2">
                                    <img src="{{ asset('popup/' . $popup->image) }}" alt="{{ $popup->title ?? 'Popup' }}" style="max-height: 140px; border-radius: 4px;">
                                </div>
                            @endif
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                            <small class="text-muted">Leave blank to keep the current image.</small>
                        </div>

                        @include('admin.partials.popup_size_fields', ['popup' => $popup])

                        <div class="mb-4 form-check">
                            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', $popup->is_active) ? 'checked' : '' }}>
                            <label for="is_active" class="form-check-label">Set as Active Popup (deactivates other popups)</label>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Popup</button>
                        <a href="{{ route('popups.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
