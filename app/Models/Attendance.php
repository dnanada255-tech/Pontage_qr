<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'session_id',
        'student_id',
        'status',
        'marked_at',
    ];

    protected function casts(): array
    {
        return [
            'marked_at' => 'datetime',
        ];
    }

    // La présence appartient à une séance
    public function session(): BelongsTo
    {
        return $this->belongsTo(Seance::class, 'session_id');
    }

    // La présence appartient à un étudiant
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
