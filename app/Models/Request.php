<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    use HasFactory;

    protected $fillable = [
        'shelter_id', 'seeker_id', 'created_by_admin_id',
        'total_amount', 'status', 'rejection_reason',
    ];

    public function shelter()
    {
        return $this->belongsTo(Shelter::class);
    }

    public function seeker()
    {
        return $this->belongsTo(User::class, 'seeker_id');
    }

    public function createdByAdmin()
    {
        return $this->belongsTo(User::class, 'created_by_admin_id');
    }

    public function rentDetails()
    {
        return $this->hasOne(RentRequest::class, 'request_id');
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'request_services')
            ->withPivot('price_at_request')
            ->withTimestamps();
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'request_id');
    }

    public function commission()
    {
        return $this->hasOne(Commission::class, 'request_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class, 'request_id');
    }
}
