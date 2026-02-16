<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'gender',
        'status'
    ];

    // اگر می‌خواهی کلاس‌ها را نشان دهی
    public function classes()
    {
        return $this->hasMany(\App\Models\ClassRoom::class);
    }
}
