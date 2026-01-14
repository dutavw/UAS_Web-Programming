<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\Admin\MemberAdminController;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('home');
});

Route::get('/join-member', [MemberController::class, 'create'])->name('member.create');
Route::post('/join-member', [MemberController::class, 'store'])->name('member.store');

Route::prefix('admin')->group(function () {
    Route::get('/members', [MemberAdminController::class, 'index']);
    Route::get('/members/create', [MemberAdminController::class, 'create']);
    Route::post('/members', [MemberAdminController::class, 'store']);
    Route::get('/members/{id}/edit', [MemberAdminController::class, 'edit']);
    Route::put('/members/{id}', [MemberAdminController::class, 'update']);
    Route::delete('/members/{id}', [MemberAdminController::class, 'destroy']);
});

Route::post('/admin/members/update', [MemberAdminController::class, 'update'])->name('admin.members.update');

Route::get('/pesan', [OrderController::class, 'index'])->name('order.index');
Route::post('/pesan/proses', [OrderController::class, 'store'])->name('order.store');