<?php

namespace App\Domains\HomePage\Models;

use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    protected $table = 'home_links';

    public $timestamps = false;

    protected $fillable = ['code', 'placement', 'position', 'title', 'href'];

    public function isFixed(): bool
    {
        return $this->placement === 'standalone' || $this->code === 'tickets';
    }
}
