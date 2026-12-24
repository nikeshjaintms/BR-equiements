@extends('admin.layouts.layout')
@section('content')

<!-- 1. EXECUTIVE WELCOME BANNER -->
<div class="admin-welcome-banner">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h1 class="admin-welcome-title">
                B. R. Equipments Management Dashboard
            </h1>
            <p class="admin-welcome-sub">
                Manage industrial product catalogs, client sector deployments, regional manufacturing clusters, and project installation galleries.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            {{-- <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-secondary" style="font-weight: 600; border-radius: 6px; padding: 9px 16px; font-size: 13px;">
                <i class="fas fa-external-link-alt me-1"></i> View Live Site
            </a> --}}
            <a href="{{ route('products.create') }}" class="btn btn-primary" style="font-weight: 700; border-radius: 6px; padding: 9px 16px; font-size: 13px;">
                <i class="fas fa-plus me-1"></i> Add Product
            </a>
            <button type="button" class="btn btn-dark ms-2" data-bs-toggle="modal" data-bs-target="#runCommandModal" style="font-weight: 700; border-radius: 6px; padding: 9px 16px; font-size: 13px;">
                <i class="fas fa-terminal me-1"></i> Run Command
            </button>
        </div>
    </div>
</div>

<!-- 2. 4 KEY PERFORMANCE METRICS -->
<div class="row">
    <!-- Products -->
    <div class="col-xl-3 col-md-6">
        <div class="kpi-card">
            <div>
                <div class="kpi-card-num">{{ $productsCount ?? 1 }}</div>
                <div class="kpi-card-title">Catalog Products</div>
                <a href="{{ route('products.index') }}" class="text-danger font-size-12 font-weight-bold" style="text-decoration: none; font-weight: 700;">
                    Manage Products →
                </a>
            </div>
            <div class="kpi-icon-box kpi-icon-red">
                <i class="fas fa-boxes"></i>
            </div>
        </div>
    </div>

    <!-- Industry Sectors -->
    <div class="col-xl-3 col-md-6">
        <div class="kpi-card">
            <div>
                <div class="kpi-card-num">{{ $clientCategoriesCount ?? 9 }}</div>
                <div class="kpi-card-title">Industry Sectors</div>
                <a href="{{ route('client_categories.index') }}" class="text-dark font-size-12 font-weight-bold" style="text-decoration: none; font-weight: 700;">
                    View 9 Sectors →
                </a>
            </div>
            <div class="kpi-icon-box kpi-icon-slate">
                <i class="fas fa-th-large"></i>
            </div>
        </div>
    </div>

    <!-- Industrial Clusters -->
    <div class="col-xl-3 col-md-6">
        <div class="kpi-card">
            <div>
                <div class="kpi-card-num">{{ $clientSubCategoriesCount ?? 13 }}</div>
                <div class="kpi-card-title">Industrial Clusters</div>
                <a href="{{ route('client_sub_categories.index') }}" class="text-dark font-size-12 font-weight-bold" style="text-decoration: none; font-weight: 700;">
                    Manage Zones →
                </a>
            </div>
            <div class="kpi-icon-box kpi-icon-slate">
                <i class="fas fa-map-marker-alt"></i>
            </div>
        </div>
    </div>

    <!-- Gallery Photos -->
    <div class="col-xl-3 col-md-6">
        <div class="kpi-card">
            <div>
                <div class="kpi-card-num">{{ $galleriesCount ?? 10 }}</div>
                <div class="kpi-card-title">Gallery Photos</div>
                <a href="{{ route('galleries.index') }}" class="text-danger font-size-12 font-weight-bold" style="text-decoration: none; font-weight: 700;">
                    Manage Gallery →
                </a>
            </div>
            <div class="kpi-icon-box kpi-icon-red">
                <i class="fas fa-camera"></i>
            </div>
        </div>
    </div>
</div>

