<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Group extends Model
{
    // Les étudiants appartenant à ce groupe
    public function students(): HasMany
    {
        return $this->hasMany(User::class, 'group_id')
                    ->where('role', 'student');
    }

    // Les affectations de ce groupe
    public function groupModules(): HasMany
    {
        return $this->hasMany(GroupModule::class);
    }
}
