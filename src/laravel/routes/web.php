<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WorkerController;

// Аутентификация
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);

// Админские страницы (без middleware)
Route::get('/admin/equipment-types', [AdminController::class, 'equipmentTypes']);
Route::get('/admin/list-of-equipments', [AdminController::class, 'listOfEquipments']);
Route::post('/admin/equipment-types', [AdminController::class, 'storeEquipmentType']);
Route::delete('/admin/equipment-types/{id}', [AdminController::class, 'deleteEquipmentType']);
Route::post('/admin/list-of-equipments', [AdminController::class, 'storeEquipment']);
Route::delete('/admin/list-of-equipments/{id}', [AdminController::class, 'deleteEquipment']);

// Страницы работника
Route::get('/worker/inventory', [WorkerController::class, 'inventory']);

// Корень
Route::get('/', function () {
    return redirect('/login');
});

use App\Http\Controllers\OCRController;

// Маршруты для распознавания
Route::middleware('auth')->group(function () {
    Route::get('/ocr/upload', [OCRController::class, 'showForm'])->name('ocr.upload');
    Route::post('/ocr/recognize', [OCRController::class, 'recognize'])->name('ocr.recognize');
});