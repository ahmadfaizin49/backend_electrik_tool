<?php

use App\Http\Controllers\SopController;
use App\Http\Controllers\PuilController;
use App\Http\Controllers\ManagerController;
use Illuminate\Support\Facades\Route;

Route::get('/sop', [SopController::class, 'apiIndex']);
Route::get('/puil', [PuilController::class, 'apiIndex']);
Route::get('/manager', [ManagerController::class, 'apiIndex']);

Route::get('/pdf', function (\Illuminate\Http\Request $request) {
    $path = $request->query('path', '');
    $fullPath = storage_path('app/public/' . $path);

    if (empty($path) || !file_exists($fullPath)) {
        return response()->json(['error' => 'File not found'], 404);
    }

    $content = file_get_contents($fullPath);
    return response()->json(['data' => base64_encode($content)]);
});
