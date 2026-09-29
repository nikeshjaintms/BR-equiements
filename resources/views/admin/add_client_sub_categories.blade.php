@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Add Industrial Cluster</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('client_sub_categories.index') }}">Clusters</a></li> / 
                        <li class="breadcrumb-item active">Add Cluster</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-xl-7 col-lg-9">
            <div class="card">
                <div class="card-body">
                    @include('flash_data')
                    <h4 class="card-title">Regional Manufacturing Zone / Cluster</h4>
                    <p class="card-title-desc">Select the parent industry sector and enter the cluster zone name (e.g. Dahej, Halol, Ahmedabad).</p>

                    <form action="{{ route('client_sub_categories.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="category" class="form-label">Parent Industry Sector *</label>
                            <select id="category" name="category" class="form-select" required>
                                <option value="">Select Industry Sector</option>
                                @foreach($clientCategories as $clientCategory)
                                    <option value="{{ $clientCategory->id }}">{{ $clientCategory->category_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="sub_category" class="form-label">Cluster / Region Name *</label>
                            <input id="sub_category" name="sub_category" type="text" class="form-control" placeholder="e.g. Ahmedabad, Dahej, Halol, Vapi..." required>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-check me-1"></i> Save Cluster
                            </button>
                            <a href="{{ route('client_sub_categories.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
