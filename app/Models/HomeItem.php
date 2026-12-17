<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeItem extends Model
{
    protected $fillable = [
        'section', 'label', 'title', 'text', 'icon', 'image', 'button_text', 'url',
        'value', 'coupon_id', 'brand_id', 'sort_order', 'status',
    ];

    protected $casts = ['status' => 'boolean'];

    public function scopeActive($q)
    {
        return $q->where('status', true);
    }

    public function scopeOrdered($q)
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return HomeSection::mediaUrl($this->image);
    }
}