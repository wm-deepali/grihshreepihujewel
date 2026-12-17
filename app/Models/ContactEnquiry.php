<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactEnquiry extends Model
{
    use HasFactory;

    protected $table = 'contact_enquiries';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'brand',
        'topic',
        'category_id',
        'message',
        'ip_address',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}