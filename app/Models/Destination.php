<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'category_id',
    'name',
    'slug',
    'summary',
    'location',
    'map_url',
    'image_url',
    'image_alt',
    'image_credit',
    'image_credit_url',
    'image_license',
    'image_status',
    'display_order',
    'is_published',
])]
class Destination extends Model
{
    protected function casts(): array
    {
        return [
            'display_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
