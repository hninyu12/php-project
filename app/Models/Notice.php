<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Department;
use App\Models\AcademicYear;

class Notice extends Model
{
    use HasFactory;
    protected $appends = ['event_image'];
 
public function getEventImageAttribute()
{
    if (!$this->attributes['event_image']) {
        return null;
    }
 
    return asset('storage/' . $this->attributes['event_image']);
}
    protected $fillable = [
        'event_name',
        'description',
        'date',
        'location',
        'event_image',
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
