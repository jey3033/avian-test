<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Employee;
use App\Models\Machine;
use App\Models\Product;

class Work_Order extends Model
{
    protected $table = 'work_order';
    protected $primaryKey = 'wo_number';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    public $fillable = [
        'wo_number',
        'employee_no',
        'machine_code',
        'product_code',
        'shift',
        'target_qty',
        'plan_start',
        'plan_finish',
        'status'
    ];
    
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_no', 'employee_no');
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class, 'machine_code', 'machine_code');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_code', 'product_code');
    }

    public function productionResult(): HasMany
    {
        return $this->hasMany(Production_Result::class, 'wo_number', 'wo_number');
    }

    public function downtime(): HasMany
    {
        return $this->hasMany(Downtime::class, 'wo_number', 'wo_number');
    }
}
