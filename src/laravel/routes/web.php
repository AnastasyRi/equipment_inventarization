<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\OCRController;
use App\Http\Controllers\OcrTemplateController;

// Аутентификация
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);

// Корень
Route::get('/', function () {
    return redirect('/login');
});

// Админские страницы (без middleware для простоты)
Route::prefix('admin')->group(function () {
    // Управление типами оборудования
    Route::get('/equipment-types', [AdminController::class, 'equipmentTypes']);
    Route::post('/equipment-types', [AdminController::class, 'storeEquipmentType']);
    Route::delete('/equipment-types/{id}', [AdminController::class, 'deleteEquipmentType']);
    
    // Управление списком оборудования
    Route::get('/list-of-equipments', [AdminController::class, 'listOfEquipments']);
    Route::post('/list-of-equipments', [AdminController::class, 'storeEquipment']);
    Route::delete('/list-of-equipments/{id}', [AdminController::class, 'deleteEquipment']);
    
    // Управление шаблонами распознавания (OCR)
    Route::get('/ocr-templates', [OcrTemplateController::class, 'index'])->name('admin.ocr-templates');
    Route::post('/ocr-templates', [OcrTemplateController::class, 'store']);
    Route::delete('/ocr-templates/{id}', [OcrTemplateController::class, 'destroy']);
});

// Страницы работника
Route::get('/worker/inventory', [WorkerController::class, 'inventory']);

// Маршруты для распознавания (требуют авторизации)
Route::middleware('auth')->group(function () {
    Route::get('/ocr/upload', [OCRController::class, 'showForm'])->name('ocr.upload');
    Route::post('/ocr/recognize', [OCRController::class, 'recognize'])->name('ocr.recognize');
});

// Админ: управление заданиями
Route::prefix('admin')->group(function () {
    Route::get('/tasks', [App\Http\Controllers\Admin\TaskController::class, 'index'])->name('admin.tasks.index');
    Route::get('/tasks/create', [App\Http\Controllers\Admin\TaskController::class, 'create'])->name('admin.tasks.create');
    Route::post('/tasks', [App\Http\Controllers\Admin\TaskController::class, 'store'])->name('admin.tasks.store');
    Route::get('/tasks/{id}', [App\Http\Controllers\Admin\TaskController::class, 'show'])->name('admin.tasks.show');
    Route::delete('/tasks/{id}', [App\Http\Controllers\Admin\TaskController::class, 'destroy'])->name('admin.tasks.destroy');
});