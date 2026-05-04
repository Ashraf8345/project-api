<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;

class AdminController extends Controller
{
    // 📋 عرض جميع المستخدمين (منسقة بدون Password)
    public function users()
    {
        return response()->json(
            User::select('id', 'name', 'email', 'role', 'created_at')->get()
        );
    }

    // 🗑️ حذف مستخدم
    public function deleteUser($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();
            return response()->json(['message' => 'User deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete user', 'details' => $e->getMessage()], 500);
        }
    }

    // 📚 عرض جميع الكورسات (مع المدرس والدروس)
    public function courses()
    {
        return response()->json(\App\Models\Course::with('instructor')->get());
    }

    // 🗑️ حذف كورس
    public function deleteCourse($id)
    {
        $course = \App\Models\Course::findOrFail($id);
        $course->delete();
        return response()->json(['message' => 'Course deleted successfully']);
    }

    // 📊 لوحة الإحصائيات
    public function dashboard()
    {
        return response()->json([
            'total_users' => \App\Models\User::count(),
            'total_courses' => \App\Models\Course::count(),
            'total_enrollments' => \App\Models\Enrollment::count(),
        ]);
    }
}