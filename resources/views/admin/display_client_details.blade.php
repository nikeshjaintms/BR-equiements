@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
                        
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Client Deployments & Logos</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> / 
                        <li class="breadcrumb-item active">Clients</li>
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
                            <h4 class="card-title mb-1">Registered Enterprise Clients</h4>
                            <p class="text-muted font-size-13 mb-0">Manage client names, logo artwork, industry sectors, and regional clusters.</p>
                        </div>
                        <div>
                            <a href="{{ route('client_details.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i> Add Client Logo
                            </a>
                        </div>
                    </div>

                    @include('flash_data')

                    <div class="table-responsive">
                        <table class="table table-hover align-middle custom-datatable">
                            <thead>
                                <tr>
                                    <th>Client / Enterprise Name</th>
                                    <th style="width: 120px;">Logo Image</th>
                                    <th>Industry Sector</th>
                                    <th>Regional Cluster</th>
                                    <th style="width: 140px;">Created Date</th>
                                    <th style="width: 100px;" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($clientDetails as $clientDetail)
                                <tr>
                                    <td>
                                        <span style="font-weight: 700; color: #182c5b; font-size: 14.5px;">{{ $clientDetail->logo_name }}</span>
                                    </td>
                                    <td>
                                        @if(!empty($clientDetail->image))
                                            <div style="background: #ffffff; padding: 4px 8px; border-radius: 6px; border: 1.5px solid #e2e8f0; display: inline-block;">
                                                <img src="{{ asset('clients/' . $clientDetail->image) }}" alt="" height="30" style="max-width: 80px; object-fit: contain;">
                                            </div>
                                        @else
                                            <span class="badge bg-light text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge" style="background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; font-size: 12.5px;">
                                            {{ $clientDetail->getCategory->category_name ?? '—' }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $cityBadges = $clientDetail->subCategories->isNotEmpty()
                                                ? $clientDetail->subCategories
                                                : ($clientDetail->getSubcategory ? collect([$clientDetail->getSubcategory]) : collect());
                                        @endphp
                                        <div class="d-flex flex-wrap gap-1">
                                            @forelse($cityBadges as $cityBadge)
                                                <span class="badge" style="background: #f8fafc; color: #1e293b; border: 1px solid #cbd5e1; font-size: 12px;">
                                                    {{ $cityBadge->sub_category }}
                                                </span>
                                            @empty
                                                <span class="badge bg-light text-muted">—</span>
                                            @endforelse
                                        </div>
                                    </td>
                                    <td>{{ $clientDetail->created_at ? $clientDetail->created_at->format('d M Y') : '—' }}</td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('client_details.edit', $clientDetail->id) }}" class="btn-action-edit" title="Edit Client">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('client_details.destroy', $clientDetail->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this client?');" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-delete" title="Delete Client">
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