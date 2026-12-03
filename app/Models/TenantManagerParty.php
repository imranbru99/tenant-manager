<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantManagerParty extends Model
{
    protected $table = 'b0402_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'opened_on', 'external_ref', 'sequence_no'];

    protected $casts = ['since_on' => 'date', 'opened_on' => 'date'];
}
