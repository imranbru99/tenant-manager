<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantManagerDiary extends Model
{
    protected $table = 'b0402_diary';

    protected $fillable = ['location_name', 'entry_body', 'witness_name', 'cost_impact', 'public_flag', 'diary_note'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
