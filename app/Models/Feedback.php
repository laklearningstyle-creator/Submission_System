<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedbacks';

    protected $primaryKey = 'feedback_id';

    const UPDATED_AT = null;

    protected $fillable = [
        'submission_id',
        'teacher_id',
        'comment',
        'created_at'
    ];

    public function submission()
    {
        return $this->belongsTo(
            Submission::class,
            'submission_id',
            'submission_id'
        );
    }

    public function teacher()
    {
        return $this->belongsTo(
            UserCustom::class,
            'teacher_id',
            'user_id'
        );
    }
}