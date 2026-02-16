<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'teacher',
        'description',
        'capacity',
        'status',
    ];

    public function students()
    {
        return $this->belongsToMany(
            Student::class,
            'class_student',     // ✅ نام جدول pivot
            'class_room_id',     // ✅ کلید این مدل در pivot
            'student_id'         // ✅ کلید مدل Student در pivot
        )->withPivot('enroll_date','status')
         ->withTimestamps();
    }
}
