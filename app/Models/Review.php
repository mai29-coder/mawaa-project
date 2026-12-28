<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_id', 'seeker_id', 'rating_stars', 'comment',
    ];

    public function request()
    {
        return $this->belongsTo(Request::class);
    }

    public function seeker()
    {
        return $this->belongsTo(User::class, 'seeker_id');
    }
}
