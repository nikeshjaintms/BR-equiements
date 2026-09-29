@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Search Engine Optimization (SEO)</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li class="breadcrumb-item active">SEO Settings</li>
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
                            <h4 class="card-title mb-1">Page SEO Meta Configuration</h4>
                            <p class="text-muted font-size-13 mb-0">
                                Manage Google Search snippet titles, descriptions, and OpenGraph social metadata for all public website pages.
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('seo.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i> Add Page SEO
                            </a>
                        </div>
                    </div>

                    @include('flash_data')

                    <div class="table-responsive">
                        <table class="table table-hover align-middle custom-datatable">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th style="width: 170px;">Page Name</th>
                                    <th>Meta Title (Search Engine Title)</th>
                                    <th>Meta Description</th>
                                    <th style="width: 120px;" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pageSeos as $seo)
                                    @php
                                        $viewUrl = null;
                                        if ($seo->page_name === 'home') {
                                            $viewUrl = route('home');
                                        } elseif ($seo->page_name === 'about_us') {
                                            $viewUrl = route('about_us');
                                        } elseif ($seo->page_name === 'our_clients') {
                                            $firstCat = \App\Models\ClientCategory::first();
                                            $viewUrl = $firstCat ? route('our_clients', $firstCat->slug) : url('/our_clients');
                                        } elseif ($seo->page_name === 'image_gallery') {
                                            $viewUrl = route('image_gallery');
                                        } elseif ($seo->page_name === 'contact_us') {
                                            $viewUrl = route('contact_us');
                                        } elseif (!empty($seo->canonical_url)) {
                                            $viewUrl = $seo->canonical_url;
                                        }
                                    @endphp
                                    <tr>
                                        <td style="color: #64748b; font-weight: 700;">{{ $loop->iteration }}</td>
                                        <td>
                                            <span style="font-weight: 700; color: #182c5b; font-size: 14.5px;">{{ $seo->page_label }}</span>
                                            <div>
                                                <code style="background: #f1f5fa; padding: 2px 6px; border-radius: 4px; color: #0369a1; font-size: 12px;">/{{ $seo->page_name === 'home' ? '' : $seo->page_name }}</code>
                                                @if($seo->page_name === 'about_us')
                                                    <span class="badge bg-danger-subtle text-danger ms-1" style="font-size: 10px;">Target Page</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 600; color: #1e293b; max-width: 320px; white-space: normal; line-height: 1.45;">
                                                {{ $seo->meta_title }}
                                            </div>
                                            <small class="text-muted d-block mt-1">
                                                <i class="fas fa-text-width me-1"></i> {{ strlen($seo->meta_title ?? '') }} characters
                                                @if(strlen($seo->meta_title ?? '') >= 45 && strlen($seo->meta_title ?? '') <= 65)
                                                    <span class="text-success fw-bold"><i class="fas fa-check-circle ms-1"></i> Optimal length</span>
                                                @endif
                                            </small>
                                        </td>
                                        <td>
                                            <div style="color: #475569; font-size: 13px; max-width: 420px; white-space: normal; line-height: 1.45;">
                                                {{ $seo->meta_description }}
                                            </div>
                                            <small class="text-muted d-block mt-1">
                                                <i class="fas fa-align-left me-1"></i> {{ strlen($seo->meta_description ?? '') }} characters
                                                @if(strlen($seo->meta_description ?? '') >= 120 && strlen($seo->meta_description ?? '') <= 165)
                                                    <span class="text-success fw-bold"><i class="fas fa-check-circle ms-1"></i> Optimal length</span>
                                                @endif
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex align-items-center justify-content-center gap-2">
                                                <a href="{{ route('seo.edit', $seo->id) }}" class="btn-action-edit" title="Edit SEO Settings">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @if($viewUrl)
                                                    <a href="{{ $viewUrl }}" target="_blank" class="btn-action-view" title="Open Page in New Tab">
                                                        <i class="fas fa-external-link-alt"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            No SEO page configurations found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
