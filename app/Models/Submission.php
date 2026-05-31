<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $primaryKey = 'submission_id';

    public $timestamps = false;

    protected $fillable = [
        'assignment_id',
        'student_id',
        'submission_text',
        'file_path',
        'submitted_at',
        'is_late',
        'status'
    ];

    public function assignment()
    {
        return $this->belongsTo(
            Assignment::class,
            'assignment_id',
            'assignment_id'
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