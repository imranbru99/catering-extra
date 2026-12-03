<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringExtraDiary extends Model
{
    protected $table = 'b0883_diary';

    protected $fillable = ['witness_name', 'attachment_ref', 'cost_impact', 'public_flag', 'follow_up_on', 'closed_flag'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean', 'follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
