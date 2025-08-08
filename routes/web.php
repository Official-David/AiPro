<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;

Route::get('/', [ChatController::class, 'index'])->name('chat.index');
Route::post('/chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');
Route::get('/chat/download', [ChatController::class, 'downloadFile'])->name('chat.download');

// Test route for debugging file uploads
Route::post('/test-upload', function(\Illuminate\Http\Request $request) {
    return response()->json([
        'message' => $request->input('message'),
        'files' => $request->hasFile('files') ? count($request->file('files')) : 0,
        'file_names' => $request->hasFile('files') ? array_map(fn($file) => $file->getClientOriginalName(), $request->file('files')) : []
    ]);
})->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
