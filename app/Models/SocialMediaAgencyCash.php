<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialMediaAgencyCash extends Model
{
    protected $table = 'b0654_cash';

    protected $fillable = ['payer_name', 'issued_on', 'net_amount', 'reference_code', 'chase_on', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
