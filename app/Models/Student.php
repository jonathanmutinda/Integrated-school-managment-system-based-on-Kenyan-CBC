<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    protected $fillable = [
        'school_id',
        'admission_number',
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'gender',
        'admission_date',
        'grade',
        'stream',
        'guardian_name',
        'guardian_phone',
        'guardian_email',
        'home_address',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'admission_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function admission(): HasOne
    {
        return $this->hasOne(Admission::class, 'student_id');
    }
   public function feeAssignments(): HasMany
{
    return $this->hasMany(StudentFeeAssignment::class);
}

public function getFullNameAttribute(): string
{
    return trim(
        $this->first_name . ' ' .
        ($this->middle_name ? $this->middle_name . ' ' : '') .
        $this->last_name
    );
}
=======

class Student extends Model
{
    //
>>>>>>> origin/main
}
