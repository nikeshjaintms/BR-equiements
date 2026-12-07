<div class="mb-4 pb-3 border-bottom">
    <h4 class="card-title text-dark fw-bold mb-1">Product Showcase Images</h4>
    <p class="card-title-desc text-muted mb-3">Drag &amp; drop or select multiple images at once for the product main photo and thumbnail gallery.</p>

    @if(isset($product) && $product->images->count() > 0)
        <div class="mb-3">
            <label class="form-label fw-semibold d-block">Current Showcase Images ({{ $product->images->count() }})</label>
            <div class="row g-3">
                @foreach($product->images as $img)
                    <div class="col-md-6 col-xl-4">
                        <div class="border rounded p-2 bg-light h-100 d-flex flex-column">
                            <div class="text-center bg-white border rounded p-1 mb-2" style="height: 110px; display: flex; align-items: center; justify-content: center;">
                                <img src="{{ $img->image_url }}" alt="{{ $img->alt_text ?? $product->product_name }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small mb-1">Alt / Caption</label>
                                <input type="text" name="alt_texts[{{ $img->id }}]" class="form-control form-control-sm" value="{{ $img->alt_text }}" placeholder="Image caption">
                            </div>
                            <div class="d-flex align-items-center justify-content-between gap-2 mt-auto">
                                <div style="width: 80px;">
                                    <label class="form-label small mb-1">Order</label>
                                    <input type="number" name="sort_orders[{{ $img->id }}]" class="form-control form-control-sm" min="0" value="{{ $img->sort_order }}">
                                </div>
                                <div class="form-check pt-3">
                                    <input class="form-check-input" type="checkbox" name="remove_images[]" id="remove_img_{{ $img->id }}" value="{{ $img->id }}">
                                    <label class="form-check-label small text-danger fw-semibold" for="remove_img_{{ $img->id }}">
                                        Remove
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="mb-2">
        <label class="form-label fw-semibold d-flex align-items-center justify-content-between">
            <span>{{ isset($product) && $product->images->count() > 0 ? 'Add Multiple Product Images' : 'Upload Multiple Product Images' }}</span>
            <span id="prodQueueBadge" class="badge bg-primary" style="display: none;">0 selected</span>
        </label>

        <div id="prodImageDropZone" class="border rounded p-4 text-center"
             style="border: 2px dashed #94a3b8 !important; background: #f8fafc; cursor: pointer; transition: all 0.2s ease;">
            <i class="fas fa-images text-primary mb-2" style="font-size: 30px;"></i>
            <div class="fw-bold text-dark mb-1">Drag &amp; Drop multiple product images here, or click to browse</div>
            <div class="text-muted small">Select multiple JPG, PNG, GIF, SVG, or WebP files at once (up to 15MB each). You can also add more before saving.</div>
            <input type="file" id="product_images" name="images[]" class="d-none" accept="image/*" multiple>
        </div>
    </div>

    <div id="prodQueueWrap" class="mt-3" style="display: none;">
        <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
            <span class="fw-semibold small text-dark">Selected Images Ready to Upload</span>
            <div class="d-flex gap-2">
                <button type="button" id="prodAddMoreBtn" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-plus me-1"></i> Add More Images
                </button>
                <button type="button" id="prodClearQueueBtn" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-times me-1"></i> Clear Selection
                </button>
            </div>
        </div>
        <div id="prodPreviewGrid" class="row g-3"></div>
    </div>

    <div id="prodUploadProgressBox" class="mt-3" style="display: none;">
        <div class="d-flex justify-content-between small fw-semibold mb-1">
            <span id="prodUploadProgressLabel">Uploading images...</span>
            <span id="prodUploadProgressPct">0%</span>
        </div>
        <div class="progress" style="height: 12px;">
            <div id="prodUploadProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%;"></div>
        </div>
    </div>

    <div id="prodUploadErrorBox" class="alert alert-danger small mt-2 mb-0" style="display: none;"></div>
    <div id="prodUploadedHiddenContainer"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var dropZone = document.getElementById('prodImageDropZone');
    var fileInput = document.getElementById('product_images');
    var form = dropZone ? dropZone.closest('form') : null;
    var queueWrap = document.getElementById('prodQueueWrap');
    var previewGrid = document.getElementById('prodPreviewGrid');
    var countBadge = document.getElementById('prodQueueBadge');
    var addMoreBtn = document.getElementById('prodAddMoreBtn');
    var clearBtn = document.getElementById('prodClearQueueBtn');
    var progressBox = document.getElementById('prodUploadProgressBox');
    var progressBar = document.getElementById('prodUploadProgressBar');
    var progressLabel = document.getElementById('prodUploadProgressLabel');
    var progressPct = document.getElementById('prodUploadProgressPct');
    var errorBox = document.getElementById('prodUploadErrorBox');
    var hiddenContainer = document.getElementById('prodUploadedHiddenContainer');

    if (!form || !dropZone || !fileInput) return;

    var CHUNK_SIZE = 1024 * 1024;
    var MAX_BYTES = 15 * 1024 * 1024;
    var chunkUrl = @json(route('products.upload_image_chunk'));
    var csrfToken = @json(csrf_token());
    var queue = [];
    var isUploading = false;
    var finalized = false;

    function formatSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function showError(msg) {
        if (errorBox) {
            errorBox.textContent = msg;
            errorBox.style.display = 'block';
        }
    }

    function clearError() {
        if (errorBox) {
            errorBox.textContent = '';
            errorBox.style.display = 'none';
        }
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
                queue.push({
                    file: f,
                    alt: '',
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
        countBadge.textContent = queue.length + ' selected';

        queue.forEach(function (item, idx) {
            var col = document.createElement('div');
            col.className = 'col-xl-3 col-md-4 col-sm-6';

            var card = document.createElement('div');
            card.className = 'border rounded p-2 h-100 d-flex flex-column bg-white shadow-sm';

            var imgWrap = document.createElement('div');
            imgWrap.className = 'position-relative mb-2 rounded overflow-hidden bg-light border';
            imgWrap.style.height = '110px';

            var img = document.createElement('img');
            img.src = item.url;
            img.alt = item.file.name;
            img.style.width = '100%';
            img.style.height = '100%';
            img.style.objectFit = 'cover';

            var removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'btn btn-sm btn-danger position-absolute';
            removeBtn.style.top = '5px';
            removeBtn.style.right = '5px';
            removeBtn.style.padding = '1px 6px';
            removeBtn.innerHTML = '&times;';
            removeBtn.addEventListener('click', function () {
                URL.revokeObjectURL(item.url);
                queue.splice(idx, 1);
                renderQueue();
            });

            imgWrap.appendChild(img);
            imgWrap.appendChild(removeBtn);

            var meta = document.createElement('div');
            meta.className = 'small text-muted text-truncate mb-1';
            meta.textContent = item.file.name + ' (' + formatSize(item.file.size) + ')';

            var altInput = document.createElement('input');
            altInput.type = 'text';
            altInput.className = 'form-control form-control-sm';
            altInput.placeholder = 'Optional caption / alt...';
            altInput.value = item.alt;
            altInput.addEventListener('input', function (e) {
                item.alt = e.target.value;
            });

            card.appendChild(imgWrap);
            card.appendChild(meta);
            card.appendChild(altInput);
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
        if (finalized || !queue.length) {
            return;
        }

        e.preventDefault();
        if (isUploading) return;
        isUploading = true;
        clearError();

        var submitButtons = form.querySelectorAll('button[type="submit"]');
        submitButtons.forEach(function (btn) { btn.disabled = true; });
        addMoreBtn.disabled = true;
        clearBtn.disabled = true;
        progressBox.style.display = 'block';
        hiddenContainer.innerHTML = '';

        var totalBytesAll = queue.reduce(function (sum, item) { return sum + item.file.size; }, 0);
        var uploadedBytesAll = 0;

        try {
            for (var idx = 0; idx < queue.length; idx++) {
                var item = queue[idx];
                var totalChunks = Math.max(1, Math.ceil(item.file.size / CHUNK_SIZE));
                var uploadId = 'pi_' + Date.now() + '_' + idx + '_' + Math.random().toString(36).slice(2, 8);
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
                    progressLabel.textContent = 'Uploading image ' + (idx + 1) + ' of ' + queue.length + ' (' + item.file.name + ')...';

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

                var aInput = document.createElement('input');
                aInput.type = 'hidden';
                aInput.name = 'uploaded_images[' + idx + '][alt]';
                aInput.value = item.alt;

                hiddenContainer.appendChild(fInput);
                hiddenContainer.appendChild(aInput);
            }

            progressBar.style.width = '100%';
            progressPct.textContent = '100%';
            progressLabel.textContent = 'Saving product details...';
            fileInput.value = '';
            finalized = true;
            form.submit();
        } catch (err) {
            isUploading = false;
            submitButtons.forEach(function (btn) { btn.disabled = false; });
            addMoreBtn.disabled = false;
            clearBtn.disabled = false;
            showError(err && err.message ? err.message : 'Image upload failed. Please try again.');
        }
    });
});
</script>
