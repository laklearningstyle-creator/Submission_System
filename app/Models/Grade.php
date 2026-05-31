<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $primaryKey = 'grade_id';

    public $timestamps = false;

    protected $fillable = [
        'submission_id',
        'marks_obtained',
        'grade',
        'graded_by',
        'graded_at'
    ];

    public function submission()
    {
        return $this->belongsTo(
            Submission::class,
            'submission_id',
            'submission_id'
        );
    }

    public function grader()
    {
        return $this->belongsTo(
            UserCustom::class,
            'graded_by',
            'user_id'
        );
    }
}