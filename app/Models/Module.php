<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends Model
{
    // Les affectations de ce module
    public function groupModules(): HasMany
    {
        return $this->hasMany(GroupModule::class);
    }
}
