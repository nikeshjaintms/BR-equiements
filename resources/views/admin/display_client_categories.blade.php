@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
                        
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Industry Sectors</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> / 
                        <li class="breadcrumb-item active">Industry Sectors</li>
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
                            <h4 class="card-title mb-1">Registered Industry Sectors</h4>
                            <p class="text-muted font-size-13 mb-0">Manage industry categories for client grouping (Pharma, Textile, Chemical, etc.).</p>
                        </div>
                        <div>
                            <a href="{{ route('client_categories.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i> Add Industry Sector
                            </a>
                        </div>
                    </div>

                    @include('flash_data')

                    <div class="table-responsive">
                        <table class="table table-hover align-middle custom-datatable">
                            <thead>
                                <tr>
                                    <th style="width: 70px;">#</th>
                                    <th style="width: 140px;">Banner Background</th>
                                    <th>Sector Name</th>
                                    <th>Slug / Route</th>
                                    <th style="width: 130px;">Created Date</th>
                                    <th style="width: 100px;" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($clientCategories as $index => $clientCategory)
                                <tr>
                                    <td style="color: #64748b; font-weight: 700;">{{ $index + 1 }}</td>
                                    <td>
                                        <div style="width: 110px; height: 50px; border-radius: 6px; overflow: hidden; border: 1.5px solid #cbd5e1; background: #0f172a; position: relative;">
                                            @if($clientCategory->image && file_exists(public_path('uploads/client_categories/' . $clientCategory->image)))
                                                <img src="{{ asset('uploads/client_categories/' . $clientCategory->image) }}" alt="" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                            @else
                                                <div class="d-flex align-items-center justify-content-center h-100 text-muted" style="font-size: 11px; background: #1e293b; color: #94a3b8 !important;">
                                                    <i class="fas fa-image mr-1"></i> Default
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span style="font-weight: 700; color: #182c5b; font-size: 14.5px;">{{ $clientCategory->category_name }}</span>
                                    </td>
                                    <td>
                                        <code style="background: #f1f5fa; padding: 4px 8px; border-radius: 4px; color: #0369a1; font-size: 12.5px;">/our_clients/{{ $clientCategory->slug }}</code>
                                    </td>
                                    <td>{{ $clientCategory->created_at ? $clientCategory->created_at->format('d M Y') : '—' }}</td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('our_clients', $clientCategory->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View Page" style="padding: 4px 8px; border-radius: 6px;">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                            <a href="{{ route('client_categories.edit', $clientCategory->id) }}" class="btn-action-edit" title="Edit Sector">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('client_categories.destroy', $clientCategory->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this sector?');" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-delete" title="Delete Sector">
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