<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (Session::has('user_id')) {
        $role = Session::get('role');
        if ($role === 'staff') {
            return redirect()->route('staff.checklists');
        } elseif ($role === 'supervisor' || $role === 'auditor') {
            return redirect()->route('reviews.index');
        } else {
            return redirect()->route('checklists.index');
        }
    }
    return redirect()->route('login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/quick-login/{role}', [AuthController::class, 'quickLogin'])->name('login.quick');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Protected application routes
Route::middleware(['checklist.auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin Panel - Checklist Management (Screen 1 & 4)
    Route::get('/checklists', [ChecklistController::class, 'index'])->name('checklists.index');
    Route::post('/checklists/points', [ChecklistController::class, 'storePoint'])->name('checklists.points.store');
    Route::post('/checklists/points/{id}/update', [ChecklistController::class, 'updatePoint'])->name('checklists.points.update');
    Route::post('/checklists/points/{id}/toggle-status', [ChecklistController::class, 'toggleStatus'])->name('checklists.points.toggle');
    Route::post('/checklists/points/{id}/duplicate', [ChecklistController::class, 'duplicatePoint'])->name('checklists.points.duplicate');
    Route::post('/checklists/points/{id}/delete', [ChecklistController::class, 'deletePoint'])->name('checklists.points.delete');

    // Schedules Management (Screen 5)
    Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
    Route::post('/schedules/{id}/delete', [ScheduleController::class, 'delete'])->name('schedules.delete');

    // Staff Mobile App & Responsive Checklist View (Screen 2)
    Route::get('/staff/checklists', [StaffController::class, 'index'])->name('staff.checklists');
    Route::get('/staff/checklists/{instanceId}', [StaffController::class, 'execute'])->name('staff.execute');
    Route::post('/staff/checklists/{instanceId}/save-draft', [StaffController::class, 'saveDraft'])->name('staff.saveDraft');
    Route::post('/staff/checklists/{instanceId}/submit', [StaffController::class, 'submit'])->name('staff.submit');

    // Supervisor & Auditor Review Queue & Action (Screen 3 & 7)
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/{instanceId}', [ReviewController::class, 'show'])->name('reviews.show');
    Route::post('/reviews/{instanceId}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');
    Route::post('/reviews/{instanceId}/rework', [ReviewController::class, 'releaseRework'])->name('reviews.rework');

    // Notifications (Screen 6)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::post('/notifications/settings', [NotificationController::class, 'updateSettings'])->name('notifications.settings.update');

    // Reports & Analytics
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // Outlets / Locations
    Route::get('/outlets', [OutletController::class, 'index'])->name('outlets.index');
    Route::post('/outlets', [OutletController::class, 'store'])->name('outlets.store');
    Route::post('/outlets/{id}/delete', [OutletController::class, 'delete'])->name('outlets.delete');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::post('/users/{id}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
});
