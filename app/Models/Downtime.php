<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Downtime extends Model
{
    protected $table = 'work_order';
    protected $primaryKey = 'wo_number';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    public $fillable = [
        'wo_number',
        'downtime_reason',
        'start_time',
        'end_time',
        'duration_minutes'
    ];

    public function workOrder(): HasOne
    {
        return $this->hasOne(Work_Order::class, 'wo_number', 'wo_number');
    }
}
