<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialMediaAgencyCrew extends Model
{
    protected $table = 'b0654_crew';

    protected $fillable = ['role_title', 'shift_name', 'hired_on', 'skill_name', 'crew_note', 'language_name'];

    protected $casts = ['hired_on' => 'date'];
}
