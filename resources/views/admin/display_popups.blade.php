@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Popup Modal</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li class="breadcrumb-item active">Popup Modal</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                        <div>
                            <h4 class="card-title mb-1">Popup Modal Images</h4>
                            <p class="text-muted font-size-13 mb-0">Manage the popup image displayed when visitors open the website. Only one popup can be active at a time.</p>
                        </div>
                        <div>
                            <a href="{{ route('popups.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i> Upload Popup Image
                            </a>
                        </div>
                    </div>

                    @include('flash_data')

                    <div class="table-responsive">
                        <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Link</th>
                                    <th>Size (PC / Mobile)</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($popups as $index => $popup)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <img src="{{ asset('popup/' . $popup->image) }}" alt="{{ $popup->title ?? 'Popup' }}" style="height: 60px; width: auto; border-radius: 4px; object-fit: cover;">
                                        </td>
                                        <td>{{ $popup->title ?? '-' }}</td>
                                        <td>
                                            @if($popup->link)
                                                <a href="{{ $popup->link }}" target="_blank">{{ \Illuminate\Support\Str::limit($popup->link, 35) }}</a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="small">
                                            <div><strong>PC:</strong> {{ $popup->pc_width ?? 600 }}px &times; {{ $popup->pc_height ? $popup->pc_height . 'px' : 'Auto' }}</div>
                                            <div><strong>Mobile:</strong> {{ $popup->mobile_width ?? 340 }}px &times; {{ $popup->mobile_height ? $popup->mobile_height . 'px' : 'Auto' }}</div>
                                        </td>
                                        <td>
                                            @if($popup->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('popups.edit', $popup->id) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('popups.destroy', $popup->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this popup?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">No popups uploaded yet.</td>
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
