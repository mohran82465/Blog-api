<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function addToFavorites($postid)
    {
        Post::findOrFail($postid);
        Auth::user()->favoritPost()->syncWithoutDetaching($postid);
        return response()->json(['message' => 'Task added to favorites'], 201);
    }

    public function removeFromFavorites($postid)
    {
        Post::findOrFail($postid);
        Auth::user()->favoritPost()->detach($postid);
        return response()->json(['message' => 'Task removed from favorites'], 204);
    }

    public function getTaskFavorites()
    {
        $favorites = Auth::user()->favoritPost()->get();
        return response()->json([
            'favorites' => $favorites
        ], 200);
    }



}
