<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentRequest extends Model
{
    use HasFactory;

    protected $primaryKey = 'request_id';

    public $incrementing = false;

    protected $fillable = [
        'request_id', 'start_date', 'duration_months',
        'people_count', 'applicant_type',
    ];

    public function request()
    {
        return $this->belongsTo(Request::class, 'request_id');
    }
}
