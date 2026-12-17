<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ReviewReplyController;

Route::get('/', function () {
    return redirect()->route('properties.index');
});

Route::resource('properties', PropertyController::class);
Route::resource('rooms', RoomController::class);

Route::put('/reviews/{review}/reply', [ReviewReplyController::class, 'update'])->name('reviews.reply.update');
Route::delete('/reviews/{review}/reply', [ReviewReplyController::class, 'destroy'])->name('reviews.reply.destroy');