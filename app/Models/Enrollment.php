<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $primaryKey = 'enrollment_id';

    public $timestamps = false;

    protected $fillable = [
        'course_id',
        'student_id',
        'enrolled_at'
    ];

    public function course()
    {
        return $this->belongsTo(
            Course::class,
            'course_id',
            'course_id'
        );
    }

    public function student()
    {
        return $this->belongsTo(
            UserCustom::class,
            'student_id',
            'user_id'
        );
    }
}