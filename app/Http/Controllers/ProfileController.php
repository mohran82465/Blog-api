<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfileRequest;
use App\Http\Resources\ProfileResource;
use App\Models\Profile;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\TryCatch;

class ProfileController extends Controller
{
    public function show()
    {
        try {
            $userId = Auth::user()->id;
            $profile = Profile::where('user_id', $userId)->firstOrFail();

            return response()->json([
                "data" => new ProfileResource($profile)
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'something went wrong try later'
            ], 500);
        }
    }

    public function store(StoreProfileRequest $request)
    {
        try {
            $userId = Auth::user()->id;
            $validateData = $request->validated();
            $validateData['user_id'] = $userId;
            if ($request->hasFile('image')) {
                $path = "storage/" . $request->file('image')->store('images', 'public');
                // dd($path);
                $validateData['image'] = $path;
            }
            $profile = Profile::create($validateData);
            return response()->json([
                "data" => new ProfileResource($profile)
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'something went wrong try later'
            ], 500);
        }

    }

    public function update(Request $request, $id)
    {
        try {

            $userId = Auth::user()->id;

            $validateData = $request->validate([
                "phone" => "string|nullable",
                "address" => "string|nullable",
                "image" => "image|mimes:png,jpg,jpeg,gif|max:2048",
                "date_of_birth" => "string|nullable",
                "bio" => "string|nullable"

            ]);

            $profile = Profile::findOrFail($id);
            // dd($request);

            // dd($profile, $validateData, $request);

            if ($profile->user_id != $userId) {
                return response()->json(['message' => 'unauthuried'], 200);
            }

            if ($request->hasFile('image')) {
                $path = "storage/" . $request->file('image')->store('images', 'public');
                // dd($path);
                $validateData['image'] = $path;
            }

            $profile->update($validateData);
            return response()->json([
                "data" => new ProfileResource($profile)
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'something went wrong try later'
            ], 500);
        }

    }
}
