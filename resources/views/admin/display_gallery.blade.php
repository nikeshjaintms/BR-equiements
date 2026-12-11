@extends('admin.layouts.layout')
@section('content')

<div class="container-fluid">
                        
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Project Installation Gallery</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li><a href="{{ route('admin_home') }}">Home</a></li> / 
                        <li class="breadcrumb-item active">Gallery</li>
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
                    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                        <div>
                            <h4 class="card-title mb-1">Installation Image Records</h4>
                            <p class="text-muted font-size-13 mb-0">
                                Photos sharing a title appear as a single card on the website gallery. Drag &amp; drop cards or photos (or use arrows / numbers) to reorder — changes save automatically, and the first photo in each card is used as its cover image.
                            </p>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            @if(($hasOrderColumns ?? false) && ($galleryAlbums ?? collect())->isNotEmpty())
                                <span id="galleryOrderStatus" class="drag-order-status" style="display: none;"></span>
                                <button type="submit" form="galleryOrderForm" class="btn btn-success">
                                    <i class="fas fa-sort-numeric-down me-1"></i> Save Image Order
                                </button>
                            @endif
                            <a href="{{ route('galleries.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i> Upload Installation Photo
                            </a>
                        </div>
                    </div>

                    @if(!($hasOrderColumns ?? false))
                        <div class="alert alert-warning font-size-13">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            Gallery ordering columns are not yet in the database. Please run <code>php artisan migrate</code> to enable saving custom image order.
                        </div>
                    @endif

                    @include('flash_data')

                    <form id="galleryOrderForm" action="{{ route('galleries.update_order') }}" method="POST">
                        @csrf
                    </form>

                    @if(($galleryAlbums ?? collect())->isNotEmpty())
                        <div class="row mb-3">
                            <div class="col-md-4 ms-auto">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light"><i class="fas fa-search text-muted"></i></span>
                                    <input type="text" id="galleryAlbumSearch" class="form-control" placeholder="Filter by gallery card title...">
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="galleryAlbumsTable">
                            <thead>
                                <tr>
                                    @if($hasOrderColumns ?? false)
                                        <th style="width: 105px;">Card Order</th>
                                    @endif
                                    <th style="min-width: 210px;">Gallery Card Title</th>
                                    <th>Photos in Card (Order / Edit / Delete)</th>
                                    <th style="width: 120px;">Latest Upload</th>
                                    <th style="width: 135px;" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse (($galleryAlbums ?? collect()) as $album)
                                @php
                                    $photos = $album['photos'] ?? [];
                                    $photoCount = count($photos);
                                    $encodedKey = base64_encode($album['key']);
                                @endphp
                                <tr class="gallery-album-row {{ ($hasOrderColumns ?? false) ? 'drag-order-item' : '' }}" data-title="{{ mb_strtolower($album['title']) }}">
                                    @if($hasOrderColumns ?? false)
                                        <td>
                                            <div class="d-flex align-items-center gap-1">
                                                <span class="drag-handle" title="Drag card row to reorder">
                                                    <i class="fas fa-grip-vertical"></i>
                                                </span>
                                                <input type="number"
                                                       form="galleryOrderForm"
                                                       name="album_orders[{{ $encodedKey }}]"
                                                       value="{{ $album['album_order'] ?? 0 }}"
                                                       min="0"
                                                       max="99999"
                                                       class="form-control form-control-sm text-center fw-bold gallery-album-order-input"
                                                       style="width: 72px;"
                                                       title="Card display order on Gallery page">
                                            </div>
                                        </td>
                                    @endif
                                    <td>
                                        <div class="fw-bold" style="color: #182c5b; font-size: 14.5px;">{{ $album['title'] }}</div>
                                        <span class="badge bg-light text-primary border mt-1 font-size-12">
                                            <i class="fas fa-images me-1"></i>{{ $photoCount }} {{ $photoCount === 1 ? 'Photo' : 'Photos' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-2 gallery-photos-strip">
                                            @foreach($photos as $pIdx => $photo)
                                                <div class="border rounded bg-light p-1 gallery-photo-tile {{ ($hasOrderColumns ?? false) ? 'drag-order-item' : '' }}" style="width: 106px;">
                                                    <div class="position-relative rounded overflow-hidden bg-dark" style="width: 100%; height: 64px;">
                                                        <img src="{{ $photo['url'] }}" alt="{{ $album['title'] }}" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                                        @if($pIdx === 0)
                                                            <span class="badge bg-success position-absolute" style="top: 3px; left: 3px; font-size: 9px; padding: 2px 5px;" title="Shown as card cover on website">Cover</span>
                                                        @endif
                                                        <div class="position-absolute d-flex gap-1" style="top: 3px; right: 3px;">
                                                            <a href="{{ route('galleries.edit', $photo['id']) }}" class="btn btn-xs btn-light border" style="padding: 1px 4px; font-size: 10px; line-height: 1.2;" title="Edit / Replace Photo">
                                                                <i class="fas fa-edit text-primary"></i>
                                                            </a>
                                                            <form action="{{ route('galleries.destroy', $photo['id']) }}" method="POST" onsubmit="return confirm('Delete this photo from {{ addslashes($album['title']) }}?');" style="display:inline;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-xs btn-light border" style="padding: 1px 4px; font-size: 10px; line-height: 1.2;" title="Delete Photo">
                                                                    <i class="fas fa-trash-alt text-danger"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    @if($hasOrderColumns ?? false)
                                                        <div class="d-flex align-items-center justify-content-between gap-1 mt-1">
                                                            <button type="button" class="btn btn-xs btn-outline-secondary gallery-move-left" style="padding: 1px 5px; font-size: 10px;" title="Move left">
                                                                <i class="fas fa-chevron-left"></i>
                                                            </button>
                                                            <input type="number"
                                                                   form="galleryOrderForm"
                                                                   name="sort_orders[{{ $photo['id'] }}]"
                                                                   value="{{ $photo['sort_order'] ?? ($pIdx + 1) }}"
                                                                   min="0"
                                                                   max="99999"
                                                                   class="form-control form-control-sm text-center gallery-photo-order-input"
                                                                   style="height: 24px; padding: 0 4px; font-size: 11px;"
                                                                   title="Photo order inside this card">
                                                            <button type="button" class="btn btn-xs btn-outline-secondary gallery-move-right" style="padding: 1px 5px; font-size: 10px;" title="Move right">
                                                                <i class="fas fa-chevron-right"></i>
                                                            </button>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td>{{ !empty($album['latest_created_at']) ? $album['latest_created_at']->format('d M Y') : '—' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('galleries.create', ['title' => $album['title']]) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-plus me-1"></i> Add Photos
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="{{ ($hasOrderColumns ?? false) ? 5 : 4 }}" class="text-center text-muted py-4">
                                        No installation photos uploaded yet.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(($hasOrderColumns ?? false) && ($galleryAlbums ?? collect())->isNotEmpty())
                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" form="galleryOrderForm" class="btn btn-success">
                                <i class="fas fa-sort-numeric-down me-1"></i> Save Image Order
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
    var searchInput = document.getElementById('galleryAlbumSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            var q = searchInput.value.trim().toLowerCase();
            document.querySelectorAll('#galleryAlbumsTable .gallery-album-row').forEach(function (row) {
                var title = row.getAttribute('data-title') || '';
                row.style.display = (!q || title.indexOf(q) !== -1) ? '' : 'none';
            });
        });
    }

    var orderForm = document.getElementById('galleryOrderForm');
    var statusEl = document.getElementById('galleryOrderStatus');
    var hasOrderColumns = @json((bool) ($hasOrderColumns ?? false));
    var scheduleSave = (hasOrderColumns && window.AdminDragOrder && orderForm)
        ? window.AdminDragOrder.createAutoSaver(orderForm, statusEl)
        : function () {};

    function renumberAlbums() {
        var tbody = document.querySelector('#galleryAlbumsTable tbody');
        if (!tbody) return;
        tbody.querySelectorAll('.gallery-album-row').forEach(function (row, idx) {
            var input = row.querySelector('.gallery-album-order-input');
            if (input) {
                input.value = idx + 1;
            }
        });
    }

    function renumberStrip(strip) {
        var tiles = strip.querySelectorAll('.gallery-photo-tile');
        tiles.forEach(function (tile, idx) {
            var input = tile.querySelector('.gallery-photo-order-input');
            if (input) {
                input.value = idx + 1;
            }
            var existingCover = tile.querySelector('.badge.bg-success');
            if (idx === 0) {
                if (!existingCover) {
                    var imgWrap = tile.querySelector('.position-relative');
                    if (imgWrap) {
                        var badge = document.createElement('span');
                        badge.className = 'badge bg-success position-absolute';
                        badge.style.top = '3px';
                        badge.style.left = '3px';
                        badge.style.fontSize = '9px';
                        badge.style.padding = '2px 5px';
                        badge.textContent = 'Cover';
                        imgWrap.appendChild(badge);
                    }
                }
            } else if (existingCover) {
                existingCover.remove();
            }
        });
    }

    if (hasOrderColumns && window.AdminDragOrder) {
        var albumTbody = document.querySelector('#galleryAlbumsTable tbody');
        if (albumTbody) {
            window.AdminDragOrder.init({
                container: albumTbody,
                itemSelector: '.gallery-album-row',
                mode: 'vertical',
                ignoreSelector: '.gallery-photo-tile, input, button, a, select, textarea, label, form',
                onReorder: function () {
                    renumberAlbums();
                    scheduleSave(100);
                }
            });
        }

        document.querySelectorAll('.gallery-photos-strip').forEach(function (strip) {
            window.AdminDragOrder.init({
                container: strip,
                itemSelector: '.gallery-photo-tile',
                mode: 'grid',
                onReorder: function () {
                    renumberStrip(strip);
                    scheduleSave(100);
                }
            });
        });
    }

    document.querySelectorAll('.gallery-photos-strip').forEach(function (strip) {
        strip.addEventListener('click', function (e) {
            var leftBtn = e.target.closest('.gallery-move-left');
            var rightBtn = e.target.closest('.gallery-move-right');
            if (!leftBtn && !rightBtn) return;

            var tile = e.target.closest('.gallery-photo-tile');
            if (!tile) return;

            if (leftBtn && tile.previousElementSibling) {
                strip.insertBefore(tile, tile.previousElementSibling);
                renumberStrip(strip);
                scheduleSave(300);
            } else if (rightBtn && tile.nextElementSibling) {
                strip.insertBefore(tile.nextElementSibling, tile);
                renumberStrip(strip);
                scheduleSave(300);
            }
        });
    });
});
</script>

@endsection
