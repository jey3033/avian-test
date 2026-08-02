<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Work_Order;

class Production_Result extends Model
{
    protected $table = 'production_result';
    public $timestamps = false;

    public $fillable = [
        'wo_number',
        'actual_start',
        'actual_finish',
        'runtime_minutes',
        'good_qty',
        'reject_qty',
        'achievement'
    ];

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(Work_Order::class, 'wo_number', 'wo_number');
    }
}
