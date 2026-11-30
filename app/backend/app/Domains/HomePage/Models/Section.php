<?php

namespace App\Domains\HomePage\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $table = 'home_sections';

    public $timestamps = false;

    protected $fillable = ['code', 'title', 'title_suffix', 'description', 'image', 'image_alt'];
}
