<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Engineer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'level',
        'phone',
        'username',
        'password',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'level' => 'integer',
    ];

    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function isIdle(): bool
    {
        return $this->status === 'idle';
    }

    public function isBusy(): bool
    {
        return $this->status === 'busy';
    }
}
