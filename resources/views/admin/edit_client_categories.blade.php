@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Edit Industry Sector</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('client_categories.index') }}">Industry Sectors</a></li> / 
                        <li class="breadcrumb-item active">Edit Sector</li>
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
                    <h4 class="card-title">Edit Sector: {{ $clientCategory->category_name }}</h4>
                    <p class="card-title-desc">Update the sector title and route slug.</p>

                    <form action="{{ route('client_categories.update', $clientCategory->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="category_name" class="form-label">Sector Name *</label>
                            <input id="category_name" name="category_name" type="text" class="form-control" value="{{ $clientCategory->category_name }}" required>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-check me-1"></i> Update Sector
                            </button>
                            <a href="{{ route('client_categories.index') }}" class="btn btn-secondary">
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