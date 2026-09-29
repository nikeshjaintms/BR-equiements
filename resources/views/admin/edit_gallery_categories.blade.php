@extends('admin.layouts.layout')
@section('content')


<div class="container-fluid">

  <!-- start page title -->
  <div class="row">
      <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
              <h4 class="mb-sm-0 font-size-18">Edit Category</h4>

              <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                      <li><a href="{{ route('admin_home') }}">Home</a></li> / 
                      <li><a href="{{route('gallery_categories.index')}}">Category List</a></li> / 
                      <li class="breadcrumb-item active">Edit Category</li>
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
                @include('flash_data')
                  <h4 class="card-title">Edit Category</h4>

                  <form action="{{route('gallery_categories.update', $galleryCategory->id)}}" method="POST">
                    @method('PUT')
                    @csrf
                      <div class="row">
                          <div class="col-sm-6">
                              <div class="mb-3">
                                    <label for="category_name">Category Name</label>
                                    <input id="category_name" name="category_name" type="text" class="form-control" value="{{ $galleryCategory->category_name }}" placeholder="Category Name">
                              </div>
                              <div class="mb-3">
                                    <input type="text" class="form-control" value="{{ $galleryCategory->slug }}" id="slug" name="slug">
                              </div>
                          </div>
                      </div>
                      <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary waves-effect waves-light">Submit</button>
                        <button type="button" class="btn btn-secondary waves-effect waves-light"><a href="{{ route('gallery_categories.index') }}" class="text-white">Cancel</a></button>
                    </div>
                  </form>

              </div>
          </div>
      </div>
  </div>
  <!-- end row -->

</div> <!-- container-fluid -->                                      


@endsection