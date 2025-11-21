<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{

    public function getPosts($id)
    {
        $posts = User::findOrFail($id)->posts;
        return response()->json($posts, 200);
    }

    public function getUser($userid)
    {
        $userdata = User::with('profile')->findOrFail($userid);
        return new UserResource($userdata);
    }

    public function getAllUsers()
    {
        $usersdata = User::with('profile')->get();
        return UserResource::collection($usersdata);
    }

    function getProfile($id)
    {
        $profile = User::find($id)->profile;
        return response()->json($profile, 200);
    }
}
