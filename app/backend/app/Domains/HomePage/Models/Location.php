<?php

namespace App\Domains\HomePage\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $table = 'home_locations';

    public $timestamps = false;

    protected $fillable = ['code', 'city', 'address', 'position'];
}
