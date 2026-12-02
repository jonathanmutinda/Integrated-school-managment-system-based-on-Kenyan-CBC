<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Admission extends Model
{
    protected $fillable = [
        'school_id',
        'student_id',
        'application_number',
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'gender',
        'grade',
        'stream',
        'guardian_name',
        'guardian_phone',
        'guardian_email',
        'guardian_address',
        'previous_school',
        'application_date',
        'status',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'application_date' => 'date',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function getApplicantNameAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->first_name,
            $this->middle_name,
            $this->last_name,
        ])));
    }
}
