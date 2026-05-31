<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $primaryKey = 'assignment_id';

    const UPDATED_AT = null;

    protected $fillable = [
        'course_id',
        'title',
        'description',
        'total_marks',
        'start_date',
        'due_date',
        'allow_late_submission',
        'created_by',
        'status'
    ];

    public function course()
    {
        return $this->belongsTo(
            Course::class,
            'course_id',
            'course_id'
        );
    }

    public function creator()
    {
        return $this->belongsTo(
            UserCustom::class,
            'created_by',
            'user_id'
        );
    }
}