<?php

namespace App\Domains\HomePage\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityCategory extends Model
{
    protected $table = 'home_activity_categories';

    public $timestamps = false;

    protected $fillable = ['code', 'position', 'title', 'description', 'image', 'href'];
}
