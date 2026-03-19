<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'customer_id',
        'engineer_id',
        'title',
        'content',
        'required_level',
        'status',
        'start_time',
        'end_time',
        'solution',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function engineer()
    {
        return $this->belongsTo(Engineer::class);
    }
}
