<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringExtraRecord extends Model
{
    protected $table = 'b0883_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'reference_code', 'owner_name', 'channel_name'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2'];
}
