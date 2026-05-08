<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    //Crud Operation [Read,Write,Delete]
    public function index(Request $request)
    {
        $userId = $request->query('user_id');
        $query = Post::query();
        if ($userId) {
        $query->where('user_id', $userId);
    };
    $post = $query->with('user')->orderBy('created_at', 'desc')->get();
       return response()->json([
            'message' => 'success',
            'data' => $post
        ]);
    }
    public function store(Request $request)
    {
        //Created
        $request->validate([
            'title' => "required",
            'imageUrl' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'user_id' => "required|exists:users,id",
        ]);

        $data = $request->all();
        if ($request->hasFile('imageUrl')) {
            $path = $request->file('imageUrl')->store('images', 'public');
            $data['imageUrl'] = $path;
        }
        $posts = Post::create($data);
        $posts->load('user');

        return response()->json([
            'message' => 'success',
            'data' => $posts
        ]);
    }

    //update 
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $data = $request->all();
        if ($request->hasFile('imageUrl')) {
            if ($post->imageUrl) {
                Storage::disk('public')->delete($post->imageUrl);
            }
            $path = $request->file('imageUrl')->store('images', 'public');
            $post->imageUrl = $path;
        }
       $post->update($data);

        return response()->json(['message' => 'Updated successfully']);
    }
    //delete
    public function destroy($id)
    {
        $post = Post::find($id);
        if ($post->imageUrl) {
            if (Storage::disk('public')->exists($post->imageUrl)) {
                Storage::disk('public')->delete($post->imageUrl);
            }
        }
        $post->delete();
        return response()->json([
            'message' => 'Success!',
            'success' => "true"
        ], 200);
    }
}
