<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Mail\WelcomeMail;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required | string | max:100',
            'email' => 'required | string | email | max:255 | unique:users,email',
            'password' => 'required | string | min:8 | max:20 | confirmed'
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);
        //Mail::to($user->email)->send(new WelcomeMail);
        return response()->json([
            "message" => "User Rigestered Successfully",
            "user" => $user
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required | string | email',
            'password' => 'required | string'
        ]);
        if (!Auth::attempt($request->only('email', 'password'))) // check if the user exists
            return response()->json(["message" => "Invaild email or password"], 401);

        $user = User::where('email', $request->email)->firstOrFail(); // get the user
        $token = $user->createToken('auth_token')->plainTextToken; // generate token for the user
        return response()->json([
            "message" => "Login Successfully",
            "user" => $user,
            "token" => $token
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            "message" => "Logut Successfully"
        ], 200);
    }

    public function getProfile()
    {
        $userID = Auth::user()->id;
        $profile = User::find($userID)->profile;
        return response()->json($profile, 200);
    }

    public function getTasks() // // another function in Task Controller (index)
    {
        $userID = Auth::user()->id;
        $tasks = User::findOrFail($userID)->tasks;
        return response()->json($tasks, 200);
    }

    public function getAllTasks()
    {
        $allTasks = Task::all(); // all tasks in tasks table
        return response()->json($allTasks, 200);
    }

    public function getUser()
    {
        $userID = Auth::user()->id;
        $user = User::with('profile')->findOrFail($userID); // get the user with his profile
        // return response()->json(["The user : " => $user], 200);
        return new UserResource($user);
    }

    public function getAllUsersWithTheirProfiles()
    {
        $user = User::with('profile')->get();
        return UserResource::collection($user);
    }
}
