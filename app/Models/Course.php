<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'price',
        'user_id'
    ];

    // ✅ علاقة الكورس مع الدروس
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    // ✅ علاقة الكورس مع المشتركين (enrollments)
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // ✅ علاقة الكورس مع المدرس (صاحب الكورس)
    public function instructor()
    {
        return $this->belongsTo(User::class, 'user_id');
        
    }
}