<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enrollment;

class EnrollmentController extends Controller
{
    public function enroll(Request $request)
    {
        $enrollment = Enrollment::create([
            'user_id' => $request->user()->id,
            'course_id' => $request->course_id
        ]);

        return response()->json(['message' => 'Enrolled successfully']);
    }

    public function myCourses(Request $request)
    {
        return response()->json(
            $request->user()->enrollments()->with('course')->get()
        );
    }
}
