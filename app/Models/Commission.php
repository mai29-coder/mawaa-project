<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_id', 'rate_at_creation', 'amount',
        'status', 'transfer_ref',
    ];

    public function request()
    {
        return $this->belongsTo(Request::class);
    }
}
