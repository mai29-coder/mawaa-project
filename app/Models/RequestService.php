<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestService extends Model
{
    use HasFactory;

    protected $fillable = ['request_id', 'service_id', 'price_at_request'];

    public function request()
    {
        return $this->belongsTo(Request::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
