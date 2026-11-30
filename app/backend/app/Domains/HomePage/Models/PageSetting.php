<?php

namespace App\Domains\HomePage\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageSetting extends Model
{
    protected $table = 'home_page_settings';

    public $timestamps = false;

    protected $fillable = ['page', 'default_location_id'];

    protected $primaryKey = 'page';

    public $incrementing = false;

    protected $keyType = 'string';

    public function defaultLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }
}
