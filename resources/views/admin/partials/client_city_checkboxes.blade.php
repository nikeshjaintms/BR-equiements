@php
    $selectedCategoryId = (string) old('category', isset($clientDetail) ? $clientDetail->category : '');
    if (old('sub_categories') !== null) {
        $selectedCityIds = array_map('intval', (array) old('sub_categories', []));
    } elseif (isset($clientDetail)) {
        $selectedCityIds = $clientDetail->subCategories->pluck('id')->map(fn($id) => (int) $id)->all();
        if (empty($selectedCityIds) && !empty($clientDetail->sub_category)) {
            $selectedCityIds = [(int) $clientDetail->sub_category];
        }
    } else {
        $selectedCityIds = [];
    }
@endphp

<div class="mb-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-1">
        <label class="form-label mb-0">Cities / Regional Clusters (Multiple Select) *</label>
        <div class="d-flex align-items-center gap-2">
            <button type="button" id="clientCitiesSelectAllBtn" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 12px;">Select All</button>
            <button type="button" id="clientCitiesClearBtn" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 12px;">Clear</button>
        </div>
    </div>

    <div id="clientCityCheckboxBox" class="border rounded p-3 bg-light" style="max-height: 220px; overflow-y: auto;">
        <div id="clientCityEmptyHint" class="text-muted small">
            Select an Industry Sector above to choose one or more cities.
        </div>
        <div id="clientCityCheckboxGrid" class="row g-2"></div>
    </div>

    <small class="text-muted d-block mt-1">Select all cities where this client has deployments to avoid creating duplicate client entries.</small>
    @error('sub_categories')
        <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
    @enderror
    @error('sub_categories.*')
        <div class="text-danger font-size-12 mt-1">{{ $message }}</div>
    @enderror
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var categorySelect = document.getElementById('category');
    var gridEl = document.getElementById('clientCityCheckboxGrid');
    var hintEl = document.getElementById('clientCityEmptyHint');
    var selectAllBtn = document.getElementById('clientCitiesSelectAllBtn');
    var clearBtn = document.getElementById('clientCitiesClearBtn');

    var citiesByCategory = @json($subCategoriesByCategory);
    var selectedIds = @json($selectedCityIds);

    function renderCityCheckboxes(catId) {
        if (!gridEl || !hintEl) return;
        gridEl.innerHTML = '';

        var list = citiesByCategory[String(catId)] || [];
        if (!catId || !list.length) {
            hintEl.textContent = !catId
                ? 'Select an Industry Sector above to choose one or more cities.'
                : 'No cities found under this industry sector yet. Add cities in Industrial Clusters first.';
            hintEl.style.display = 'block';
            return;
        }

        hintEl.style.display = 'none';
        list.forEach(function (city) {
            var col = document.createElement('div');
            col.className = 'col-sm-6 col-md-4';

            var wrap = document.createElement('div');
            wrap.className = 'form-check bg-white border rounded px-3 py-2 h-100';
            wrap.style.paddingLeft = '2rem';

            var cb = document.createElement('input');
            cb.type = 'checkbox';
            cb.name = 'sub_categories[]';
            cb.value = String(city.id);
            cb.id = 'city_cb_' + city.id;
            cb.className = 'form-check-input client-city-checkbox';
            cb.checked = selectedIds.indexOf(Number(city.id)) !== -1;
            cb.addEventListener('change', function () {
                var cid = Number(city.id);
                var idx = selectedIds.indexOf(cid);
                if (cb.checked && idx === -1) {
                    selectedIds.push(cid);
                } else if (!cb.checked && idx !== -1) {
                    selectedIds.splice(idx, 1);
                }
            });

            var lbl = document.createElement('label');
            lbl.className = 'form-check-label d-block w-100 fw-semibold';
            lbl.setAttribute('for', cb.id);
            lbl.style.cursor = 'pointer';
            lbl.textContent = city.name;

            wrap.appendChild(cb);
            wrap.appendChild(lbl);
            col.appendChild(wrap);
            gridEl.appendChild(col);
        });
    }

    if (categorySelect) {
        categorySelect.addEventListener('change', function () {
            selectedIds = [];
            renderCityCheckboxes(this.value);
        });
        renderCityCheckboxes(categorySelect.value || @json($selectedCategoryId));
    }

    if (selectAllBtn) {
        selectAllBtn.addEventListener('click', function () {
            document.querySelectorAll('.client-city-checkbox').forEach(function (cb) {
                cb.checked = true;
                var cid = Number(cb.value);
                if (selectedIds.indexOf(cid) === -1) selectedIds.push(cid);
            });
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            selectedIds = [];
            document.querySelectorAll('.client-city-checkbox').forEach(function (cb) {
                cb.checked = false;
            });
        });
    }
});
</script>
