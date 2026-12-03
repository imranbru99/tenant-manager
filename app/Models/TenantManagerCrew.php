<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantManagerCrew extends Model
{
    protected $table = 'b0402_crew';

    protected $fillable = ['phone_no', 'hired_on', 'active_crew', 'review_on', 'badge_code', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean', 'review_on' => 'date'];
}
