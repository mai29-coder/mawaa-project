<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShelterService extends Model
{
    use HasFactory;

    protected $fillable = ['shelter_id', 'service_id', 'additional_price'];

    public function shelter()
    {
        return $this->belongsTo(Shelter::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
