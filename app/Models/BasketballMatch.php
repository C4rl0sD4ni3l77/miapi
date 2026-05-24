<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BasketballMatch extends Model
{
    protected $fillable = [

        'title',

        'description',

        'location_name',

        'latitude',

        'longitude',

        'image',

        'match_date',

        'match_time',

        'max_players',

        'current_players',

        'level',

        'status',

        'creator_id'

    ];
}
