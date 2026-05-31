<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $primaryKey = 'course_id';

    public $timestamps = false;

    protected $fillable = [
        'course_name',
        'course_code',
        'description',
        'created_by',
        'status'
    ];
}