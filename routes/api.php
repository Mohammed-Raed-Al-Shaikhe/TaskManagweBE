<?php

use App\Http\Controllers\GreetingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::post('/addTask', [TaskController::class, 'addTask']);
// Route::get('/getAll', [TaskController::class, 'getAllTasks']);
// Route::get('/getByID/{id}', [TaskController::class, 'getTaskByID']);
// Route::put('/updateTask/{id}', [TaskController::class, 'updateTask']);
// Route::delete('/deleteTask/{id}', [TaskController::class, 'deleteTask']);


Route::post('register', [UserController::class, 'register']);
Route::post('login', [UserController::class, 'login']);
Route::post('logout', [UserController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('profiles', ProfileController::class);

    Route::get('getAllTasks', [UserController::class, 'getAllTasks'])->middleware('CheckUserRole'); // all tasks in db
    Route::get('users/{id}', [UserController::class, 'getProfile']);
    Route::get('userTasks/{id}', [UserController::class, 'getTasks']); // all tasks of specific user
    Route::get('getUser', [UserController::class, 'getUser']);
    Route::get('getAllUsersWithTheirProfiles', [UserController::class, 'getAllUsersWithTheirProfiles']);

    Route::apiResource('tasks', TaskController::class);
    Route::get('getTheTaskOwner/{id}', [TaskController::class, 'getTheTaskOwner']);
    Route::post('tasks/{taskID}/categoeies', [TaskController::class, 'addCategoriesToTask']);
    Route::get('getOrderedTasks', [TaskController::class, 'getTasksByPriority']);
    Route::post('addToFav/{id}', [TaskController::class, 'addToFavorites']);
    Route::delete('deleteFromFav/{id}', [TaskController::class, 'deleteFromFavorites']);
    Route::get('getAllFav', [TaskController::class, 'getAllFavorites']);
});
