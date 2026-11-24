<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductFeature extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'key_ar',
        'key_en',
        'value_ar',
        'value_en',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Localized Feature Key based on current locale
     */
    public function getKeyAttribute(): string
    {
        $locale = app()->getLocale();
        if ($locale === 'en') {
            return !empty($this->key_en) ? $this->key_en : ($this->key_ar ?? '');
        }
        return !empty($this->key_ar) ? $this->key_ar : ($this->key_en ?? '');
    }

    /**
     * Localized Feature Value based on current locale
     */
    public function getValueAttribute(): string
    {
        $locale = app()->getLocale();
        if ($locale === 'en') {
            return !empty($this->value_en) ? $this->value_en : ($this->value_ar ?? '');
        }
        return !empty($this->value_ar) ? $this->value_ar : ($this->value_en ?? '');
    }
}
