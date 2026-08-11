<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TareaController;
Route::get('/tareas', [TareaController::class, 'index']);
Route::post('/tareas', [TareaController::class, 'store']);