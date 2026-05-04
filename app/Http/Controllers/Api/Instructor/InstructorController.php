<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Lesson;

class InstructorController extends Controller
{
    // عرض الكورسات الخاصة بالمدرس
    public function myCourses(Request $request)
    {
        $courses = Course::where('user_id', $request->user()->id)->get();

        return response()->json($courses);
    }

    // إضافة كورس جديد
    public function addCourse(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|string',
            'price' => 'numeric|min:0'
        ]);

        $course = Course::create([
            'title' => $request->title,
            'description' => $request->description,
            'thumbnail' => $request->thumbnail,
            'price' => $request->price,
            'user_id' => $request->user()->id
        ]);

        return response()->json([
            'message' => 'Course created successfully',
            'course' => $course
        ]);
    }

    // تعديل كورس
    public function updateCourse(Request $request, $id)
    {
        $course = Course::where('user_id', $request->user()->id)->findOrFail($id);

        $course->update(
            $request->only('title', 'description', 'price')
        );

        return response()->json([
            'message' => 'Course updated successfully',
            'course' => $course
        ]);
    }

    // حذف كورس
    public function deleteCourse(Request $request, $id)
    {
        $course = Course::where('user_id', $request->user()->id)->findOrFail($id);

        $course->delete();

        return response()->json([
            'message' => 'Course deleted successfully'
        ]);
    }

    // إضافة درس داخل كورس
    public function addLesson(Request $request, $course_id)
    {
        $request->validate([
            'title' => 'required|string',
            'video_url' => 'nullable|string',
            'content' => 'nullable|string'
        ]);

        $lesson = Lesson::create([
            'course_id' => $course_id,
            'title' => $request->title,
            'video_url' => $request->video_url,
            'content' => $request->content
        ]);

        return response()->json([
            'message' => 'Lesson added successfully',
            'lesson' => $lesson
        ]);
    }

    public function createTask(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date'
        ]);

        $task = \App\Models\Task::create([
            'course_id' => $request->course_id,
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date
        ]);

        return response()->json(['message' => 'Task created successfully', 'task' => $task]);
    }
}