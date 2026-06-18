<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'host_id',
        'title',
        'slug',
        'description',
        'property_type',
        'country',
        'state',
        'city',
        'postal_code',
        'latitude',
        'longitude',
        'status',
    ];

    public function host()
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    public function units()
    {
        return $this->hasMany(Unit::class);
    }
}
