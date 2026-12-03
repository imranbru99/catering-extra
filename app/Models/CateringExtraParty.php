<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringExtraParty extends Model
{
    protected $table = 'b0883_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'open_balance', 'quantity_count', 'money_amount'];

    protected $casts = ['open_balance' => 'decimal:2', 'money_amount' => 'decimal:2'];
}
