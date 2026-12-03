<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantManagerCash extends Model
{
    protected $table = 'b0402_cash';

    protected $fillable = ['currency_code', 'late_fee', 'money_note', 'due_on', 'chase_on', 'receipt_sent'];

    protected $casts = ['late_fee' => 'decimal:2', 'due_on' => 'date', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