<!-- 3. DASHBOARD MANAGEMENT SECTIONS -->
<div class="row">
    
    <!-- Left Column: Quick Action Shortcuts & System Health -->
    <div class="col-xl-5 col-lg-6">
        <div class="card">
            <div class="card-header bg-white border-bottom py-3">
                <strong style="color: #0f172a; font-size: 14.5px;"><i class="fas fa-bolt text-danger me-2"></i>Quick Management Shortcuts</strong>
            </div>
            <div class="card-body">
                <a href="{{ route('products.create') }}" class="quick-action-btn">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-boxes action-icon"></i>
                        <span>Add New Industrial Lift Product</span>
                    </div>
                    <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
                </a>

                <a href="{{ route('product_details.create') }}" class="quick-action-btn">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-file-alt action-icon"></i>
                        <span>Configure Technical Specifications</span>
                    </div>
                    <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
                </a>

                <a href="{{ route('client_details.create') }}" class="quick-action-btn">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-plus action-icon"></i>
                        <span>Upload Client Logo</span>
                    </div>
                    <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
                </a>

                <a href="{{ route('galleries.create') }}" class="quick-action-btn">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-cloud-upload-alt action-icon"></i>
                        <span>Upload New Project Photo</span>
                    </div>
                    <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
                </a>
            </div>
        </div>

        <!-- System Overview -->
        <div class="card">
            <div class="card-header bg-white border-bottom py-3">
                <strong style="color: #0f172a; font-size: 14.5px;"><i class="fas fa-server text-muted me-2"></i>Platform Information</strong>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Application</span>
                    <span style="font-weight: 700; color: #0f172a;">B. R. Equipments CMS</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Active Theme</span>
                    <span class="badge bg-light text-dark border">Clean Minimalist Light</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Total Client Deployments</span>
                    <span style="font-weight: 700; color: #0f172a;">{{ $clientDetailsCount ?? 35 }} Units</span>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span class="text-muted">Server Status</span>
                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Active</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Recent Client Deployments -->
    <div class="col-xl-7 col-lg-6">
        <div class="card">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <strong style="color: #0f172a; font-size: 14.5px;"><i class="fas fa-building text-danger me-2"></i>Recent Client Deployments</strong>
                <a href="{{ route('client_details.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 6px; font-weight: 600; font-size: 12px;">
                    View All ({{ $clientDetailsCount ?? 35 }})
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle table-nowrap mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Client / Enterprise</th>
                                <th>Logo Preview</th>
                                <th>Cluster Location</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($recentClients) && count($recentClients) > 0)
                                @foreach($recentClients as $client)
                                    <tr>
                                        <td>
                                            <span style="font-weight: 700; color: #0f172a;">{{ $client->logo_name }}</span>
                                        </td>
                                        <td>
                                            @if(!empty($client->image))
                                                <img src="{{ asset('clients/' . $client->image) }}" alt="" height="30" style="max-width: 65px; object-fit: contain;">
                                            @else
                                                <span class="badge bg-light text-muted">No Image</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge" style="background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1;">
                                                {{ $client->getSubCategory->sub_category ?? 'Industrial Cluster' }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('client_details.edit', $client->id) }}" class="btn-action-edit" title="Edit" style="width: 30px; height: 30px; font-size: 12px;">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        No recent client records found.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Installation Gallery Snapshot -->
        <div class="card">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <strong style="color: #0f172a; font-size: 14.5px;"><i class="fas fa-camera text-muted me-2"></i>Installation Photo Showcase</strong>
                <a href="{{ route('galleries.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 6px; font-weight: 600; font-size: 12px;">
                    Manage Photos
                </a>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-3">
                        <img src="{{ asset('gallery/ver_535666627.jpg') }}" alt="" class="img-fluid rounded border" style="height: 68px; width: 100%; object-fit: cover;">
                    </div>
                    <div class="col-3">
                        <img src="{{ asset('gallery/ver_1980691224.jpg') }}" alt="" class="img-fluid rounded border" style="height: 68px; width: 100%; object-fit: cover;">
                    </div>
                    <div class="col-3">
                        <img src="{{ asset('gallery/ver_845821823.jpg') }}" alt="" class="img-fluid rounded border" style="height: 68px; width: 100%; object-fit: cover;">
                    </div>
                    <div class="col-3">
                        <img src="{{ asset('gallery/ver_1033253793.jpg') }}" alt="" class="img-fluid rounded border" style="height: 68px; width: 100%; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

@include('flash_data')

@if(session('command_output'))
    <div class="card border-dark mb-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-2">
            <span><i class="fas fa-terminal me-2"></i>Command Output</span>
            <button type="button" class="btn-close btn-close-white btn-sm" onclick="this.closest('.card').remove()" aria-label="Close"></button>
        </div>
        <div class="card-body bg-dark text-light p-3">
            <pre class="mb-0" style="white-space: pre-wrap; font-size: 12px; color: #a7f3d0;">{{ session('command_output') }}</pre>
        </div>
    </div>
@endif

<!-- Password-Protected Run Command Modal -->
<div class="modal fade" id="runCommandModal" tabindex="-1" aria-labelledby="runCommandModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.run_command') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="runCommandModalLabel"><i class="fas fa-terminal me-2"></i>Run Artisan Command</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="artisan_command" class="form-label">Select Command</label>
                        <select name="command" id="artisan_command" class="form-select" required>
                            <option value="migrate --force">php artisan migrate --force</option>
                            <option value="migrate:status">php artisan migrate:status</option>
                            <option value="queue:table">php artisan queue:table</option>
                            <option value="queue:work --stop-when-empty">php artisan queue:work --stop-when-empty</option>
                            <option value="queue:monitor database:default">php artisan queue:monitor database:default</option>
                            <option value="queue:failed">php artisan queue:failed</option>
                            <option value="queue:retry all">php artisan queue:retry all</option>
                            <option value="queue:flush">php artisan queue:flush</option>
                            <option value="queue:restart">php artisan queue:restart</option>
                            <option value="schedule:run">php artisan schedule:run</option>
                            <option value="schedule:list">php artisan schedule:list</option>
                            <option value="backup:run">php artisan backup:run</option>
                            <option value="storage:link">php artisan storage:link</option>
                            <option value="optimize:clear">php artisan optimize:clear</option>
                            <option value="cache:clear">php artisan cache:clear</option>
                            <option value="config:clear">php artisan config:clear</option>
                            <option value="config:cache">php artisan config:cache</option>
                            <option value="view:clear">php artisan view:clear</option>
                            <option value="route:clear">php artisan route:clear</option>
                            <option value="route:cache">php artisan route:cache</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="command_password" class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" id="command_password" class="form-control" required placeholder="Enter command password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Run Command</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection