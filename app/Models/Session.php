<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Session extends Model
{

    protected $table = 'seances';
    // La session appartient à une affectation groupe-module-professeur
    public function groupModule(): BelongsTo
    {
        return $this->belongsTo(GroupModule::class);
    }

    // Une session possède plusieurs présences
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}
