<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


use App\Models\Department;

use App\Models\AcademicYear;

class TimeTable extends Model

{

    use HasFactory;

    protected $fillable = [

        'department_id',

        'academic_year_id',

        'start_time',

        'end_time',

        'day',

        'teacher_name',

    ];

    public function department()

    {

        return $this->belongsTo(Department::class);
    }

    public function academicYear()

    {

        return $this->belongsTo(AcademicYear::class);
    }
}
