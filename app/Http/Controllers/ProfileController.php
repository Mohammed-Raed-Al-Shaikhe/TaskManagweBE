<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProfileRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function store(CreateProfileRequest $request)
    {
        $userID = Auth::user()->id;
        $validatedData = $request->validated();
        $validatedData['user_id'] = $userID;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public'); // store($folder,$disk)
            $validatedData['image'] = $path;
        }
        $profile = Profile::create($validatedData);
        return response()->json(["message" => "The profile created successfully", "profile" => $profile], 201);
    }

    public function update(UpdateProfileRequest $request, int $profile_id)
    {
        $userID = Auth::user()->id;
        $profile = Profile::findOrFail($profile_id); // get the desired profile
        if ($profile->user_id != $userID) {
            return response()->json(["message" => "unauthorized"], 403);
        }
        $profile->update($request->validated()); // update the profile
        return response()->json(["updated profile" => $profile], 200);
    }

    public function show() // another function in User Controller (get profile)
    {
        $userID = Auth::user()->id;
        $profile = Profile::where('user_id', $userID)->firstOrFail();
        return response()->json($profile, 200);
    }

    public function destroy(int $profile_id)
    {
        $userID = Auth::user()->id;
        $profile = Profile::findOrFail($profile_id); // get the desired profile
        if ($profile->user_id != $userID) {
            return response()->json(["message" => "unauthorized"], 403);
        }
        $profile->delete(); // delete the profile
        return response()->json(["message" => "Profile with id :  $profile_id has deleted successfully"], 200);
    }
}
