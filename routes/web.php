<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\AdminController;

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
Route::get('/home', function () {
    return redirect('/todos');
});
    

Route::get('/', function () {
    return redirect('/login');
});


Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/todos', [TodoController::class, 'index'])->name('todos');
    Route::post('/todos', [TodoController::class, 'store']);
    Route::post('/todos/{id}/toggle', [TodoController::class, 'toggle']);
    Route::post('/todos/{id}/delete', [TodoController::class, 'delete']);
    Route::get('/todos/{id}/edit', [TodoController::class, 'edit']);
    Route::post('/todos/{id}/update', [TodoController::class, 'update']);

});


Route::middleware(['auth', 'admin'])->group(function () {

    // Route::get('/todos', [TodoController::class, 'index']);
    // users
    Route::get('/admin/users', [AdminController::class, 'users']);
    Route::get('/admin/users/{id}/todos', [AdminController::class, 'userTodos']);
    // Route::post('/admin/users/{id}/toggle', [AdminController::class, 'toggleUser']);
    Route::post('/admin/users/{id}/toggle', [AdminController::class, 'toggleUser'])->name('admin.users.toggle');

    // admin todo actions
    Route::post('/admin/users/{id}/todos/add', [AdminController::class, 'addTodo']);
    Route::get('/admin/todos/{id}/edit', [AdminController::class, 'editTodo']);
    Route::post('/admin/todos/{id}/update', [AdminController::class, 'updateTodo']);
    Route::post('/admin/todos/{id}/toggle', [AdminController::class, 'toggleTodo']);
    Route::post('/admin/todos/{id}/delete', [AdminController::class, 'deleteTodo']);

});

