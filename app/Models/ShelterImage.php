<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShelterImage extends Model
{
    use HasFactory;

    protected $fillable = ['shelter_id', 'image_url', 'is_primary'];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function shelter()
    {
        return $this->belongsTo(Shelter::class);
    }
}
