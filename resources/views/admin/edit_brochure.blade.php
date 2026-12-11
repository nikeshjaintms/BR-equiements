@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Edit Brochure PDF</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('brochures.index') }}">Brochure</a></li> /
                        <li class="breadcrumb-item active">Edit Brochure</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Update Brochure PDF</h4>
                    @include('flash_data')

                    <div id="brochureUploadError" class="alert alert-danger d-none" role="alert"></div>

                    <form id="brochureUploadForm" action="{{ route('brochures.update', $brochure->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="uploaded_file_name" id="uploaded_file_name">

                        <div class="mb-3">
                            <label for="title" class="form-label">Title (Optional)</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $brochure->title) }}">
                        </div>

                        <div class="mb-3">
                            <label for="file" class="form-label">Brochure PDF File</label>
                            @if($brochure->file && file_exists(public_path('brochures/' . $brochure->file)))
                                <div class="mb-2">
                                    <a href="{{ asset('brochures/' . $brochure->file) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-file-pdf mr-1"></i> View Current PDF
                                    </a>
                                </div>
                            @endif
                            <input type="file" name="file" id="file" class="form-control" accept="application/pdf,.pdf">
                            <small class="text-muted">Leave blank to keep the current PDF file (up to 128MB, uploaded in chunks).</small>

                            <div id="brochureUploadProgressWrap" class="mt-2 d-none">
                                <div class="progress" style="height: 20px;">
                                    <div id="brochureUploadProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                                </div>
                                <small id="brochureUploadProgressText" class="text-muted d-block mt-1">Preparing upload...</small>
                            </div>
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', $brochure->is_active) ? 'checked' : '' }}>
                            <label for="is_active" class="form-check-label">Set as Active Brochure (deactivates other brochures)</label>
                        </div>

                        <button type="submit" id="brochureSubmitBtn" class="btn btn-primary">Update Brochure</button>
                        <a href="{{ route('brochures.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin.partials.brochure_chunk_upload_script')

@endsection
