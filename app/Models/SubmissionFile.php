<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubmissionFile extends Model
{
    protected $table = 'submission_files';

    protected $primaryKey = 'submission_file_id';

    public $timestamps = false;

    protected $fillable = [
        'submission_id',
        'file_name',
        'file_path',
        'uploaded_at'
    ];

    public function submission()
    {
        return $this->belongsTo(
            Submission::class,
            'submission_id',
            'submission_id'
        );
    }
}