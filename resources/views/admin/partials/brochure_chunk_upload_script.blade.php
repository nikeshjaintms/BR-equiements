<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('brochureUploadForm');
    var fileInput = document.getElementById('file');
    var uploadedHidden = document.getElementById('uploaded_file_name');
    var submitBtn = document.getElementById('brochureSubmitBtn');
    var progressWrap = document.getElementById('brochureUploadProgressWrap');
    var progressBar = document.getElementById('brochureUploadProgressBar');
    var progressText = document.getElementById('brochureUploadProgressText');
    var errorBox = document.getElementById('brochureUploadError');

    if (!form || !fileInput || !uploadedHidden) return;

    var CHUNK_SIZE = 1024 * 1024; // 1MB chunks to stay well under PHP 2M/8M limits
    var MAX_BYTES = 128 * 1024 * 1024;
    var chunkUrl = @json(route('brochures.upload_chunk'));
    var csrfToken = @json(csrf_token());
    var isUploading = false;

    function showError(msg) {
        if (errorBox) {
            errorBox.textContent = msg;
            errorBox.classList.remove('d-none');
        } else {
            alert(msg);
        }
    }

    function clearError() {
        if (errorBox) {
            errorBox.textContent = '';
            errorBox.classList.add('d-none');
        }
    }

    function setProgress(percent, label) {
        if (progressWrap) progressWrap.classList.remove('d-none');
        if (progressBar) {
            progressBar.style.width = percent + '%';
            progressBar.setAttribute('aria-valuenow', String(percent));
            progressBar.textContent = percent + '%';
        }
        if (progressText && label) {
            progressText.textContent = label;
        }
    }

    fileInput.addEventListener('change', function () {
        uploadedHidden.value = '';
        clearError();
        if (progressWrap) progressWrap.classList.add('d-none');
    });

    form.addEventListener('submit', async function (e) {
        if (uploadedHidden.value || !fileInput.files || !fileInput.files.length) {
            return;
        }

        e.preventDefault();
        if (isUploading) return;
        clearError();

        var file = fileInput.files[0];
        var isPdf = (file.type === 'application/pdf') || /\.pdf$/i.test(file.name);
        if (!isPdf) {
            showError('Please choose a valid PDF file.');
            return;
        }
        if (file.size <= 0 || file.size > MAX_BYTES) {
            showError('The brochure PDF must not exceed 128MB.');
            return;
        }

        isUploading = true;
        if (submitBtn) submitBtn.disabled = true;

        var totalChunks = Math.max(1, Math.ceil(file.size / CHUNK_SIZE));
        var uploadId = 'br_' + Date.now() + '_' + Math.random().toString(36).slice(2, 10);

        try {
            var finalFileName = '';
            for (var chunkIndex = 0; chunkIndex < totalChunks; chunkIndex++) {
                var start = chunkIndex * CHUNK_SIZE;
                var end = Math.min(start + CHUNK_SIZE, file.size);
                var blob = file.slice(start, end);

                var fd = new FormData();
                fd.append('_token', csrfToken);
                fd.append('upload_id', uploadId);
                fd.append('chunk_index', String(chunkIndex));
                fd.append('total_chunks', String(totalChunks));
                fd.append('chunk', blob, 'chunk.bin');

                var pct = Math.round(((chunkIndex + 0.5) / totalChunks) * 100);
                setProgress(pct, 'Uploading PDF (' + (chunkIndex + 1) + ' of ' + totalChunks + ')...');

                var resp = await fetch(chunkUrl, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin',
                    body: fd
                });

                var data = await resp.json().catch(function () { return {}; });
                if (!resp.ok) {
                    throw new Error(data.message || ('Upload failed (HTTP ' + resp.status + ').'));
                }

                pct = Math.round(((chunkIndex + 1) / totalChunks) * 100);
                setProgress(pct, 'Uploading PDF (' + (chunkIndex + 1) + ' of ' + totalChunks + ')...');

                if (data.done && data.file_name) {
                    finalFileName = data.file_name;
                }
            }

            if (!finalFileName) {
                throw new Error('Server did not finalize the uploaded PDF.');
            }

            setProgress(100, 'Saving brochure...');
            uploadedHidden.value = finalFileName;
            fileInput.removeAttribute('required');
            fileInput.value = '';
            form.submit();
        } catch (err) {
            isUploading = false;
            if (submitBtn) submitBtn.disabled = false;
            showError(err && err.message ? err.message : 'PDF upload failed. Please try again.');
        }
    });
});
</script>
