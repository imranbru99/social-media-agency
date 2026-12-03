<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialMediaAgencyRecord extends Model
{
    protected $table = 'b0654_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'billable', 'channel_name', 'external_ref'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'billable' => 'boolean'];
}
