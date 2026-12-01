<?php

namespace App\Models;

use App\Traits\HasAustralianTimezone;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasAustralianTimezone;
    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];
}