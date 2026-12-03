<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialMediaAgencySupply extends Model
{
    protected $table = 'b0654_supply';

    protected $fillable = ['item_name', 'sku_code', 'preferred', 'min_order', 'contract_until', 'currency_code'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
