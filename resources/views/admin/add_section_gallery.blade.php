@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Upload Section Photos</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('section_galleries.index') }}">Section Galleries</a></li> /
                        <li class="breadcrumb-item active">Upload</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-10 col-lg-12">
            <div class="card">
                <div class="card-body">
                    @include('flash_data')
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <div>
                            <h4 class="card-title mb-1">Batch Upload Photos to Process Step or Lift System</h4>
                            <p class="card-title-desc mb-0">Select or drag-and-drop multiple photos at once. You can add photos in multiple picks, customize captions, choose a card cover, and upload all at once.</p>
                        </div>
                    </div>

                    <form id="batchUploadForm" action="{{ route('section_galleries.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="section_key" class="form-label">Target Section *</label>
                                <select id="section_key" name="section_key" class="form-select @error('section_key') is-invalid @enderror" required>
                                    @foreach ($sections as $key => $meta)
                                        <option value="{{ $key }}"
                                                data-has-cover="{{ $meta['has_card_cover'] ? '1' : '0' }}"
                                                {{ old('section_key', $preselectedSection) === $key ? 'selected' : '' }}>
                                            {{ $meta['label'] }} ({{ $meta['group'] }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('section_key')
                                    <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="title" class="form-label">Default Caption / Title (Optional)</label>
                                <input id="title" name="title" type="text" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="Applied to photos without an individual caption">
                                @error('title')
                                    <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-4 mb-2 mb-sm-0">
                                <label for="sort_order" class="form-label">Starting Sort Order</label>
                                <input id="sort_order" name="sort_order" type="number" min="0" class="form-control" value="{{ old('sort_order') }}" placeholder="Auto (after existing)">
                            </div>
                            <div class="col-sm-4 d-flex align-items-end">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Active (Visible on Website)</label>
                                </div>
                            </div>
                        </div>

                        <!-- Multi-Image Dropzone -->
                        <div class="mb-3">
                            <label class="form-label d-flex align-items-center justify-content-between">
                                <span>Select Multiple Photos (JPG / PNG / WebP) *</span>
                                <span id="selectedCountBadge" class="badge bg-primary" style="display: none;">0 selected</span>
                            </label>

                            <div id="dropZone" class="border rounded p-4 text-center"
                                 style="border: 2px dashed #94a3b8 !important; background: #f8fafc; cursor: pointer; transition: all 0.2s ease;">
                                <i class="fas fa-cloud-upload-alt text-primary mb-2" style="font-size: 34px;"></i>
                                <div class="fw-bold text-dark mb-1">Drag &amp; Drop multiple images here, or click to browse</div>
                                <div class="text-muted font-size-12">Hold <strong>Ctrl</strong> or <strong>Shift</strong> to select multiple files at once. You can also click again to add more.</div>
                                <input type="file" id="images" name="images[]" class="d-none" multiple accept="image/*">
                            </div>

                            @error('images')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                            @error('images.*')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Preview Grid -->
                        <div id="previewWrapper" class="mb-4" style="display: none;">
                            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
                                <span class="fw-semibold font-size-13 text-dark">Selected Photos Queue</span>
                                <div class="d-flex gap-2">
                                    <button type="button" id="addMoreBtn" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-plus me-1"></i> Add More Photos
                                    </button>
                                    <button type="button" id="clearQueueBtn" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-times me-1"></i> Clear Selection
                                    </button>
                                </div>
                            </div>
                            <div id="previewGrid" class="row g-3"></div>
                        </div>

                        <!-- Progress Bar -->
                        <div id="uploadProgressBox" class="mb-3" style="display: none;">
                            <div class="d-flex justify-content-between font-size-13 fw-semibold mb-1">
                                <span id="uploadProgressLabel">Uploading...</span>
                                <span id="uploadProgressPct">0%</span>
                            </div>
                            <div class="progress" style="height: 10px;">
                                <div id="uploadProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%;"></div>
                            </div>
                        </div>

                        <div id="uploadErrorAlert" class="alert alert-danger font-size-13" style="display: none;"></div>

                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" id="submitBtn" class="btn btn-primary">
                                <i class="fas fa-cloud-upload-alt mr-1"></i> Upload Photo(s)
                            </button>
                            <a href="{{ route('section_galleries.index', ['section' => $preselectedSection]) }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('batchUploadForm');
    var fileInput = document.getElementById('images');
    var dropZone = document.getElementById('dropZone');
    var previewWrapper = document.getElementById('previewWrapper');
    var previewGrid = document.getElementById('previewGrid');
    var countBadge = document.getElementById('selectedCountBadge');
    var addMoreBtn = document.getElementById('addMoreBtn');
    var clearQueueBtn = document.getElementById('clearQueueBtn');
    var sectionSelect = document.getElementById('section_key');
    var submitBtn = document.getElementById('submitBtn');
    var progressBox = document.getElementById('uploadProgressBox');
    var progressBar = document.getElementById('uploadProgressBar');
    var progressLabel = document.getElementById('uploadProgressLabel');
    var progressPct = document.getElementById('uploadProgressPct');
    var errorAlert = document.getElementById('uploadErrorAlert');
    var startSortInput = document.getElementById('sort_order');
    var nextSortBySection = @json($nextSortBySection ?? []);

    // Queue: [{ file: File, caption: string, sortOrder: number|string, url: string }]
    var queue = [];
    var coverIndex = null;

    function getBaseSort() {
        if (startSortInput && startSortInput.value.trim() !== '') {
            var parsed = parseInt(startSortInput.value.trim(), 10);
            if (!isNaN(parsed) && parsed >= 0) return parsed;
        }
        var key = sectionSelect.value;
        return parseInt(nextSortBySection[key], 10) || 1;
    }

    function syncSortPlaceholder() {
        if (!startSortInput) return;
        var base = parseInt(nextSortBySection[sectionSelect.value], 10) || 1;
        startSortInput.placeholder = 'Auto (' + base + ')';
    }

    syncSortPlaceholder();

    function formatSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function sectionSupportsCover() {
        var opt = sectionSelect.options[sectionSelect.selectedIndex];
        return opt && opt.getAttribute('data-has-cover') === '1';
    }

    function addFiles(fileList) {
        for (var i = 0; i < fileList.length; i++) {
            var f = fileList[i];
            if (!f.type || !f.type.startsWith('image/')) continue;
            var exists = queue.some(function(item) {
                return item.file.name === f.name && item.file.size === f.size && item.file.lastModified === f.lastModified;
            });
            if (!exists) {
                var baseSort = getBaseSort();
                var maxQueued = queue.reduce(function(m, it) {
                    var v = parseInt(it.sortOrder, 10);
                    return isNaN(v) ? m : Math.max(m, v);
                }, baseSort - 1);
                queue.push({
                    file: f,
                    caption: '',
                    sortOrder: maxQueued + 1,
                    url: URL.createObjectURL(f)
                });
            }
        }
        renderQueue();
    }

    function renderQueue() {
        previewGrid.innerHTML = '';
        if (!queue.length) {
            previewWrapper.style.display = 'none';
            countBadge.style.display = 'none';
            coverIndex = null;
            return;
        }

        previewWrapper.style.display = 'block';
        countBadge.style.display = 'inline-block';
        countBadge.textContent = queue.length + ' photo' + (queue.length > 1 ? 's' : '') + ' selected';

        var showCover = sectionSupportsCover();

        queue.forEach(function(item, idx) {
            var col = document.createElement('div');
            col.className = 'col-xl-3 col-md-4 col-sm-6';

            var card = document.createElement('div');
            card.className = 'border rounded p-2 h-100 d-flex flex-column bg-white shadow-sm';

            var imgWrap = document.createElement('div');
            imgWrap.className = 'position-relative mb-2 rounded overflow-hidden bg-dark';
            imgWrap.style.height = '130px';

            var img = document.createElement('img');
            img.src = item.url;
            img.alt = item.file.name;
            img.style.width = '100%';
            img.style.height = '100%';
            img.style.objectFit = 'cover';

            var removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'btn btn-sm btn-danger position-absolute';
            removeBtn.style.top = '6px';
            removeBtn.style.right = '6px';
            removeBtn.style.padding = '2px 7px';
            removeBtn.innerHTML = '&times;';
            removeBtn.title = 'Remove photo';
            removeBtn.addEventListener('click', function() {
                URL.revokeObjectURL(item.url);
                queue.splice(idx, 1);
                if (coverIndex === idx) coverIndex = null;
                else if (coverIndex !== null && coverIndex > idx) coverIndex--;
                renderQueue();
            });

            imgWrap.appendChild(img);
            imgWrap.appendChild(removeBtn);

            var meta = document.createElement('div');
            meta.className = 'font-size-12 text-muted text-truncate mb-1';
            meta.textContent = item.file.name + ' (' + formatSize(item.file.size) + ')';

            var captionInput = document.createElement('input');
            captionInput.type = 'text';
            captionInput.className = 'form-control form-control-sm mb-2';
            captionInput.placeholder = 'Optional caption...';
            captionInput.value = item.caption;
            captionInput.addEventListener('input', function(e) {
                item.caption = e.target.value;
            });

            card.appendChild(imgWrap);
            card.appendChild(meta);
            card.appendChild(captionInput);

            var orderRow = document.createElement('div');
            orderRow.className = 'd-flex align-items-center justify-content-between gap-1 mb-2';

            var orderLabel = document.createElement('span');
            orderLabel.className = 'font-size-12 text-muted';
            orderLabel.textContent = 'Order:';

            var moveLeftBtn = document.createElement('button');
            moveLeftBtn.type = 'button';
            moveLeftBtn.className = 'btn btn-xs btn-outline-secondary';
            moveLeftBtn.innerHTML = '<i class="fas fa-chevron-left"></i>';
            moveLeftBtn.disabled = idx === 0;
            moveLeftBtn.addEventListener('click', function() {
                if (idx <= 0) return;
                var tmp = queue[idx - 1];
                queue[idx - 1] = queue[idx];
                queue[idx] = tmp;
                if (coverIndex === idx) coverIndex = idx - 1;
                else if (coverIndex === idx - 1) coverIndex = idx;
                var baseSort = getBaseSort();
                queue.forEach(function(qItem, qIdx) { qItem.sortOrder = baseSort + qIdx; });
                renderQueue();
            });

            var itemSortInput = document.createElement('input');
            itemSortInput.type = 'number';
            itemSortInput.min = '0';
            itemSortInput.max = '99999';
            itemSortInput.className = 'form-control form-control-sm text-center';
            itemSortInput.style.width = '68px';
            itemSortInput.value = item.sortOrder;
            itemSortInput.addEventListener('input', function(e) {
                item.sortOrder = e.target.value;
            });

            var moveRightBtn = document.createElement('button');
            moveRightBtn.type = 'button';
            moveRightBtn.className = 'btn btn-xs btn-outline-secondary';
            moveRightBtn.innerHTML = '<i class="fas fa-chevron-right"></i>';
            moveRightBtn.disabled = idx === queue.length - 1;
            moveRightBtn.addEventListener('click', function() {
                if (idx >= queue.length - 1) return;
                var tmp = queue[idx + 1];
                queue[idx + 1] = queue[idx];
                queue[idx] = tmp;
                if (coverIndex === idx) coverIndex = idx + 1;
                else if (coverIndex === idx + 1) coverIndex = idx;
                var baseSort = getBaseSort();
                queue.forEach(function(qItem, qIdx) { qItem.sortOrder = baseSort + qIdx; });
                renderQueue();
            });

            orderRow.appendChild(orderLabel);
            orderRow.appendChild(moveLeftBtn);
            orderRow.appendChild(itemSortInput);
            orderRow.appendChild(moveRightBtn);
            card.appendChild(orderRow);

            if (showCover) {
                var coverWrap = document.createElement('div');
                coverWrap.className = 'form-check mt-auto font-size-12';
                var radio = document.createElement('input');
                radio.type = 'radio';
                radio.name = 'queue_cover';
                radio.className = 'form-check-input';
                radio.id = 'cover_radio_' + idx;
                radio.checked = (coverIndex === idx);
                radio.addEventListener('change', function() {
                    coverIndex = idx;
                });
                var label = document.createElement('label');
                label.className = 'form-check-label';
                label.setAttribute('for', 'cover_radio_' + idx);
                label.textContent = 'Set as Card Cover';
                coverWrap.appendChild(radio);
                coverWrap.appendChild(label);
                card.appendChild(coverWrap);
            }

            col.appendChild(card);
            previewGrid.appendChild(col);
        });
    }

    dropZone.addEventListener('click', function() {
        fileInput.click();
    });
    addMoreBtn.addEventListener('click', function() {
        fileInput.click();
    });
    clearQueueBtn.addEventListener('click', function() {
        queue.forEach(function(item) { URL.revokeObjectURL(item.url); });
        queue = [];
        fileInput.value = '';
        renderQueue();
    });

    fileInput.addEventListener('change', function() {
        if (fileInput.files && fileInput.files.length) {
            addFiles(fileInput.files);
            fileInput.value = '';
        }
    });

    ['dragenter', 'dragover'].forEach(function(evt) {
        dropZone.addEventListener(evt, function(e) {
            e.preventDefault();
            e.stopPropagation();
            dropZone.style.background = '#eff6ff';
            dropZone.style.borderColor = '#2563eb';
        });
    });
    ['dragleave', 'drop'].forEach(function(evt) {
        dropZone.addEventListener(evt, function(e) {
            e.preventDefault();
            e.stopPropagation();
            dropZone.style.background = '#f8fafc';
            dropZone.style.borderColor = '#94a3b8';
        });
    });
    dropZone.addEventListener('drop', function(e) {
        if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length) {
            addFiles(e.dataTransfer.files);
        }
    });

    sectionSelect.addEventListener('change', function() {
        syncSortPlaceholder();
        var baseSort = getBaseSort();
        queue.forEach(function(qItem, qIdx) { qItem.sortOrder = baseSort + qIdx; });
        renderQueue();
    });

    if (startSortInput) {
        startSortInput.addEventListener('input', function() {
            var baseSort = getBaseSort();
            queue.forEach(function(qItem, qIdx) { qItem.sortOrder = baseSort + qIdx; });
            renderQueue();
        });
    }

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        errorAlert.style.display = 'none';
        errorAlert.textContent = '';

        if (!queue.length) {
            errorAlert.textContent = 'Please select at least one image to upload.';
            errorAlert.style.display = 'block';
            return;
        }

        submitBtn.disabled = true;
        addMoreBtn.disabled = true;
        clearQueueBtn.disabled = true;
        progressBox.style.display = 'block';

        var csrf = form.querySelector('input[name="_token"]').value;
        var sectionKey = sectionSelect.value;
        var defaultTitle = document.getElementById('title').value.trim();
        var sortInput = document.getElementById('sort_order').value.trim();
        var startSort = sortInput !== '' ? parseInt(sortInput, 10) : null;
        var isActive = document.getElementById('is_active').checked ? '1' : '0';
        var lastRedirect = "{{ route('section_galleries.index') }}?section=" + encodeURIComponent(sectionKey);
        var uploaded = 0;
        var failures = [];
        var remainingQueue = [];
        var nextCoverIndex = null;

        for (var i = 0; i < queue.length; i++) {
            var pct = Math.round((i / queue.length) * 100);
            progressBar.style.width = pct + '%';
            progressPct.textContent = pct + '%';
            progressLabel.textContent = 'Uploading photo ' + (i + 1) + ' of ' + queue.length + ' (' + queue[i].file.name + ')...';

            var fd = new FormData();
            fd.append('_token', csrf);
            fd.append('section_key', sectionKey);
            fd.append('title', queue[i].caption.trim() || defaultTitle);
            var itemSort = queue[i].sortOrder !== '' && queue[i].sortOrder !== undefined
                ? parseInt(queue[i].sortOrder, 10)
                : (startSort !== null && !isNaN(startSort) ? startSort + i : null);
            if (itemSort !== null && !isNaN(itemSort)) {
                fd.append('sort_order', String(itemSort));
            }
            if (sectionSupportsCover() && coverIndex === i) {
                fd.append('is_cover', '1');
            }
            fd.append('is_active', isActive);
            fd.append('images[]', queue[i].file);

            try {
                var res = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json' },
                    body: fd
                });
                var data = await res.json().catch(function() { return {}; });
                if (res.ok && data.ok) {
                    uploaded++;
                    URL.revokeObjectURL(queue[i].url);
                    if (data.redirect) lastRedirect = data.redirect;
                } else {
                    var msg = data.message || ('HTTP ' + res.status);
                    if (data.errors) {
                        msg = Object.values(data.errors).flat().join(' ');
                    }
                    failures.push(queue[i].file.name + ': ' + msg);
                    if (coverIndex === i) nextCoverIndex = remainingQueue.length;
                    remainingQueue.push(queue[i]);
                }
            } catch (err) {
                failures.push(queue[i].file.name + ': ' + (err.message || 'Upload failed'));
                if (coverIndex === i) nextCoverIndex = remainingQueue.length;
                remainingQueue.push(queue[i]);
            }
        }

        progressBar.style.width = '100%';
        progressPct.textContent = '100%';
        progressLabel.textContent = 'Finished (' + uploaded + ' of ' + queue.length + ' uploaded).';

        if (failures.length) {
            queue = remainingQueue;
            coverIndex = nextCoverIndex;
            renderQueue();
            errorAlert.innerHTML = '<strong>' + uploaded + ' uploaded. Some photos could not be uploaded:</strong><br>' + failures.map(function(f) {
                return f.replace(/</g, '&lt;').replace(/>/g, '&gt;');
            }).join('<br>');
            errorAlert.style.display = 'block';
            submitBtn.disabled = false;
            addMoreBtn.disabled = false;
            clearQueueBtn.disabled = false;
            return;
        }

        var sep = lastRedirect.indexOf('?') === -1 ? '?' : '&';
        window.location.href = lastRedirect + sep + 'uploaded=' + uploaded;
    });
});
</script>

@endsection
