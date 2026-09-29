@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Edit Article</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('blogs.index') }}">Blogs</a></li> / 
                        <li class="breadcrumb-item active">Edit Article</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <!-- Main Content Form (Left) -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        @include('flash_data')
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h4 class="card-title mb-0 text-primary">Edit Article Details</h4>
                            <a href="{{ route('blog_detail', $blog->slug) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                <i class="fas fa-external-link-alt mr-1"></i> Preview Live
                            </a>
                        </div>
                        <p class="card-title-desc text-muted mb-4">Update technical guides, specifications, or media assets.</p>

                        <div class="mb-3">
                            <label for="title" class="form-label font-weight-bold">Article Title <span class="text-danger">*</span></label>
                            <input id="title" name="title" type="text" class="form-control form-control-lg @error('title') is-invalid @enderror" value="{{ old('title', $blog->title) }}" placeholder="Article title" required>
                            @error('title')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="category" class="form-label font-weight-bold">Category</label>
                                <input list="category-options" id="category" name="category" type="text" class="form-control @error('category') is-invalid @enderror" value="{{ old('category', $blog->category) }}" placeholder="Select or type category">
                                <datalist id="category-options">
                                    <option value="Hydraulic Engineering">
                                    <option value="Industrial Safety">
                                    <option value="Material Handling">
                                    <option value="Maintenance & Service">
                                    <option value="Custom Fabrication">
                                    <option value="Industry Standards">
                                </datalist>
                                @error('category')
                                    <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="author" class="form-label font-weight-bold">Author</label>
                                <input id="author" name="author" type="text" class="form-control @error('author') is-invalid @enderror" value="{{ old('author', $blog->author) }}" placeholder="Author name">
                                @error('author')
                                    <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="short_description" class="form-label font-weight-bold">Short Summary / Excerpt</label>
                            <textarea id="short_description" name="short_description" rows="3" class="form-control @error('short_description') is-invalid @enderror" placeholder="A concise 1-2 sentence overview shown on blog listing cards...">{{ old('short_description', $blog->short_description) }}</textarea>
                            <small class="text-muted">Will be displayed on cards and search snippets.</small>
                            @error('short_description')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="tinymce" class="form-label font-weight-bold">Full Article Content <span class="text-danger">*</span></label>
                            <textarea id="tinymce" name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', $blog->description) }}</textarea>
                            @error('description')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                <!-- SEO Metadata Card -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-1 text-primary"><i class="fas fa-search-dollar mr-1"></i> Search Engine Optimization (SEO)</h4>
                        <p class="card-title-desc text-muted mb-4">Customize meta tags to boost organic search engine rankings for this article.</p>

                        <div class="mb-3">
                            <label for="meta_title" class="form-label font-weight-bold">SEO Meta Title</label>
                            <input id="meta_title" name="meta_title" type="text" class="form-control @error('meta_title') is-invalid @enderror" value="{{ old('meta_title', $blog->meta_title) }}" placeholder="Target title for Google SERPs (50-60 chars)">
                            @error('meta_title')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="meta_description" class="form-label font-weight-bold">SEO Meta Description</label>
                            <textarea id="meta_description" name="meta_description" rows="3" class="form-control @error('meta_description') is-invalid @enderror" placeholder="Summary snippet displayed in search engine results (120-160 chars)">{{ old('meta_description', $blog->meta_description) }}</textarea>
                            @error('meta_description')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="meta_keywords" class="form-label font-weight-bold">SEO Meta Keywords</label>
                            <input id="meta_keywords" name="meta_keywords" type="text" class="form-control @error('meta_keywords') is-invalid @enderror" value="{{ old('meta_keywords', $blog->meta_keywords) }}" placeholder="comma-separated keywords, e.g. hydraulic goods lift, industrial hoist, vertis lifts">
                            @error('meta_keywords')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Publishing & Media Sidebar (Right) -->
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <h5 class="card-title text-dark mb-3">Publish Settings</h5>

                        <div class="mb-4">
                            <label class="form-label font-weight-bold">Status</label>
                            <select name="is_published" class="form-select">
                                <option value="1" {{ old('is_published', $blog->is_published ? '1' : '0') == '1' ? 'selected' : '' }}>Published (Visible to public)</option>
                                <option value="0" {{ old('is_published', $blog->is_published ? '1' : '0') == '0' ? 'selected' : '' }}>Draft (Hidden)</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label font-weight-bold">Current Cover Image</label>
                            <div class="text-center border rounded p-2 bg-light mb-3">
                                @if($blog->image && file_exists(public_path('uploads/blogs/' . $blog->image)))
                                    <img id="current-cover" src="{{ asset('uploads/blogs/' . $blog->image) }}" alt="Current Cover" style="max-width: 100%; height: auto; border-radius: 4px; max-height: 180px; object-fit: cover;">
                                @else
                                    <p class="text-muted small mb-0 py-3">No custom image uploaded (using default fallback)</p>
                                @endif
                            </div>

                            <label for="image" class="form-label font-weight-bold">Replace Cover Image (Optional)</label>
                            <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*" onchange="previewBlogCover(this)">
                            <small class="text-muted d-block mt-1">Leave empty to keep current image. Recommended: 1200 x 675 px. Max 10MB.</small>
                            @error('image')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror

                            <div class="mt-3 text-center border rounded p-2 bg-light" id="preview-wrapper" style="display: none;">
                                <p class="small text-primary font-weight-bold mb-1">New Image Preview:</p>
                                <img id="cover-preview" src="#" alt="New Preview" style="max-width: 100%; height: auto; border-radius: 4px; max-height: 180px; object-fit: cover;">
                            </div>
                        </div>

                        <div class="d-grid gap-2 pt-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save mr-1"></i> Update Article
                            </button>
                            <a href="{{ route('blogs.index') }}" class="btn btn-outline-secondary">
                                Cancel & Return
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function previewBlogCover(input) {
    var previewWrapper = document.getElementById('preview-wrapper');
    var coverPreview = document.getElementById('cover-preview');
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            coverPreview.src = e.target.result;
            previewWrapper.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        previewWrapper.style.display = 'none';
    }
}
</script>

@endsection
