<?php

namespace App\Domains\HomePage\Models;

use Illuminate\Database\Eloquent\Model;

class Phone extends Model
{
    protected $table = 'home_phones';

    public $timestamps = false;

    protected $fillable = ['number', 'label', 'position'];
}
