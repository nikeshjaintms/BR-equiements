<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductDetails extends Model
{
    use HasFactory;
    
    protected $table = 'product_details';

    protected $primaryKey = 'id';

    protected $fillable = [
        'product',
        'description',
        'meta_description',
    ];

    // protected $casts = [
    //     'image' => 'array',
    // ];

    public function getProduct() {
        return $this->hasOne(Products::class,'id','product');
    }

    /**
     * Parse meta_description HTML/text into an array of clean detail strings.
     */
    public function getKeyDetailsArray(): array
    {
        if (empty($this->meta_description)) {
            return [];
        }

        $raw = $this->meta_description;
        $items = [];

        // 1. If it contains <li> tags
        if (preg_match_all('/<li[^>]*>(.*?)<\/li>/is', $raw, $matches)) {
            foreach ($matches[1] as $item) {
                $cleaned = trim(strip_tags($item, '<strong><b><em><i><span><a>'));
                $cleaned = preg_replace('/^(&nbsp;|\s|»|&raquo;|-|\*)+/u', '', $cleaned);
                $cleaned = trim($cleaned);
                if (!empty($cleaned) && $cleaned !== '&nbsp;' && !str_starts_with(strtolower($cleaned), 'below some of key details')) {
                    $items[] = $cleaned;
                }
            }
        } elseif (preg_match_all('/<p[^>]*>(.*?)<\/p>/is', $raw, $matches)) {
            // 2. If it contains <p> tags
            foreach ($matches[1] as $p) {
                $subParts = preg_split('/<br\s*\/?>|&raquo;|»/i', $p);
                foreach ($subParts as $part) {
                    $cleaned = trim(strip_tags($part, '<strong><b><em><i><span><a>'));
                    $cleaned = preg_replace('/^(&nbsp;|\s|»|&raquo;|-|\*)+/u', '', $cleaned);
                    $cleaned = trim($cleaned);
                    if (!empty($cleaned) && $cleaned !== '&nbsp;' && !str_starts_with(strtolower($cleaned), 'below some of key details')) {
                        $items[] = $cleaned;
                    }
                }
            }
        } else {
            // 3. Fallback split by lines or br
            $lines = preg_split('/<br\s*\/?>|\r\n|\n|\r/i', $raw);
            foreach ($lines as $line) {
                $cleaned = trim(strip_tags($line, '<strong><b><em><i><span><a>'));
                $cleaned = preg_replace('/^(&nbsp;|\s|»|&raquo;|-|\*)+/u', '', $cleaned);
                $cleaned = trim($cleaned);
                if (!empty($cleaned) && $cleaned !== '&nbsp;' && !str_starts_with(strtolower($cleaned), 'below some of key details')) {
                    $items[] = $cleaned;
                }
            }
        }

        return array_values($items);
    }

    /**
     * Contextual icon matching for key product details.
     */
    public static function getIconForText(string $text, int $index = 0): string
    {
        $lower = strtolower($text);
        if (str_contains($lower, 'safe') || str_contains($lower, 'secure') || str_contains($lower, 'security') || str_contains($lower, 'protection')) {
            return 'fas fa-shield-alt';
        }
        if (str_contains($lower, 'ton') || str_contains($lower, 'kg') || str_contains($lower, 'weight') || str_contains($lower, 'travel height') || str_contains($lower, 'height') || str_contains($lower, 'capacity') || str_contains($lower, 'carry')) {
            return 'fas fa-weight-hanging';
        }
        if (str_contains($lower, 'breakdown') || str_contains($lower, 'maintenance') || str_contains($lower, 'hydraulic') || str_contains($lower, 'nonstop') || str_contains($lower, 'operation') || str_contains($lower, 'service')) {
            return 'fas fa-cogs';
        }
        if (str_contains($lower, 'shaft') || str_contains($lower, 'room') || str_contains($lower, 'rcc') || str_contains($lower, 'wall') || str_contains($lower, 'building') || str_contains($lower, 'civil') || str_contains($lower, 'overhead')) {
            return 'fas fa-building';
        }
        if (str_contains($lower, 'power') || str_contains($lower, 'consumption') || str_contains($lower, 'electric') || str_contains($lower, 'wire rope') || str_contains($lower, 'energy') || str_contains($lower, 'motor')) {
            return 'fas fa-bolt';
        }
        if (str_contains($lower, 'custom') || str_contains($lower, 'side') || str_contains($lower, 'entry') || str_contains($lower, 'exit') || str_contains($lower, 'layout') || str_contains($lower, 'door')) {
            return 'fas fa-cubes';
        }
        if (str_contains($lower, 'flame') || str_contains($lower, 'proof') || str_contains($lower, 'gas') || str_contains($lower, 'hazard') || str_contains($lower, 'explosion') || str_contains($lower, 'zone')) {
            return 'fas fa-fire-extinguisher';
        }

        $fallbackIcons = [
            'fas fa-shield-alt',
            'fas fa-weight-hanging',
            'fas fa-cogs',
            'fas fa-building',
            'fas fa-bolt',
            'fas fa-cubes',
            'fas fa-fire-extinguisher',
            'fas fa-check-circle',
            'fas fa-tools',
            'fas fa-layer-group'
        ];

        return $fallbackIcons[$index % count($fallbackIcons)];
    }
    
}
