<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'business_id',
        'plan',
        'price',
        'unique_nominal',
        'start_date',
        'end_date',
        'status',
        'payment_method',
        'payment_reference',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'price' => 'decimal:2',
        'unique_nominal' => 'decimal:2',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function isActive()
    {
        return $this->status === 'active' && $this->end_date >= now();
    }
}
