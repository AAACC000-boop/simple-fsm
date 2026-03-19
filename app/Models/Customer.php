<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'location',
        'contact_person',
        'contact_info',
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
