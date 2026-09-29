@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
                        
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Blog & Technical Articles</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> / 
                        <li class="breadcrumb-item active">Blogs</li>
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
                            <h4 class="card-title mb-1">Published Articles & Guides</h4>
                            <p class="text-muted font-size-13 mb-0">Manage technical insights, lift guides, and industry news for B.R. Equipments.</p>
                        </div>
                        <div>
                            <a href="{{ route('blogs.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i> Add New Article
                            </a>
                        </div>
                    </div>

                    @include('flash_data')

                    <div class="table-responsive">
                        <table class="table table-hover align-middle custom-datatable">
                            <thead>
                                <tr>
                                    <th style="width: 70px;">#</th>
                                    <th style="width: 100px;">Cover</th>
                                    <th>Title & Category</th>
                                    <th>Slug / Route</th>
                                    <th style="width: 110px;">Status</th>
                                    <th style="width: 130px;">Date</th>
                                    <th style="width: 120px;" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($blogs as $index => $blog)
                                <tr>
                                    <td style="color: #64748b; font-weight: 700;">{{ $index + 1 }}</td>
                                    <td>
                                        <div style="width: 80px; height: 50px; border-radius: 6px; overflow: hidden; border: 1.5px solid #cbd5e1; background: #0f172a;">
                                            @if($blog->image && file_exists(public_path('uploads/blogs/' . $blog->image)))
                                                <img src="{{ asset('uploads/blogs/' . $blog->image) }}" alt="" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                            @else
                                                <img src="{{ asset('img/services/direct_system_on_struture.jpg') }}" alt="" style="width: 100%; height: 100%; object-fit: cover; display: block; opacity: 0.6;">
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-weight: 700; color: #182c5b; font-size: 14.5px; line-height: 1.3;">{{ $blog->title }}</div>
                                        <span class="badge bg-soft-primary text-primary mt-1" style="font-size: 11px; padding: 3px 8px; border-radius: 4px;">
                                            <i class="fas fa-tag mr-1"></i> {{ $blog->category ?? 'General' }}
                                        </span>
                                    </td>
                                    <td>
                                        <code style="background: #f1f5fa; padding: 4px 8px; border-radius: 4px; color: #0369a1; font-size: 12px;">/blog/{{ $blog->slug }}</code>
                                    </td>
                                    <td>
                                        @if($blog->is_published)
                                            <span class="badge bg-success" style="font-size: 11.5px; padding: 4px 8px;"><i class="fas fa-check-circle mr-1"></i> Published</span>
                                        @else
                                            <span class="badge bg-secondary" style="font-size: 11.5px; padding: 4px 8px;"><i class="fas fa-eye-slash mr-1"></i> Draft</span>
                                        @endif
                                    </td>
                                    <td style="font-size: 13px; color: #475569;">{{ $blog->created_at ? $blog->created_at->format('d M Y') : '—' }}</td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('blog_detail', $blog->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View live page" style="padding: 4px 8px; border-radius: 6px;">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                            <a href="{{ route('blogs.edit', $blog->id) }}" class="btn-action-edit" title="Edit Article">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this blog article?');" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-delete" title="Delete Article">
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
