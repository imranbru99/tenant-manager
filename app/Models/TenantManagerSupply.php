<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantManagerSupply extends Model
{
    protected $table = 'b0402_supply';

    protected $fillable = ['warehouse_name', 'tax_number', 'last_cost', 'next_delivery', 'preferred', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
