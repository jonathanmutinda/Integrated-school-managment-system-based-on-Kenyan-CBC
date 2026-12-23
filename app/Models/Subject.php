<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Subject extends Model
{
    protected $fillable = [
        'school_id',
        'code',
        'name',
        'category',
        'grades',
         'description',
    'lead_teacher_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'grades' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Retained for compatibility with existing records and pages.
     */
    public function leadTeacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'lead_teacher_id');
    }

    /**
     * Teachers assigned to this subject through the pivot table.
     */
    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(
            Teacher::class,
            'teacher_subject',
            'subject_id',
            'teacher_id'
        )->withTimestamps();
    }
=======

class Subject extends Model
{
    //
>>>>>>> origin/main
}
