<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShelterType extends Model
{
    use HasFactory;

    protected $fillable = ['name_ar'];

    public function shelters()
    {
        return $this->hasMany(Shelter::class);
    }
}
