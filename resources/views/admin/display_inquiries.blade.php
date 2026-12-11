@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Customer Inquiries & Leads</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> / 
                        <li class="breadcrumb-item active">Inquiries</li>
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
                            <h4 class="card-title mb-1">Incoming Website Messages</h4>
                            <p class="text-muted font-size-13 mb-0">Review quote requests and lift project inquiries submitted through the contact form.</p>
                        </div>
                    </div>

                    @include('flash_data')

                    <div class="table-responsive">
                        <table class="table table-hover align-middle custom-datatable">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th>Client Name</th>
                                    <th>Contact Info</th>
                                    <th>Requirement / Subject</th>
                                    <th>Project Specifications</th>
                                    <th style="width: 130px;">Received At</th>
                                    <th style="width: 100px;" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($inquiries as $index => $inquiry)
                                <tr>
                                    <td style="color: #64748b; font-weight: 700;">{{ $inquiries->firstItem() + $index }}</td>
                                    <td>
                                        <div style="font-weight: 700; color: #182c5b; font-size: 14.5px;">{{ $inquiry->name }}</div>
                                    </td>
                                    <td>
                                        @if(!empty($inquiry->phone))
                                            <div>
                                                <a href="tel:{{ $inquiry->phone }}" class="text-decoration-none font-weight-bold" style="color: #c81912; font-size: 13.5px;">
                                                    <i class="fas fa-phone-alt mr-1"></i> {{ $inquiry->phone }}
                                                </a>
                                            </div>
                                        @else
                                            <div class="text-muted small">No mobile provided</div>
                                        @endif
                                        <div class="text-muted small mt-0.5">
                                            <a href="mailto:{{ $inquiry->email }}" class="text-muted text-decoration-none">
                                                <i class="fas fa-envelope mr-1"></i> {{ $inquiry->email }}
                                            </a>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-soft-primary text-primary" style="font-size: 12px; padding: 4px 8px;">
                                            {{ $inquiry->subject ?: 'Website Inquiry' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div style="max-width: 320px; font-size: 13px; color: #334155; line-height: 1.4; white-space: normal;">
                                            {{ Str::limit($inquiry->message, 140) }}
                                        </div>
                                    </td>
                                    <td style="font-size: 12.5px; color: #64748b;">
                                        {{ $inquiry->created_at ? $inquiry->created_at->format('d M Y, h:i A') : '—' }}
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <form action="{{ route('inquiries.destroy', $inquiry->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this inquiry?');" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Inquiry" style="border-radius: 6px; padding: 4px 8px;">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3 text-muted" style="opacity: 0.4;"></i>
                                        <p class="mb-0">No customer inquiries found.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $inquiries->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
