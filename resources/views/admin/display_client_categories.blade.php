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
                                    <th>Sector Name</th>
                                    <th>Slug / Route</th>
                                    <th style="width: 150px;">Created Date</th>
                                    <th style="width: 100px;" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($clientCategories as $index => $clientCategory)
                                <tr>
                                    <td style="color: #64748b; font-weight: 700;">{{ $index + 1 }}</td>
                                    <td>
                                        <span style="font-weight: 700; color: #182c5b; font-size: 14.5px;">{{ $clientCategory->category_name }}</span>
                                    </td>
                                    <td>
                                        <code style="background: #f1f5fa; padding: 4px 8px; border-radius: 4px; color: #0369a1; font-size: 12.5px;">{{ $clientCategory->slug }}</code>
                                    </td>
                                    <td>{{ $clientCategory->created_at ? $clientCategory->created_at->format('d M Y') : '—' }}</td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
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