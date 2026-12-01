<?php

namespace App\Models;

use App\Traits\HasAustralianTimezone;
use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    use HasAustralianTimezone;

    /**
     * Default Australian timezone (Melbourne / Victoria - AEST/AEDT).
     */
    public const DEFAULT_TIMEZONE = 'Australia/Melbourne';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'property_address',
        'service_type',
        'inspection_date',
        'message',
        'quote_amount',
        'quote_description',
        'status',
    ];
}