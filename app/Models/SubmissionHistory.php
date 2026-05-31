<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubmissionHistory extends Model
{
    protected $table = 'submission_history';

    protected $primaryKey = 'history_id';

    public $timestamps = false;

    protected $fillable = [
        'submission_id',
        'action',
        'performed_by',
        'performed_at'
    ];

    public function submission()
    {
        return $this->belongsTo(
            Submission::class,
            'submission_id',
            'submission_id'
        );
    }

    public function performer()
    {
        return $this->belongsTo(
            UserCustom::class,
            'performed_by',
            'user_id'
        );
    }
}