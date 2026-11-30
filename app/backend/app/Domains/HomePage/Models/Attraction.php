<?php

namespace App\Domains\HomePage\Models;

use Illuminate\Database\Eloquent\Model;

class Attraction extends Model
{
    protected $table = 'home_attractions';

    public $timestamps = false;

    protected $fillable = ['href', 'title', 'image'];
}
