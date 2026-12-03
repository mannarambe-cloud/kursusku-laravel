<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    protected $fillable = [
        'participant_id',
        'course_id',
        'status',
    ];

    // Relasi Enrollment ke Participant
    public function participant(): BelongsTo
    {
        return $this->belongsTo(
            Participant::class,
            'participant_id'
        );
    }

    // Relasi Enrollment ke Course
    public function course(): BelongsTo
    {
        return $this->belongsTo(
            Course::class,
            'course_id'
        );
    }
}