<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('user',[UserController::class, 'index'])->name('user.index');
Route::post('create', [UserController::class, 'post'])->name('create.post');
Route::get('edit-user', [UserController::class, 'edit'])->name('edit-user');
Route::post('update-user', [UserController::class, 'update'])->name('update-user');
Route::get('delete/{id}', [UserController::class, 'delete'])->name('user.delete');
