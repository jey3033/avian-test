<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Work_Order;

class Machine extends Model
{
    protected $table = 'machine';
    protected $primaryKey = 'machine_code';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    public $fillable = [
        'machine_code',
        'machine_name',
        'production_line'
    ];

    public function workOrders(): HasMany
    {
        return $this->hasMany(Work_Order::class, 'machine_code', 'machine_code');
    }
}
