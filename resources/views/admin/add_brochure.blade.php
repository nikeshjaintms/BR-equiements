@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Upload Brochure PDF</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('brochures.index') }}">Brochure</a></li> /
                        <li class="breadcrumb-item active">Upload Brochure</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">New Brochure PDF</h4>
                    @include('flash_data')

                    <div id="brochureUploadError" class="alert alert-danger d-none" role="alert"></div>

                    <form id="brochureUploadForm" action="{{ route('brochures.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="uploaded_file_name" id="uploaded_file_name">

                        <div class="mb-3">
                            <label for="title" class="form-label">Title (Optional)</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" placeholder="e.g., Company Profile Brochure 2026">
                        </div>

                        <div class="mb-3">
                            <label for="file" class="form-label">Brochure PDF File <span class="text-danger">*</span></label>
                            <input type="file" name="file" id="file" class="form-control" accept="application/pdf,.pdf" required>
                            <small class="text-muted">Supported: PDF only (up to 128MB, uploaded in chunks)</small>

                            <div id="brochureUploadProgressWrap" class="mt-2 d-none">
                                <div class="progress" style="height: 20px;">
                                    <div id="brochureUploadProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                                </div>
                                <small id="brochureUploadProgressText" class="text-muted d-block mt-1">Preparing upload...</small>
                            </div>
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" checked>
                            <label for="is_active" class="form-check-label">Set as Active Brochure (deactivates other brochures)</label>
                        </div>

                        <button type="submit" id="brochureSubmitBtn" class="btn btn-primary">Upload Brochure</button>
                        <a href="{{ route('brochures.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin.partials.brochure_chunk_upload_script')

@endsection
