<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'user_id',
        'cart_item_key',
        'item_type',
        'item_id',
        'sound_license_id',
        'title',
        'artist',
        'cover_url',
        'license_name',
        'price',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function license()
    {
        return $this->belongsTo(SoundLicense::class, 'sound_license_id');
    }
}
