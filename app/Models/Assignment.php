<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Department;

use App\Models\AcademicYear;

class Assignment extends Model
{
    use HasFactory;
    protected $appends = ['assignment_file'];
    public function getAssignmentFileAttribute()
{
    if (!$this->attributes['assignment_file']) {
        return null;
    }
 
    return asset('storage/' . $this->attributes['assignment_file']);
}
    protected $fillable = [
        'name',
        'deadline',
        'assignment_file',

        'department_id',
        'academic_year_id',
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
