<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Umkm extends Model
{
    use HasFactory;

    protected $table = 'umkms';

    protected $fillable = [
        'category_id',
        'business_name',
        'slug',
        'owner_name',
        'whatsapp_number',
        'address',
        'description',
        'banner_path',
        'is_verified',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
    ];

    /**
     * Get category of the UMKM.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
