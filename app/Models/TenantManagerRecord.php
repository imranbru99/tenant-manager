<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantManagerRecord extends Model
{
    protected $table = 'b0402_record';

    protected $fillable = ['lease_code', 'tenant_name', 'due_day', 'lease_note', 'asking_price', 'agent_name'];

    protected $casts = ['asking_price' => 'decimal:2'];
}
