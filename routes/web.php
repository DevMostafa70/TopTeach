<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceRequestController;
use App\Models\Service;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    return view('frontend.index');
});

Route::get('/admin/dashboard', [DashboardController::class, "index"])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/services', [ServiceRequestController::class, 'store'])->name('services.store');

// Get all services for the table
Route::get('/services-list', function () {
    $services = Service::orderBy('created_at', 'desc')->get();
    return response()->json([
        'success' => true,
        'data' => $services
    ]);
});

// Get single service
Route::get('/services/{id}', function ($id) {
    $service = Service::find($id);
    if ($service) {
        return response()->json([
            'success' => true,
            'data' => $service
        ]);
    }
    return response()->json([
        'success' => false,
        'message' => 'Service not found'
    ], 404);
});

// Delete service
Route::delete('/services/{id}', function ($id) {
    $service = Service::find($id);
    if ($service) {
        $service->delete();
        return response()->json([
            'success' => true,
            'message' => 'Service deleted successfully'
        ]);
    }
    return response()->json([
        'success' => false,
        'message' => 'Service not found'
    ], 404);
});

// Get statistics for dashboard
Route::get('/services-stats', function () {
    $total = Service::count();
    $pending = Service::where('status', 'pending')->count();
    $completed = Service::where('status', 'completed')->count();
    $thisMonth = Service::whereMonth('created_at', now()->month)->count();

    // Get weekly data for chart
    $weeklyData = [];
    $weeklyLabels = [];
    for ($i = 3; $i >= 0; $i--) {
        $weekStart = now()->subWeeks($i)->startOfWeek();
        $weekEnd = now()->subWeeks($i)->endOfWeek();
        $weeklyLabels[] = 'Week ' . (4 - $i);
        $weeklyData[] = Service::whereBetween('created_at', [$weekStart, $weekEnd])->count();
    }

    return response()->json([
        'success' => true,
        'data' => [
            'total' => $total,
            'pending' => $pending,
            'completed' => $completed,
            'this_month' => $thisMonth,
            'chart_labels' => $weeklyLabels,
            'chart_data' => $weeklyData
        ]
    ]);
});

// Get pending count for notifications
Route::get('/services-pending-count', function () {
    $count = Service::where('status', 'pending')->count();
    return response()->json([
        'success' => true,
        'count' => $count
    ]);
});

require __DIR__ . '/auth.php';
