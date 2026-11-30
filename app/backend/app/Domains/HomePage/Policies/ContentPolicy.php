<?php

namespace App\Domains\HomePage\Policies;

use App\Domains\HomePage\Models\Link;
use App\Domains\HomePage\Models\Location;
use App\Domains\HomePage\Models\Section;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ContentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_admin;
    }

    public function create(User $user): bool
    {
        return $user->is_admin;
    }

    public function update(User $user, Model $record): bool
    {
        return $user->is_admin;
    }

    public function delete(User $user, Model $record): bool
    {
        return $user->is_admin && match (true) {
            $record instanceof Section => false,
            $record instanceof Link => ! $record->isFixed(),
            $record instanceof Location => ! $record->pageSettings()->exists(),
            default => true,
        };
    }
}
