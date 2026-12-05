@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Mail Merge Preview</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('mail_merge.index') }}">Mail Merge</a></li> /
                        <li class="breadcrumb-item active">Preview</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                        <div>
                            <h4 class="card-title mb-1">Review &amp; Approve ({{ count($previews) }} Recipient(s))</h4>
                            <p class="text-muted mb-0 font-size-13">
                                Layout: <strong>{{ ($contentOrder ?? 'details_first') === 'image_first' ? 'First Image, After Details' : 'First Details, After Image' }}</strong>
                            </p>
                            @if($skipped > 0)
                                <p class="text-warning mb-0 font-size-13">{{ $skipped }} row(s) skipped due to missing or invalid email address.</p>
                            @endif
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('mail_merge.index', ['back' => 1]) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left mr-1"></i> Back / Edit
                            </a>
                            <form id="sendMailMergeForm" action="{{ route('mail_merge.send') }}" method="POST">
                                @csrf
                                <button type="button" id="approveSendBtn" class="btn btn-success">
                                    <i class="fas fa-paper-plane mr-1"></i> Approve &amp; Send All ({{ count($previews) }})
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>To (Email)</th>
                                    <th>Subject</th>
                                    <th>Rendered Body Preview</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($previews as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong>{{ $item['to'] }}</strong></td>
                                        <td>{{ $item['subject'] }}</td>
                                        <td>
                                            <div style="max-height: 360px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 6px;">
                                                @include('emails.mail_merge', ['body' => $item['body'], 'imageSrc' => $imageUrl ?? null, 'contentOrder' => $contentOrder ?? 'details_first'])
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('approveSendBtn')?.addEventListener('click', function () {
        Swal.fire({
            title: 'Send {{ count($previews) }} email(s)?',
            text: 'This will send the personalized email to all listed recipients.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Send All'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('sendMailMergeForm').submit();
            }
        });
    });
</script>

@endsection
