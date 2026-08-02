<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Work_Order;

class Employee extends Model
{
    protected $table = 'employee';
    protected $primaryKey = 'employee_no';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    public $fillable = [
        'employee_no',
        'full_name'
    ];

    public function workOrders(): HasMany
    {
        return $this->hasMany(Work_Order::class, 'employee_no', 'employee_no');
    }
}
