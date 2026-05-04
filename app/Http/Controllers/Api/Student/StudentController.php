<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\Course;

class StudentController extends Controller
{
    // عرض الكورسات المسجل فيها الطالب
    public function myCourses(Request $request)
    {
        return response()->json(
            Enrollment::where('user_id', $request->user()->id)->with('course')->get()
        );
    }

    // الاشتراك في كورس
    public function enroll(Request $request)
    {
        $request->validate(['course_id' => 'required|exists:courses,id']);

        $exists = Enrollment::where([
            'user_id' => $request->user()->id,
            'course_id' => $request->course_id
        ])->exists();

        if ($exists) {
            return response()->json(['message' => 'Already enrolled']);
        }

        Enrollment::create([
            'user_id' => $request->user()->id,
            'course_id' => $request->course_id
        ]);

        return response()->json(['message' => 'Enrolled successfully']);
    }

    // مشاهدة تفاصيل كورس
    public function showCourse($id)
    {
        $course = Course::with('lessons')->find($id);
        return response()->json($course);
    }
}
