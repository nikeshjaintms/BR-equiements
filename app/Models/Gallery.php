<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use App\Models\GalleryCategory;

class Gallery extends Model
{
    use HasFactory;

    protected $table = 'galleries';

    protected $primaryKey = 'id';

    protected $fillable = [
        // 'category',
        'image',
        'image_name',
        'album_order',
        'sort_order',
    ];

    protected $casts = [
        'album_order' => 'integer',
        'sort_order' => 'integer',
    ];

    /**
     * Check whether ordering columns exist on the galleries table.
     */
    public static function hasOrderColumns(): bool
    {
        static $hasColumns = null;
        if ($hasColumns !== null) {
            return $hasColumns;
        }

        try {
            $hasColumns = Schema::hasTable('galleries')
                && Schema::hasColumn('galleries', 'album_order')
                && Schema::hasColumn('galleries', 'sort_order');
        } catch (\Throwable $e) {
            $hasColumns = false;
        }

        return $hasColumns;
    }

    /**
     * Normalize a gallery card title consistently across grouping and updates.
     */
    public static function normalizeTitle(?string $title): string
    {
        $clean = trim((string) $title);
        return $clean !== '' ? $clean : 'Hydraulic Goods Lift';
    }

    /**
     * Return a query ordered by card order, photo order, and ID.
     */
    public static function orderedQuery()
    {
        $query = self::query();
        if (self::hasOrderColumns()) {
            $query->orderBy('album_order', 'asc')
                ->orderBy('sort_order', 'asc');
        }

        return $query->orderBy('id', 'asc');
    }

    /**
     * Group gallery records by normalized title so multiple photos under the
     * same heading display as one album card and open together in the viewer.
     */
    public static function groupedAlbums()
    {
        $query = self::query();
        $hasOrder = self::hasOrderColumns();
        if ($hasOrder) {
            $query->orderBy('sort_order', 'asc');
        }
        $rows = $query->orderBy('id', 'asc')->get();

        $groups = [];

        foreach ($rows as $row) {
            $title = self::normalizeTitle($row->image_name);
            $key = mb_strtolower($title);
            $rowAlbumOrder = $hasOrder ? (int) ($row->album_order ?? 0) : 0;
            $rowSortOrder = $hasOrder ? (int) ($row->sort_order ?? 0) : 0;

            if (!isset($groups[$key])) {
                $groups[$key] = [
                    'key' => $key,
                    'title' => $title,
                    'cover_image' => $row->image,
                    'cover_url' => asset('gallery/' . $row->image),
                    'album_order' => $rowAlbumOrder,
                    'latest_id' => $row->id,
                    'latest_created_at' => $row->created_at,
                    'photos' => [],
                ];
            } else {
                if ($rowAlbumOrder < $groups[$key]['album_order']) {
                    $groups[$key]['album_order'] = $rowAlbumOrder;
                }
            }

            if ($row->id > $groups[$key]['latest_id']) {
                $groups[$key]['latest_id'] = $row->id;
                $groups[$key]['latest_created_at'] = $row->created_at;
            }

            $groups[$key]['photos'][] = [
                'id' => $row->id,
                'title' => $title,
                'image' => $row->image,
                'url' => asset('gallery/' . $row->image),
                'sort_order' => $rowSortOrder,
                'album_order' => $rowAlbumOrder,
                'created_at' => $row->created_at,
            ];
        }

        return collect(array_values($groups))
            ->sort(function ($a, $b) use ($hasOrder) {
                if ($hasOrder) {
                    $cmp = ($a['album_order'] ?? 0) <=> ($b['album_order'] ?? 0);
                    if ($cmp !== 0) {
                        return $cmp;
                    }
                }
                return ($b['latest_id'] ?? 0) <=> ($a['latest_id'] ?? 0);
            })
            ->values();
    }

    // protected $casts = [
    //     'image' => 'array',
    // ];
    // public function getCategory() {
    //     return $this->hasOne(GalleryCategory::class,'id','category');
    // }
    
}
