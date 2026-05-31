<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $primaryKey = 'report_id';

    public $timestamps = false;

    protected $fillable = [
        'report_type',
        'report_date',
        'generated_by',
        'file_path',
        'created_at'
    ];

    public function generator()
    {
        return $this->belongsTo(
            UserCustom::class,
            'generated_by',
            'user_id'
        );
    }
}