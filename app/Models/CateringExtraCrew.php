<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringExtraCrew extends Model
{
    protected $table = 'b0883_crew';

    protected $fillable = ['phone_no', 'hours_week', 'station_name', 'overtime_ok', 'crew_note', 'language_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
