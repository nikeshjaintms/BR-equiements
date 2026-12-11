@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Upload Project Photos</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li><a href="{{ route('galleries.index') }}">Gallery</a></li> /
                        <li class="breadcrumb-item active">Upload Photos</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-xl-10 col-lg-12">
            <div class="card">
                <div class="card-body">
                    @include('flash_data')
                    <h4 class="card-title">Project Installation Photos</h4>
                    <p class="card-title-desc">Drag &amp; drop or select multiple high-resolution installation photographs to upload at once.</p>

                    <form id="galleryBatchForm" action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row mb-3">
                            <div class="{{ ($hasOrderColumns ?? false) ? 'col-md-9 mb-2 mb-md-0' : 'col-12' }}">
                                <label for="image_name" class="form-label">Gallery Card Title / System Name (Recommended)</label>
                                <input id="image_name" name="image_name" type="text" list="existingGalleryTitles" class="form-control @error('image_name') is-invalid @enderror" value="{{ old('image_name', $prefillTitle ?? '') }}" placeholder="Type an existing card title (e.g. Direct System) or enter a new title">
                                @if(!empty($existingTitles) && $existingTitles->count())
                                    <datalist id="existingGalleryTitles">
                                        @foreach($existingTitles as $existingTitle)
                                            <option value="{{ $existingTitle }}">
                                        @endforeach
                                    </datalist>
                                @endif
                                <div class="text-muted font-size-12 mt-1">All photos sharing the same title are grouped into one card on the Gallery page — clicking that card opens all of its photos together.</div>
                                @error('image_name')
                                    <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            @if($hasOrderColumns ?? false)
                            <div class="col-md-3">
                                <label for="album_order" class="form-label">Card Display Order</label>
                                <input id="album_order" name="album_order" type="number" min="0" max="99999" class="form-control @error('album_order') is-invalid @enderror" value="{{ old('album_order') }}" placeholder="Auto ({{ $nextAlbumOrder ?? 1 }})">
                                <div class="text-muted font-size-12 mt-1">Lower number shows first.</div>
                                @error('album_order')
                                    <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-flex align-items-center justify-content-between">
                                <span>Select Multiple Installation Photos (JPG / PNG / WebP / GIF / SVG) *</span>
                                <span id="galleryCountBadge" class="badge bg-primary" style="display: none;">0 selected</span>
                            </label>

                            <div id="galleryDropZone" class="border rounded p-4 text-center"
                                 style="border: 2px dashed #94a3b8 !important; background: #f8fafc; cursor: pointer; transition: all 0.2s ease;">
                                <i class="fas fa-cloud-upload-alt text-primary mb-2" style="font-size: 32px;"></i>
                                <div class="fw-bold text-dark mb-1">Drag &amp; Drop multiple gallery images here, or click to browse</div>
                                <div class="text-muted font-size-12">Hold <strong>Ctrl</strong> or <strong>Shift</strong> to select multiple files at once (up to 15MB each). You can also click Add More before uploading.</div>
                                <input type="file" id="images" name="images[]" class="d-none" accept="image/*" multiple>
                            </div>

                            @error('images')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                            @error('images.*')
                                <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div id="galleryQueueWrap" class="mb-4" style="display: none;">
                            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
                                <span class="fw-semibold font-size-13 text-dark">Selected Photos Ready to Upload</span>
                                <div class="d-flex gap-2">
                                    <button type="button" id="galleryAddMoreBtn" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-plus me-1"></i> Add More Photos
                                    </button>
                                    <button type="button" id="galleryClearBtn" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-times me-1"></i> Clear Selection
                                    </button>
                                </div>
                            </div>
                            <div id="galleryPreviewGrid" class="row g-3"></div>
                        </div>

                        <div id="galleryProgressBox" class="mb-3" style="display: none;">
                            <div class="d-flex justify-content-between font-size-13 fw-semibold mb-1">
                                <span id="galleryProgressLabel">Uploading...</span>
                                <span id="galleryProgressPct">0%</span>
                            </div>
                            <div class="progress" style="height: 12px;">
                                <div id="galleryProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%;"></div>
                            </div>
                        </div>

                        <div id="galleryErrorBox" class="alert alert-danger font-size-13" style="display: none;"></div>
                        <div id="galleryHiddenInputs"></div>

                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" id="gallerySubmitBtn" class="btn btn-primary">
                                <i class="fas fa-cloud-upload-alt mr-1"></i> Upload Photo(s)
                            </button>
                            <a href="{{ route('galleries.index') }}" class="btn btn-secondary">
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
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('galleryBatchForm');
    var fileInput = document.getElementById('images');
    var dropZone = document.getElementById('galleryDropZone');
    var queueWrap = document.getElementById('galleryQueueWrap');
    var previewGrid = document.getElementById('galleryPreviewGrid');
    var countBadge = document.getElementById('galleryCountBadge');
    var addMoreBtn = document.getElementById('galleryAddMoreBtn');
    var clearBtn = document.getElementById('galleryClearBtn');
    var submitBtn = document.getElementById('gallerySubmitBtn');
    var progressBox = document.getElementById('galleryProgressBox');
    var progressBar = document.getElementById('galleryProgressBar');
    var progressLabel = document.getElementById('galleryProgressLabel');
    var progressPct = document.getElementById('galleryProgressPct');
    var errorBox = document.getElementById('galleryErrorBox');
    var hiddenContainer = document.getElementById('galleryHiddenInputs');
    var defaultTitleInput = document.getElementById('image_name');
    var albumOrderInput = document.getElementById('album_order');

    if (!form || !dropZone || !fileInput) return;

    var CHUNK_SIZE = 1024 * 1024;
    var MAX_BYTES = 15 * 1024 * 1024;
    var chunkUrl = @json(route('galleries.upload_chunk'));
    var csrfToken = @json(csrf_token());
    var hasOrderColumns = @json((bool) ($hasOrderColumns ?? false));
    var albumsByTitle = @json($albumsByTitle ?? []);
    var nextAlbumOrder = @json((int) ($nextAlbumOrder ?? 1));
    var queue = [];
    var isUploading = false;
    var finalized = false;
    var albumOrderManuallyEdited = !!(albumOrderInput && albumOrderInput.value !== '');

    function getBaseSortForCurrentTitle() {
        var rawTitle = defaultTitleInput ? defaultTitleInput.value.trim().toLowerCase() : '';
        if (rawTitle && albumsByTitle[rawTitle]) {
            return parseInt(albumsByTitle[rawTitle].next_sort_order, 10) || 1;
        }
        return 1;
    }

    function syncAlbumOrderPlaceholder() {
        if (!albumOrderInput) return;
        var rawTitle = defaultTitleInput ? defaultTitleInput.value.trim().toLowerCase() : '';
        var meta = rawTitle ? albumsByTitle[rawTitle] : null;
        if (meta) {
            albumOrderInput.placeholder = 'Existing (' + meta.album_order + ')';
            if (!albumOrderManuallyEdited) {
                albumOrderInput.value = meta.album_order;
            }
        } else {
            albumOrderInput.placeholder = 'Auto (' + nextAlbumOrder + ')';
            if (!albumOrderManuallyEdited) {
                albumOrderInput.value = '';
            }
        }
    }

    if (albumOrderInput) {
        albumOrderInput.addEventListener('input', function () {
            albumOrderManuallyEdited = albumOrderInput.value.trim() !== '';
        });
    }
    if (defaultTitleInput) {
        defaultTitleInput.addEventListener('input', syncAlbumOrderPlaceholder);
        syncAlbumOrderPlaceholder();
    }

    function formatSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function showError(msg) {
        errorBox.textContent = msg;
        errorBox.style.display = 'block';
    }

    function clearError() {
        errorBox.textContent = '';
        errorBox.style.display = 'none';
    }

    function addFiles(fileList) {
        clearError();
        for (var i = 0; i < fileList.length; i++) {
            var f = fileList[i];
            if (!f.type || !f.type.startsWith('image/')) continue;
            if (f.size > MAX_BYTES) {
                showError(f.name + ' exceeds 15MB limit and was skipped.');
                continue;
            }
            var exists = queue.some(function (item) {
                return item.file.name === f.name && item.file.size === f.size && item.file.lastModified === f.lastModified;
            });
            if (!exists) {
                var baseSort = getBaseSortForCurrentTitle();
                var maxQueued = queue.reduce(function (m, it) {
                    var val = parseInt(it.sortOrder, 10);
                    return isNaN(val) ? m : Math.max(m, val);
                }, baseSort - 1);
                queue.push({
                    file: f,
                    title: '',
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
            queueWrap.style.display = 'none';
            countBadge.style.display = 'none';
            return;
        }

        queueWrap.style.display = 'block';
        countBadge.style.display = 'inline-block';
        countBadge.textContent = queue.length + ' photo' + (queue.length > 1 ? 's' : '') + ' selected';

        queue.forEach(function (item, idx) {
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
            removeBtn.addEventListener('click', function () {
                URL.revokeObjectURL(item.url);
                queue.splice(idx, 1);
                renderQueue();
            });

            imgWrap.appendChild(img);
            imgWrap.appendChild(removeBtn);

            var meta = document.createElement('div');
            meta.className = 'font-size-12 text-muted text-truncate mb-1';
            meta.textContent = item.file.name + ' (' + formatSize(item.file.size) + ')';

            var titleInput = document.createElement('input');
            titleInput.type = 'text';
            titleInput.className = 'form-control form-control-sm mb-2';
            titleInput.placeholder = 'Optional photo title...';
            titleInput.value = item.title;
            titleInput.addEventListener('input', function (e) {
                item.title = e.target.value;
            });

            card.appendChild(imgWrap);
            card.appendChild(meta);
            card.appendChild(titleInput);

            if (hasOrderColumns) {
                var orderRow = document.createElement('div');
                orderRow.className = 'd-flex align-items-center justify-content-between gap-1 mt-auto';

                var orderLabel = document.createElement('span');
                orderLabel.className = 'font-size-12 text-muted';
                orderLabel.textContent = 'Order:';

                var moveLeftBtn = document.createElement('button');
                moveLeftBtn.type = 'button';
                moveLeftBtn.className = 'btn btn-xs btn-outline-secondary';
                moveLeftBtn.innerHTML = '<i class="fas fa-chevron-left"></i>';
                moveLeftBtn.disabled = idx === 0;
                moveLeftBtn.addEventListener('click', function () {
                    if (idx <= 0) return;
                    var prev = queue[idx - 1];
                    queue[idx - 1] = queue[idx];
                    queue[idx] = prev;
                    var baseSort = getBaseSortForCurrentTitle();
                    queue.forEach(function (qItem, qIdx) {
                        qItem.sortOrder = baseSort + qIdx;
                    });
                    renderQueue();
                });

                var sortInput = document.createElement('input');
                sortInput.type = 'number';
                sortInput.min = '0';
                sortInput.max = '99999';
                sortInput.className = 'form-control form-control-sm text-center';
                sortInput.style.width = '68px';
                sortInput.value = item.sortOrder;
                sortInput.addEventListener('input', function (e) {
                    item.sortOrder = e.target.value;
                });

                var moveRightBtn = document.createElement('button');
                moveRightBtn.type = 'button';
                moveRightBtn.className = 'btn btn-xs btn-outline-secondary';
                moveRightBtn.innerHTML = '<i class="fas fa-chevron-right"></i>';
                moveRightBtn.disabled = idx === queue.length - 1;
                moveRightBtn.addEventListener('click', function () {
                    if (idx >= queue.length - 1) return;
                    var next = queue[idx + 1];
                    queue[idx + 1] = queue[idx];
                    queue[idx] = next;
                    var baseSort = getBaseSortForCurrentTitle();
                    queue.forEach(function (qItem, qIdx) {
                        qItem.sortOrder = baseSort + qIdx;
                    });
                    renderQueue();
                });

                orderRow.appendChild(orderLabel);
                orderRow.appendChild(moveLeftBtn);
                orderRow.appendChild(sortInput);
                orderRow.appendChild(moveRightBtn);
                card.appendChild(orderRow);
            }

            col.appendChild(card);
            previewGrid.appendChild(col);
        });
    }

    dropZone.addEventListener('click', function () { fileInput.click(); });
    addMoreBtn.addEventListener('click', function () { fileInput.click(); });
    clearBtn.addEventListener('click', function () {
        queue.forEach(function (item) { URL.revokeObjectURL(item.url); });
        queue = [];
        fileInput.value = '';
        renderQueue();
    });

    fileInput.addEventListener('change', function () {
        if (fileInput.files && fileInput.files.length) {
            addFiles(fileInput.files);
            fileInput.value = '';
        }
    });

    ['dragenter', 'dragover'].forEach(function (evt) {
        dropZone.addEventListener(evt, function (e) {
            e.preventDefault();
            e.stopPropagation();
            dropZone.style.background = '#eff6ff';
            dropZone.style.borderColor = '#2563eb';
        });
    });

    ['dragleave', 'drop'].forEach(function (evt) {
        dropZone.addEventListener(evt, function (e) {
            e.preventDefault();
            e.stopPropagation();
            dropZone.style.background = '#f8fafc';
            dropZone.style.borderColor = '#94a3b8';
        });
    });

    dropZone.addEventListener('drop', function (e) {
        if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length) {
            addFiles(e.dataTransfer.files);
        }
    });

    form.addEventListener('submit', async function (e) {
        if (finalized) return;

        e.preventDefault();
        if (isUploading) return;
        clearError();

        if (!queue.length) {
            showError('Please select at least one installation photo to upload.');
            return;
        }

        isUploading = true;
        submitBtn.disabled = true;
        addMoreBtn.disabled = true;
        clearBtn.disabled = true;
        progressBox.style.display = 'block';
        hiddenContainer.innerHTML = '';

        var defaultTitle = defaultTitleInput ? defaultTitleInput.value.trim() : '';
        var totalBytesAll = queue.reduce(function (sum, item) { return sum + item.file.size; }, 0);
        var uploadedBytesAll = 0;

        try {
            for (var idx = 0; idx < queue.length; idx++) {
                var item = queue[idx];
                var totalChunks = Math.max(1, Math.ceil(item.file.size / CHUNK_SIZE));
                var uploadId = 'gal_' + Date.now() + '_' + idx + '_' + Math.random().toString(36).slice(2, 8);
                var savedName = '';

                for (var c = 0; c < totalChunks; c++) {
                    var start = c * CHUNK_SIZE;
                    var end = Math.min(start + CHUNK_SIZE, item.file.size);
                    var fd = new FormData();
                    fd.append('_token', csrfToken);
                    fd.append('upload_id', uploadId);
                    fd.append('chunk_index', String(c));
                    fd.append('total_chunks', String(totalChunks));
                    fd.append('original_name', item.file.name);
                    fd.append('chunk', item.file.slice(start, end), 'chunk.bin');

                    var resp = await fetch(chunkUrl, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin',
                        body: fd
                    });
                    var data = await resp.json().catch(function () { return {}; });
                    if (!resp.ok) {
                        throw new Error((data.message || 'Upload failed') + ' (' + item.file.name + ')');
                    }

                    uploadedBytesAll += (end - start);
                    var pct = Math.min(100, Math.round((uploadedBytesAll / Math.max(1, totalBytesAll)) * 100));
                    progressBar.style.width = pct + '%';
                    progressPct.textContent = pct + '%';
                    progressLabel.textContent = 'Uploading photo ' + (idx + 1) + ' of ' + queue.length + ' (' + item.file.name + ')...';

                    if (data.done && data.file_name) {
                        savedName = data.file_name;
                    }
                }

                if (!savedName) {
                    throw new Error('Could not finalize ' + item.file.name);
                }

                var fInput = document.createElement('input');
                fInput.type = 'hidden';
                fInput.name = 'uploaded_images[' + idx + '][file]';
                fInput.value = savedName;

                var tInput = document.createElement('input');
                tInput.type = 'hidden';
                tInput.name = 'uploaded_images[' + idx + '][title]';
                tInput.value = item.title.trim() || defaultTitle || item.file.name.replace(/\.[^.]+$/, '').replace(/[_-]+/g, ' ');

                hiddenContainer.appendChild(fInput);
                hiddenContainer.appendChild(tInput);

                if (hasOrderColumns) {
                    var sInput = document.createElement('input');
                    sInput.type = 'hidden';
                    sInput.name = 'uploaded_images[' + idx + '][sort_order]';
                    sInput.value = item.sortOrder !== '' && item.sortOrder !== undefined ? item.sortOrder : (idx + 1);
                    hiddenContainer.appendChild(sInput);
                }
            }

            progressBar.style.width = '100%';
            progressPct.textContent = '100%';
            progressLabel.textContent = 'Saving gallery photos...';
            fileInput.value = '';
            finalized = true;
            form.submit();
        } catch (err) {
            isUploading = false;
            submitBtn.disabled = false;
            addMoreBtn.disabled = false;
            clearBtn.disabled = false;
            showError(err && err.message ? err.message : 'Upload failed. Please try again.');
        }
    });
});
</script>

@endsection
