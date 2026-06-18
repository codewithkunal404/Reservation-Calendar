<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Availability extends Model
{
  use HasUuids;

    protected $table="availability";
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'unit_id',
        'available_date',
        'status',
        'booking_id',
        'price'
    ];
    protected $casts = [
        'available_date' => 'date',
        'price' => 'decimal:2'
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
