@php
    $pcWidthVal = old('pc_width', isset($popup) ? ($popup->pc_width ?? 600) : 600);
    $pcHeightVal = old('pc_height', isset($popup) ? $popup->pc_height : '');
    $mobileWidthVal = old('mobile_width', isset($popup) ? ($popup->mobile_width ?? 340) : 340);
    $mobileHeightVal = old('mobile_height', isset($popup) ? $popup->mobile_height : '');
@endphp

<div class="mb-3 p-3 bg-light border rounded">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
        <label class="form-label fw-bold mb-0">Popup Image Size Settings (PC &amp; Mobile View)</label>
        <small class="text-muted">Leave Height blank for automatic aspect ratio</small>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="p-2 bg-white border rounded h-100">
                <div class="fw-semibold small text-primary mb-2">
                    <i class="fas fa-desktop mr-1"></i> PC / Desktop View (&ge; 768px)
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label for="pc_width" class="form-label small mb-1">Width (px)</label>
                        <input type="number" name="pc_width" id="pc_width" class="form-control form-control-sm"
                               min="120" max="1600" value="{{ $pcWidthVal }}" placeholder="600">
                    </div>
                    <div class="col-6">
                        <label for="pc_height" class="form-label small mb-1">Max Height (px)</label>
                        <input type="number" name="pc_height" id="pc_height" class="form-control form-control-sm"
                               min="120" max="1400" value="{{ $pcHeightVal }}" placeholder="Auto">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="p-2 bg-white border rounded h-100">
                <div class="fw-semibold small text-danger mb-2">
                    <i class="fas fa-mobile-alt mr-1"></i> Mobile View (&lt; 768px)
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label for="mobile_width" class="form-label small mb-1">Width (px)</label>
                        <input type="number" name="mobile_width" id="mobile_width" class="form-control form-control-sm"
                               min="120" max="800" value="{{ $mobileWidthVal }}" placeholder="340">
                    </div>
                    <div class="col-6">
                        <label for="mobile_height" class="form-label small mb-1">Max Height (px)</label>
                        <input type="number" name="mobile_height" id="mobile_height" class="form-control form-control-sm"
                               min="120" max="1200" value="{{ $mobileHeightVal }}" placeholder="Auto">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
