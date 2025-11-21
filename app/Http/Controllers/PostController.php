<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Auth::user()->posts;
        return response()->json($posts, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $validateData = $request->validated();
        $validateData['user_id'] = Auth::user()->id;
        if ($request->hasFile('image')) {
            $path = "storage/" . $request->file('image')->store('images', 'public');
            $validateData['image'] = $path;

        }
        $post = Post::create($validateData);
        return response()->json($post, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $post = Post::findOrFail($id);
        return response()->json($post, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user_id = Auth::user()->id;
        $post = Post::findOrFail($id);
        if ($post->user_id != $user_id) {
            return response()->json(['message' => 'unauthuried'], 200);
        }
        $post->update($request->validated()); 
        return response()->json($post, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user_id = Auth::user()->id;
        $post = Post::findOrFail($id);
        if ($post->user_id != $user_id || Auth::user()->role=='admin') {
            return response()->json(['message' => 'unauthuried'], 200);
        }
        $post->delete(); 
        return response()->noContent(); 
    }

    public function getAllPosts()
    {
        // $tasks = Auth::user()->tasks;
        $tasks = Post::all();
        return response()->json($tasks, 200, );
    }
}
