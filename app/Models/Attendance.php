<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    // La présence appartient à une session
    public function session(): BelongsTo
    {
        return $this->belongsTo(Session::class);
    }

    // La présence appartient à un étudiant
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
