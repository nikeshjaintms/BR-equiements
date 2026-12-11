@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Section &amp; System Galleries</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> /
                        <li class="breadcrumb-item active">Section Galleries</li>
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
                            <h4 class="card-title mb-1">Process Steps &amp; Lift System Photos</h4>
                            <p class="text-muted font-size-13 mb-0">
                                Manage popup gallery photos for the 4 Process Steps and cover + gallery photos for the 3 Lift System cards. Drag &amp; drop rows (or use ↑ / ↓ arrows or order numbers) — changes save automatically.
                            </p>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            @if ($items->isNotEmpty())
                                <span id="sectionOrderStatus" class="drag-order-status" style="display: none;"></span>
                                <button type="submit" form="sectionGalleryOrderForm" class="btn btn-success">
                                    <i class="fas fa-sort-numeric-down me-1"></i> Save Order
                                </button>
                                <form action="{{ route('section_galleries.clear') }}" method="POST"
                                      onsubmit="return confirm('{{ $selectedSection ? 'Remove all photos in this section?' : 'Remove ALL section photos?' }}');"
                                      style="display:inline;">
                                    @csrf
                                    @if ($selectedSection)
                                        <input type="hidden" name="section" value="{{ $selectedSection }}">
                                    @endif
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="fas fa-trash-alt mr-1"></i>
                                        {{ $selectedSection ? 'Clear This Section' : 'Remove All Photos' }}
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('section_galleries.create', $selectedSection ? ['section' => $selectedSection] : []) }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i> Upload Section Photos
                            </a>
                        </div>
                    </div>

                    <!-- Section Filter Pills -->
                    <div class="d-flex flex-wrap gap-2 mb-4 pb-3 border-bottom">
                        <a href="{{ route('section_galleries.index') }}"
                           class="btn btn-sm {{ !$selectedSection ? 'btn-primary' : 'btn-outline-secondary' }}">
                            All Sections ({{ $counts->sum() }})
                        </a>
                        @foreach ($sections as $key => $meta)
                            <a href="{{ route('section_galleries.index', ['section' => $key]) }}"
                               class="btn btn-sm {{ $selectedSection === $key ? 'btn-primary' : 'btn-outline-secondary' }}">
                                {{ $meta['label'] }} ({{ $counts[$key] ?? 0 }})
                            </a>
                        @endforeach
                    </div>

                    @include('flash_data')

                    <form id="sectionGalleryOrderForm" action="{{ route('section_galleries.update_order') }}" method="POST">
                        @csrf
                        @if ($selectedSection)
                            <input type="hidden" name="section" value="{{ $selectedSection }}">
                        @endif
                    </form>

                    @if ($items->isNotEmpty())
                        <div class="row mb-3">
                            <div class="col-md-4 ms-auto">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light"><i class="fas fa-search text-muted"></i></span>
                                    <input type="text" id="sectionGallerySearch" class="form-control" placeholder="Filter by caption or section...">
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="sectionGalleryTable">
                            <thead>
                                <tr>
                                    <th style="width: 175px;">Order</th>
                                    <th style="width: 110px;">Preview</th>
                                    <th>Section</th>
                                    <th>Caption / Title</th>
                                    <th style="width: 120px;">Card Cover</th>
                                    <th style="width: 100px;">Status</th>
                                    <th style="width: 120px;" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="sectionGalleryTbody">
                                @forelse ($items as $item)
                                @php
                                    $sectionMeta = $sections[$item->section_key] ?? ['label' => $item->section_key, 'has_card_cover' => false];
                                @endphp
                                <tr class="section-gallery-row drag-order-item"
                                    data-section="{{ $item->section_key }}"
                                    data-search="{{ mb_strtolower(($sectionMeta['label'] ?? '') . ' ' . ($item->title ?? '') . ' ' . $item->image) }}">
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <span class="drag-handle" title="Drag row to reorder">
                                                <i class="fas fa-grip-vertical"></i>
                                            </span>
                                            <button type="button" class="btn btn-xs btn-outline-secondary sec-move-up" style="padding: 3px 6px;" title="Move Up">
                                                <i class="fas fa-arrow-up"></i>
                                            </button>
                                            <input type="number"
                                                   form="sectionGalleryOrderForm"
                                                   name="sort_orders[{{ $item->id }}]"
                                                   value="{{ $item->sort_order }}"
                                                   min="0"
                                                   max="99999"
                                                   class="form-control form-control-sm text-center fw-bold sec-order-input"
                                                   style="width: 68px;">
                                            <button type="button" class="btn btn-xs btn-outline-secondary sec-move-down" style="padding: 3px 6px;" title="Move Down">
                                                <i class="fas fa-arrow-down"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="width: 84px; height: 56px; border-radius: 6px; overflow: hidden; border: 1.5px solid #cbd5e1; background: #0f172a;">
                                            <img src="{{ \App\Models\SectionGallery::imageUrl($item->image) }}" alt="" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-dark">{{ $sectionMeta['label'] }}</span>
                                    </td>
                                    <td>
                                        <span style="font-weight: 600; color: #182c5b; font-size: 13.5px;">{{ $item->title ?? '—' }}</span>
                                        <div class="text-muted font-size-12 text-truncate" style="max-width: 320px;">{{ $item->image }}</div>
                                    </td>
                                    <td>
                                        @if ($sectionMeta['has_card_cover'])
                                            @if ($item->is_cover)
                                                <span class="badge bg-success"><i class="fas fa-star me-1"></i> Cover</span>
                                            @else
                                                <form action="{{ route('section_galleries.set_cover', $item->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-primary" title="Use as Card Thumbnail">
                                                        Set Cover
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <span class="text-muted font-size-12">Popup only</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('section_galleries.toggle_active', $item->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm {{ $item->is_active ? 'btn-success' : 'btn-secondary' }}" title="Toggle Visibility">
                                                {{ $item->is_active ? 'Active' : 'Hidden' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('section_galleries.edit', $item->id) }}" class="btn-action-edit" title="Edit Photo">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('section_galleries.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete this section photo?');" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-delete" title="Delete Photo">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        No section photos found.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($items->isNotEmpty())
                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" form="sectionGalleryOrderForm" class="btn btn-success">
                                <i class="fas fa-sort-numeric-down me-1"></i> Save Order
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/admin-drag-order.js') }}?v={{ file_exists(public_path('js/admin-drag-order.js')) ? filemtime(public_path('js/admin-drag-order.js')) : time() }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var searchInput = document.getElementById('sectionGallerySearch');
    var tbody = document.getElementById('sectionGalleryTbody');
    var orderForm = document.getElementById('sectionGalleryOrderForm');
    var statusEl = document.getElementById('sectionOrderStatus');
    var scheduleSave = (window.AdminDragOrder && orderForm)
        ? window.AdminDragOrder.createAutoSaver(orderForm, statusEl)
        : function () {};

    if (searchInput && tbody) {
        searchInput.addEventListener('input', function () {
            var q = searchInput.value.trim().toLowerCase();
            tbody.querySelectorAll('.section-gallery-row').forEach(function (row) {
                var text = row.getAttribute('data-search') || '';
                row.style.display = (!q || text.indexOf(q) !== -1) ? '' : 'none';
            });
        });
    }

    function renumberSection(sectionKey) {
        if (!tbody) return;
        var rows = Array.prototype.filter.call(
            tbody.querySelectorAll('.section-gallery-row'),
            function (row) { return row.getAttribute('data-section') === sectionKey; }
        );
        rows.forEach(function (row, idx) {
            var input = row.querySelector('.sec-order-input');
            if (input) {
                input.value = idx + 1;
            }
        });
    }

    if (tbody && window.AdminDragOrder) {
        window.AdminDragOrder.init({
            container: tbody,
            itemSelector: '.section-gallery-row',
            mode: 'vertical',
            groupAttr: 'data-section',
            onReorder: function (_container, movedRow) {
                var sectionKey = movedRow ? movedRow.getAttribute('data-section') : null;
                if (sectionKey) {
                    renumberSection(sectionKey);
                }
                scheduleSave(100);
            }
        });
    }

    if (tbody) {
        tbody.addEventListener('click', function (e) {
            var upBtn = e.target.closest('.sec-move-up');
            var downBtn = e.target.closest('.sec-move-down');
            if (!upBtn && !downBtn) return;

            var row = e.target.closest('.section-gallery-row');
            if (!row) return;

            var sectionKey = row.getAttribute('data-section');
            if (upBtn) {
                var prev = row.previousElementSibling;
                while (prev && prev.style.display === 'none') {
                    prev = prev.previousElementSibling;
                }
                if (prev && prev.getAttribute('data-section') === sectionKey) {
                    tbody.insertBefore(row, prev);
                    renumberSection(sectionKey);
                    scheduleSave(300);
                }
            } else if (downBtn) {
                var next = row.nextElementSibling;
                while (next && next.style.display === 'none') {
                    next = next.nextElementSibling;
                }
                if (next && next.getAttribute('data-section') === sectionKey) {
                    tbody.insertBefore(next, row);
                    renumberSection(sectionKey);
                    scheduleSave(300);
                }
            }
        });
    }
});
</script>

@endsection
