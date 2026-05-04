<?php

use App\Http\Controllers\Api\Admin\AdminController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\Instructor\InstructorController;
use App\Http\Controllers\Api\Student\StudentController;
use App\Http\Controllers\AssignmentSubmissionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
use App\Http\Controllers\Api\{
    AuthController,
    CourseController,
    LessonController,
    EnrollmentController,
    TaskController,
    NotificationController,
    CalendarController
};
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // 🎓 Student routes
    Route::middleware('role:student')->prefix('student')->group(function () {
        Route::get('/my-courses', [StudentController::class, 'myCourses']);
        Route::post('/enroll', [StudentController::class, 'enroll']);
        Route::get('/courses/{id}', [StudentController::class, 'showCourse']);
    });

    // 👨‍🏫 Instructor routes
    Route::middleware('role:instructor')->prefix('instructor')->group(function () {
        Route::get('/my-courses', [InstructorController::class, 'myCourses']);
        Route::post('/courses', [InstructorController::class, 'addCourse']);
        Route::put('/courses/{id}', [InstructorController::class, 'updateCourse']);
        Route::delete('/courses/{id}', [InstructorController::class, 'deleteCourse']);
        Route::post('/courses/{id}/lessons', [InstructorController::class, 'addLesson']);
    });
    Route::middleware(['auth:sanctum', 'role:instructor'])->post('/tasks/create', [TaskController::class, 'createTask']);

    // 🧑‍💼 Admin routes
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/users', [AdminController::class, 'users']);
        Route::delete('/users/{id}', [AdminController::class, 'deleteUser']);
        Route::get('/courses', [AdminController::class, 'courses']);
        Route::delete('/courses/{id}', [AdminController::class, 'deleteCourse']);
        Route::get('/dashboard', [AdminController::class, 'dashboard']); // اختياري
    });


    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{id}', [CourseController::class, 'show']);

    Route::get('/lessons/{id}', [LessonController::class, 'show']);

    Route::post('/enroll', [EnrollmentController::class, 'enroll']);
    Route::get('/my-courses', [EnrollmentController::class, 'myCourses']);

    // 📢 Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/create', [NotificationController::class, 'create']); // admin/instructor

    // 🗓️ Calendar
    Route::get('/calendar', [CalendarController::class, 'index']);
    Route::post('/calendar', [CalendarController::class, 'create']);

    // 📋 Tasks
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::post('/tasks/{id}/submit', [TaskController::class, 'submit']);
    Route::post('/tasks/create', [TaskController::class, 'create']); // instructor


    // 🤖 Chatbot
    Route::post('/chat', [ChatController::class, 'sendMessage']);
    Route::get('/chat/history', [ChatController::class, 'history']);

    Route::post('/assignments/submit', [AssignmentSubmissionController::class, 'submit']);
    Route::post('/assignments/grade/{id}', [AssignmentSubmissionController::class, 'grade']);
});