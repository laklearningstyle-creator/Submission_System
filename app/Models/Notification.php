<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $primaryKey = 'notification_id';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'assignment_id',
        'title',
        'message',
        'type',
        'is_read',
        'created_at'
    ];

    public function user()
    {
        return $this->belongsTo(
            UserCustom::class,
            'user_id',
            'user_id'
        );
    }

    public function assignment()
    {
        return $this->belongsTo(
            Assignment::class,
            'assignment_id',
            'assignment_id'
        );
    }
}