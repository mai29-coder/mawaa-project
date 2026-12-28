<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shelter extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id', 'area_id', 'shelter_type_id', 'title', 'description',
        'address_details', 'area_size', 'offer_type', 'price',
        'building_condition', 'status', 'ownership_doc_url',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function shelterType()
    {
        return $this->belongsTo(ShelterType::class);
    }

    public function rentDetails()
    {
        return $this->hasOne(RentShelterDetail::class, 'shelter_id');
    }

    public function images()
    {
        return $this->hasMany(ShelterImage::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'shelter_services')
            ->withPivot('additional_price')
            ->withTimestamps();
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function requests()
    {
        return $this->hasMany(Request::class);
    }
}
