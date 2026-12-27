<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seance extends Model
{
    protected $table = 'seances';

    protected $fillable = [
        'group_module_id',
        'qr_token',
        'start_time',
        'end_time',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
        ];
    }

    // Une séance appartient à une affectation
    public function affectation(): BelongsTo
    {
        return $this->belongsTo(
            GroupModule::class,
            'group_module_id'
        );
    }

    // Une séance possède plusieurs présences
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'session_id');
    }
}
