<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;

    protected $fillable = ['governorate_id', 'name_ar'];

    public function governorate()
    {
        return $this->belongsTo(Governorate::class);
    }

    public function shelters()
    {
        return $this->hasMany(Shelter::class);
    }
}
