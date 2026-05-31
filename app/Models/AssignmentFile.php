<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignmentFile extends Model
{
    protected $table = 'assignment_files';

    protected $primaryKey = 'file_id';

    public $timestamps = false;

    protected $fillable = [
        'assignment_id',
        'file_name',
        'file_path',
        'uploaded_at'
    ];

    public function assignment()
    {
        return $this->belongsTo(
            Assignment::class,
            'assignment_id',
            'assignment_id'
        );
    }
}