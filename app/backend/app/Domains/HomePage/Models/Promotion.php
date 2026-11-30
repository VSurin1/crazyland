<?php

namespace App\Domains\HomePage\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $table = 'home_promotions';

    public $timestamps = false;

    protected $fillable = ['code', 'position', 'badge', 'title', 'condition', 'details'];
}
