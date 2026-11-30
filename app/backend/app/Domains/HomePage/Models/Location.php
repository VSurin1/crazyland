<?php

namespace App\Domains\HomePage\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $table = 'home_locations';

    public $timestamps = false;

    protected $fillable = ['code', 'city', 'address', 'position'];

    public function pageSettings(): HasMany
    {
        return $this->hasMany(PageSetting::class, 'default_location_id');
    }
}
