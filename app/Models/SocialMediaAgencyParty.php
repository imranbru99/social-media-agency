<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialMediaAgencyParty extends Model
{
    protected $table = 'b0654_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'due_on', 'channel_name', 'balance_due'];

    protected $casts = ['due_on' => 'date', 'balance_due' => 'decimal:2'];
}
