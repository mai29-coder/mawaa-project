<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['name_ar', 'description'];

    public function shelters()
    {
        return $this->belongsToMany(Shelter::class, 'shelter_services')
            ->withPivot('additional_price')
            ->withTimestamps();
    }

    public function requests()
    {
        return $this->belongsToMany(Request::class, 'request_services')
            ->withPivot('price_at_request')
            ->withTimestamps();
    }
}
