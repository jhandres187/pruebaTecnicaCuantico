<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'professional_id',
        'name',
        'price',
        'duration_minutes',
        'non_refundable',
    ];

    protected $casts = [
        'price' => 'integer',
        'non_refundable' => 'boolean',
    ];
    public function professional():BelongsTo
    {
        return $this->belongsTo(Professional::class);
    }
    public function reservations():HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
