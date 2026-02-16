<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_code',
        'name',
        'father_name',
        'phone',
        'email',
        'address',
        'gender',
        'dob',
        'tazkira',
        'photo',
        'join_date',
        'status'
    ];

    public function classes()
    {
        return $this->belongsToMany(
            ClassRoom::class,
            'class_student',      // ✅ نام دقیق جدول pivot
            'student_id',         // ✅ کلید خارجی این مدل
            'class_room_id'       // ✅ کلید خارجی مدل مقابل
        )->withPivot('enroll_date','status')
         ->withTimestamps();
    }
}
