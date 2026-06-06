<?php

namespace App\Models;
// use App\Models\Course::where();
use Illuminate\Database\Eloquent\Model;
/**
 * @property int $course_id
 * @property string $course_name
 * @property string $course_code
 * @property string|null $description
 * @property int $created_by
 * @property string $status
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereCourseCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereCourseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereCourseName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereStatus($value)
 * @mixin \Eloquent
 */
class Course extends Model
{
    protected $table='courses';

    protected $primaryKey='course_id';

    public $timestamps=false;

    protected $fillable=[

        'course_name',
        'course_code',
        'description',
        'created_by',
        'status'

    ];
}
