@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
                        
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Regional Manufacturing Clusters</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> / 
                        <li class="breadcrumb-item active">Industrial Clusters</li>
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
                            <h4 class="card-title mb-1">Industrial Cluster Zones</h4>
                            <p class="text-muted font-size-13 mb-0">Manage regional clusters mapped to each industry sector (Dahej, Halol, Ahmedabad, etc.).</p>
                        </div>
                        <div>
                            <a href="{{ route('client_sub_categories.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i> Add Industrial Cluster
                            </a>
                        </div>
                    </div>

                    @include('flash_data')

                    <div class="table-responsive">
                        <table class="table table-hover align-middle custom-datatable">
                            <thead>
                                <tr>
                                    <th style="width: 70px;">#</th>
                                    <th>Parent Industry Sector</th>
                                    <th>Cluster / Region Name</th>
                                    <th>Slug / Route</th>
                                    <th style="width: 150px;">Created Date</th>
                                    <th style="width: 100px;" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($clientSubCategories as $index => $clientSubCategory)
                                <tr>
                                    <td style="color: #64748b; font-weight: 700;">{{ $index + 1 }}</td>
                                    <td>
                                        <span class="badge" style="background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; font-size: 12.5px;">
                                            {{ $clientSubCategory->getCategory->category_name ?? '—' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span style="font-weight: 700; color: #182c5b; font-size: 14.5px;">{{ $clientSubCategory->sub_category }}</span>
                                    </td>
                                    <td>
                                        <code style="background: #f1f5fa; padding: 4px 8px; border-radius: 4px; color: #0369a1; font-size: 12.5px;">{{ $clientSubCategory->slug }}</code>
                                    </td>
                                    <td>{{ $clientSubCategory->created_at ? $clientSubCategory->created_at->format('d M Y') : '—' }}</td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('client_sub_categories.edit', $clientSubCategory->id) }}" class="btn-action-edit" title="Edit Cluster">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('client_sub_categories.destroy', $clientSubCategory->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this cluster?');" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-delete" title="Delete Cluster">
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