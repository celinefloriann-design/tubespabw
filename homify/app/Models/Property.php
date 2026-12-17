<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'price_per_month',
        'available_rooms',
        'available_from',
        'address',
        'facilities',
        'description',
        'image',
    ];
    public function rooms(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function reviews(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
            return $this->hasMany(Review::class);
    }
}