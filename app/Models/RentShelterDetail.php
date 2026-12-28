<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentShelterDetail extends Model
{
    use HasFactory;

    protected $primaryKey = 'shelter_id';

    public $incrementing = false;

    protected $fillable = [
        'shelter_id', 'min_duration_months', 'max_people',
        'allowed_tenant_type', 'terms_text',
    ];

    public function shelter()
    {
        return $this->belongsTo(Shelter::class, 'shelter_id');
    }
}
