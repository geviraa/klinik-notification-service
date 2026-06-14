<?php
use Illuminate\Support\Facades\Route;

Route::get('/notifications', function () {
    return response()->json(['message' => 'Notification service running']);
});
