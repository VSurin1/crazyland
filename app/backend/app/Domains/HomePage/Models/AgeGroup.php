<?php

namespace App\Domains\HomePage\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AgeGroup extends Model
{
    protected $table = 'home_age_groups';

    public $timestamps = false;

    protected $fillable = ['code', 'position', 'minimum_age', 'maximum_age', 'name', 'theme', 'autoplay_delay', 'note'];

    protected function casts(): array
    {
        return [
            'minimum_age' => 'integer',
            'maximum_age' => 'integer',
            'autoplay_delay' => 'integer',
        ];
    }

    public function attractions(): BelongsToMany
    {
        return $this->belongsToMany(Attraction::class, 'home_age_group_attraction')
            ->orderByPivot('position');
    }
}
