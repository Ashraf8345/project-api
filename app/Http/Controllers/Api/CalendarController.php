<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CalendarEvent;

class CalendarController extends Controller
{
    // 🔹 عرض الأحداث القادمة للمستخدم
    public function index(Request $request)
    {
        $events = CalendarEvent::where('user_id', $request->user()->id)
            ->orderBy('event_date', 'asc')
            ->get();

        return response()->json($events);
    }

    // 🔹 إضافة حدث جديد (اختياري)
    public function create(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'event_date' => 'required|date',
            'type' => 'nullable|string'
        ]);

        $event = CalendarEvent::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'event_date' => $request->event_date,
            'type' => $request->type
        ]);

        return response()->json(['message' => 'Event added successfully', 'event' => $event]);
    }
}
