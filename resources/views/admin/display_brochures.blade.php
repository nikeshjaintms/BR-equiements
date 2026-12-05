@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Company Brochure</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li class="breadcrumb-item active">Brochure</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                        <div>
                            <h4 class="card-title mb-1">Uploaded Brochures (PDF)</h4>
                            <p class="text-muted font-size-13 mb-0">
                                Manage the Company Profile Brochure PDF fetched by the website header and download sections. Only one brochure can be active at a time.
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('brochures.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i> Upload Brochure PDF
                            </a>
                        </div>
                    </div>

                    @include('flash_data')

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>PDF File</th>
                                    <th>Size</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($brochures as $index => $brochure)
                                    @php
                                        $filePath = public_path('brochures/' . $brochure->file);
                                        $fileExists = !empty($brochure->file) && file_exists($filePath);
                                        $sizeLabel = $fileExists ? number_format(filesize($filePath) / 1048576, 2) . ' MB' : 'Missing';
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $brochure->title ?: 'Company Profile Brochure' }}</td>
                                        <td>
                                            @if($fileExists)
                                                <a href="{{ asset('brochures/' . $brochure->file) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-file-pdf mr-1"></i> View PDF
                                                </a>
                                            @else
                                                <span class="text-muted">File not found</span>
                                            @endif
                                        </td>
                                        <td>{{ $sizeLabel }}</td>
                                        <td>
                                            @if($brochure->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(!$brochure->is_active)
                                                <form action="{{ route('brochures.activate', $brochure->id) }}" method="POST" style="display:inline-block;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success">
                                                        <i class="fas fa-check"></i> Set Active
                                                    </button>
                                                </form>
                                            @endif
                                            <a href="{{ route('brochures.edit', $brochure->id) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('brochures.destroy', $brochure->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this brochure PDF?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            No brochures uploaded yet. Upload a PDF to display the Brochure button on the website.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
