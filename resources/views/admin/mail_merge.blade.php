@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Mail Merge (Excel Bulk Email)</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li class="breadcrumb-item active">Mail Merge</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-9">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-2">Upload Excel &amp; Compose Email</h4>
                    <p class="text-muted font-size-13 mb-4">
                        Upload an <strong>.xlsx</strong> or <strong>.csv</strong> file. Use column names from your first row as placeholders like <code>@{{name}}</code>, <code>@{{company}}</code>, etc. You will see a full preview before any email is sent.
                    </p>

                    @include('flash_data')

                    @if(isset($templates) && $templates->count() > 0)
                        <div class="mb-4 p-3 bg-light rounded border">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <label for="templateSelector" class="form-label mb-0 fw-semibold">Saved Templates:</label>
                                    <select id="templateSelector" class="form-select form-select-sm" style="width: auto; min-width: 220px;" onchange="if(this.value){ window.location='{{ route('mail_merge.index') }}?template_id=' + this.value; } else { window.location='{{ route('mail_merge.index') }}'; }">
                                        <option value="">-- Create New --</option>
                                        @foreach($templates as $tpl)
                                            <option value="{{ $tpl->id }}" {{ (isset($selectedTemplate) && $selectedTemplate->id == $tpl->id) ? 'selected' : '' }}>
                                                {{ $tpl->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @if(isset($selectedTemplate))
                                    <form action="{{ route('mail_merge.delete_template', $selectedTemplate->id) }}" method="POST" onsubmit="return confirm('Delete this saved template?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i> Delete Template
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('mail_merge.preview') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if(isset($selectedTemplate))
                            <input type="hidden" name="template_id" value="{{ $selectedTemplate->id }}">
                            <input type="hidden" name="existing_image" value="{{ $selectedTemplate->image }}">
                        @endif
                        <div class="mb-3">
                            <label for="excel_file" class="form-label">Excel / CSV File (Optional)</label>
                            <input type="file" name="excel_file" id="excel_file" class="form-control" accept=".xlsx,.csv">
                            <small class="text-muted">First row must contain column headers (e.g. <code>name</code>, <code>email</code>). Leave empty to preview a single Guest format.</small>
                            <div class="form-check mt-2">
                                <input type="checkbox" name="save_contacts" id="save_contacts" class="form-check-input" value="1" checked>
                                <label for="save_contacts" class="form-check-label">Save new contacts to database (skip if email already exists)</label>
                            </div>
                            @if(isset($savedContactsCount) && $savedContactsCount > 0)
                                <div class="form-check mt-1">
                                    <input type="checkbox" name="use_saved_contacts" id="use_saved_contacts" class="form-check-input" value="1">
                                    <label for="use_saved_contacts" class="form-check-label text-primary fw-semibold">Use Saved Contacts from Database ({{ $savedContactsCount }} contact(s))</label>
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="email_column" class="form-label">Email Column Header <span class="text-danger">*</span></label>
                            <input type="text" name="email_column" id="email_column" class="form-control" value="{{ old('email_column', 'email') }}" required placeholder="e.g., email">
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Quick Insert Keywords (Click to insert into Subject or Body)</label>
                            <div class="d-flex flex-wrap gap-2" id="keywordButtons">
                                @foreach(['name', 'email', 'phone', 'company', 'city', 'product'] as $kw)
                                    <button type="button" class="btn btn-sm btn-outline-primary keyword-btn" data-keyword="{{ '{' . '{' . $kw . '}' . '}' }}">
                                        + {{ '{' . '{' . $kw . '}' . '}' }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Email Subject <span class="text-danger">*</span></label>
                            <input type="text" name="subject" id="subject" class="form-control" value="{{ old('subject', $selectedTemplate->subject ?? '') }}" required placeholder="e.g., Hello {{ '{' . '{' . 'name' . '}' . '}' }}, special update from BR Equipments">
                        </div>

                        <div class="mb-4">
                            <label for="body" class="form-label">Email Body <span class="text-danger">*</span></label>
                            <textarea name="body" id="body" rows="7" class="form-control" required placeholder="Dear {{ '{' . '{' . 'name' . '}' . '}' }},&#10;&#10;We are pleased to share...">{{ old('body', $selectedTemplate->body ?? '') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label">Email Image (Optional)</label>
                            @if(isset($selectedTemplate) && $selectedTemplate->image)
                                <div class="mb-2">
                                    <img src="{{ asset('mail_merge_images/' . $selectedTemplate->image) }}" alt="Saved Template Image" style="max-height: 120px; border-radius: 4px;">
                                    <div class="small text-muted">Current saved image (upload a new one to replace it)</div>
                                </div>
                            @endif
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                            <small class="text-muted">Optional image to include in the email (JPG, PNG, GIF, WebP, max 10MB).</small>
                        </div>

                        <div class="mb-4 p-3 bg-light rounded border">
                            <div class="form-check mb-2">
                                <input type="checkbox" name="save_template" id="save_template" class="form-check-input" value="1" {{ isset($selectedTemplate) ? 'checked' : '' }}>
                                <label for="save_template" class="form-check-label fw-semibold">
                                    {{ isset($selectedTemplate) ? 'Update this template in database' : 'Save this content as a reusable template' }}
                                </label>
                            </div>
                            <input type="text" name="template_name" id="template_name" class="form-control form-control-sm" value="{{ old('template_name', $selectedTemplate->name ?? '') }}" placeholder="Template Name (e.g., Monthly Product Update)">
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-eye mr-1"></i> Preview Format
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var subjectInput = document.getElementById('subject');
        var bodyInput = document.getElementById('body');
        var activeField = bodyInput;

        [subjectInput, bodyInput].forEach(function (el) {
            if (el) {
                el.addEventListener('focus', function () {
                    activeField = el;
                });
            }
        });

        document.querySelectorAll('.keyword-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var keyword = this.getAttribute('data-keyword');
                if (!activeField) activeField = bodyInput;

                var start = activeField.selectionStart ?? activeField.value.length;
                var end = activeField.selectionEnd ?? activeField.value.length;
                var text = activeField.value;

                activeField.value = text.slice(0, start) + keyword + text.slice(end);
                activeField.focus();
                var newPos = start + keyword.length;
                activeField.setSelectionRange(newPos, newPos);
            });
        });
    })();
</script>

@endsection
