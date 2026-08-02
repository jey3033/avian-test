<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Work_Order;

class Product extends Model
{
    protected $table = 'product';
    protected $primaryKey = 'product_code';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    public $fillable = [
        'product_code',
        'product_name',
        'category',
        'target_min',
        'target_max'
    ];

    public function workOrders(): HasMany
    {
        return $this->hasMany(Work_Order::class, 'product_code', 'product_code');
    }
}
