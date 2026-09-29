@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
                        
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Project Installation Gallery</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> / 
                        <li class="breadcrumb-item active">Gallery</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                        <div>
                            <h4 class="card-title mb-1">Installation Image Records</h4>
                            <p class="text-muted font-size-13 mb-0">Manage high-resolution showcase photos displayed on the main website gallery.</p>
                        </div>
                        <div>
                            <a href="{{ route('galleries.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i> Upload Installation Photo
                            </a>
                        </div>
                    </div>

                    @include('flash_data')

                    <div class="table-responsive">
                        <table class="table table-hover align-middle custom-datatable">
                            <thead>
                                <tr>
                                    <th style="width: 120px;">Image Preview</th>
                                    <th>Image Title / System Description</th>
                                    <th>File Name</th>
                                    <th style="width: 140px;">Uploaded Date</th>
                                    <th style="width: 100px;" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($galleries as $gallery)
                                <tr>
                                    <td>
                                        <div style="width: 80px; height: 54px; border-radius: 6px; overflow: hidden; border: 1.5px solid #cbd5e1; background: #0f172a;">
                                            <img src="{{ asset('gallery/' . $gallery->image) }}" alt="" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                        </div>
                                    </td>
                                    <td>
                                        <span style="font-weight: 700; color: #182c5b; font-size: 14.5px;">{{ $gallery->image_name ?? 'Hydraulic Goods Lift' }}</span>
                                    </td>
                                    <td>
                                        <code style="background: #f1f5fa; padding: 4px 8px; border-radius: 4px; color: #64748b; font-size: 12.5px;">{{ $gallery->image }}</code>
                                    </td>
                                    <td>{{ $gallery->created_at ? $gallery->created_at->format('d M Y') : '—' }}</td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('galleries.edit', $gallery->id) }}" class="btn-action-edit" title="Edit Photo">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('galleries.destroy', $gallery->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this gallery photo?');" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-delete" title="Delete Photo">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection