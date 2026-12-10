<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CompetencyAssessment extends Model
{
    protected $fillable = [
        'student_id',
        'class_id',
        'subject_id',
        'recorded_by',
        'school_year',
        'term',
        'assessment_date',
        'strand',
        'learning_outcome',
        'achievement_level',
        'evidence',
        'next_steps',
    ];

    protected $dates = [
        'assessment_date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function class()
    {
        return $this->belongsTo(Grade::class, 'class_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
