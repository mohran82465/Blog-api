<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return response()->json($categories, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string'
        ]);
        $category = Category::create($request->only('name'));



        return response()->json($category, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $category = Category::findOrFail($id);
        return response()->json($category, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string'
        ]);
        $category = Category::findOrFail($id);
        // dd($request);
        $category->update($request->except('id'));

        return response()->json($category, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $post = Category::findOrFail($id);
        $post->delete();
        return response()->noContent();
    }


    
    public function addCategoriesToPost(Request $request, $postId)
    {
        $post = Post::findOrFail($postId);
        $post->categories()->attach($request->category_id);
        return response()->json(['message' => "category attached successfully"], 200);
    }
    public function getPostCategories($postId)
    {
        $categories = Post::findOrFail($postId)->categories;
        return response()->json($categories, 200);
    }
    
    public function getCategoriesPosts($categoryId)
    {
        $posts = Category::findOrFail($categoryId)->posts;
        return response()->json($posts, 200);
    }

}
