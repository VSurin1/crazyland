<?php

namespace App\Domains\HomePage\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Slide extends Model
{
    protected $table = 'home_slides';

    public $timestamps = false;

    protected $fillable = ['code', 'position', 'title', 'description', 'background', 'image', 'image_alt', 'image_width', 'image_height', 'link_id'];

    protected function casts(): array
    {
        return [
            'image_width' => 'integer',
            'image_height' => 'integer',
        ];
    }

    public function link(): BelongsTo
    {
        return $this->belongsTo(Link::class);
    }
}
