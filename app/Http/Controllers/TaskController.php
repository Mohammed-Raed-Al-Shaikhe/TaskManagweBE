<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Auth::user()->tasks; // get all tasks of specific user
        return response()->json($tasks, 200);
    }

    public function store(AddTaskRequest $request)
    {
        $userID = Auth::user()->id; // get the user id
        $validatedData = $request->validated(); // title, description, priority
        $validatedData['user_id'] = $userID; // add user id
        $task = Task::create($validatedData); // Task is the model
        return response()->json($task, 201);
    }

    public function show(int $task_id)
    {
        $task = Task::findOrFail($task_id); // get the desired task
        return response()->json($task, 200);
    }

    public function update(UpdateTaskRequest $request, int $task_id)
    {
        $userID = Auth::user()->id; // the user that logged in
        $task = Task::findOrFail($task_id); // get the desired task to update
        if ($task->user_id != $userID) {
            return response()->json(["message" => "unauthorized"], 403);
        }
        $task->update($request->validated()); // update the task
        return response()->json($task, 200);
    }

    public function destroy(int $task_id)
    {
        try {
            $userID = Auth::user()->id;
            $task = Task::findOrFail($task_id); // get the desired task
            if ($task->user_id != $userID) {
                return response()->json(["message" => "unauthorized"], 403);
            }
            $task->delete(); // delete the task
            return response()->json(["message" => "Task with id :  $task_id has deleted successfully"], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(
                [
                    "error" => "There is no task with id $task_id to delete",
                    "details" => $e->getMessage()
                ],
                404
            );
        } catch (Exception $e) {
            return response()->json(
                [
                    "error" => "Something went wrong",
                    "details" => $e->getMessage()
                ],
                404
            );
        }
    }

    public function getTheTaskOwner($task_id)
    {
        $user = Task::findOrFail($task_id)->user;
        return response()->json($user, 200);
    }

    public function addCategoriesToTask(Request $request, $task_id)
    {
        $task = Task::findOrFail($task_id);
        $task->categories()->attach($request->category_id);
        return response()->json(["message" => "Category Attached Successfully"], 200);
    }

    public function addToFavorites($task_id)
    {
        Task::findOrFail($task_id); // If the task does not exist, Laravel automatically throws a 404 Not Found
        Auth::user()->favoriteTasks()->syncWithoutDetaching($task_id); // Attach the task to the user’s favorites:
        // 1) Adds the task to the pivot table
        // 2) Does NOT remove existing favorites
        // 3) If the task is already favorited, it won’t be duplicated
        return response()->json(["message" => "The Task has added to favorites"], 200);
    }

    public function deleteFromFavorites($task_id)
    {
        Task::findOrFail($task_id);
        Auth::user()->favoriteTasks()->detach($task_id); // detach the task to the user’s favorites:
        return response()->json(["message" => "The Task has removed from favorites"], 200);
    }

    public function getAllFavorites()
    {
        $favoriteTasks = Auth::user()->favoriteTasks;
        return response()->json(["Favorite Tasks" => $favoriteTasks], 200);
    }

    // public function getTasksByPriority()
    // {
    //     $tasks = Auth::user()->tasks()->orderByRaw("FIELD(priority,'High','Medium','Low')")->get();
    //     return response()->json($tasks, 200);
    // }


}
