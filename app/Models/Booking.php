<?php

namespace App\Models;

use App\Traits\HasAustralianTimezone;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasAustralianTimezone;
    protected $fillable = [
        'name',
        'email',
        'phone',
        'property_address',
        'service_type',
        'inspection_date',
        'inspection_time',
        'message',
        'status',
    ];

    protected $casts = [
        'inspection_date' => 'date',
    ];

    /**
     * Relationship with InspectionAgreement model.
     */
    public function agreement()
    {
        return $this->hasOne(InspectionAgreement::class, 'booking_id');
    }
}