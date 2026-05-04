<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    // 🔹 عرض المهام الخاصة بالمستخدم
    public function index(Request $request)
    {
        $tasks = Task::where('user_id', $request->user()->id)
            ->orderBy('due_date', 'asc')
            ->get();

        return response()->json($tasks);
    }

    // 🔹 إرسال المهمة كمنجزة
    public function submit(Request $request, $id)
    {
        $task = Task::where('user_id', $request->user()->id)->findOrFail($id);
        $task->completed = true;
        $task->save();

        return response()->json(['message' => 'Task marked as completed']);
    }

    // 🔹 إنشاء مهمة (للمدرّس)
    public function create(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date'
        ]);

        $task = Task::create([
            'course_id' => $request->course_id,
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'user_id' => null // مهمة عامة للطلاب في الكورس
        ]);

        return response()->json(['message' => 'Task created successfully', 'task' => $task]);
    }
}
