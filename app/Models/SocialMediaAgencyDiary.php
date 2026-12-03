<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialMediaAgencyDiary extends Model
{
    protected $table = 'b0654_diary';

    protected $fillable = ['owner_name', 'location_name', 'follow_up_on', 'attachment_ref', 'minutes_spent', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'happened_on' => 'date'];
}
