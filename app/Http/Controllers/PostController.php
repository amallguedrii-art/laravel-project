<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of published posts.
     */
    public function index(): JsonResponse
    {
        $posts = Post::with('user:id,name,email')
            ->published()
            ->latest()
            ->paginate(15);

        return response()->json($posts);
    }

    /**
     * Store a newly created post.
     */
    public function store(StorePostRequest $request): JsonResponse
    {
        $post = Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'status' => $request->status ?? 'draft',
            'user_id' => auth()->id(),
        ]);

        $post->load('user:id,name,email');

        return response()->json([
            'message' => 'Post created successfully',
            'post' => $post,
        ], 201);
    }

    /**
     * Display the specified post.
     */
    public function show(string $id): JsonResponse
    {
        $post = Post::with('user:id,name,email')->findOrFail($id);

        // If post is draft, only author can view it
        if ($post->status === 'draft' && (!auth()->check() || auth()->id() !== $post->user_id)) {
            return response()->json([
                'message' => 'Unauthorized to view this post'
            ], 403);
        }

        return response()->json($post);
    }

    /**
     * Update the specified post.
     */
    public function update(UpdatePostRequest $request, string $id): JsonResponse
    {
        $post = Post::findOrFail($id);

        // Check if user is the author
        if (auth()->id() !== $post->user_id) {
            return response()->json([
                'message' => 'Unauthorized to update this post'
            ], 403);
        }

        $post->update($request->only(['title', 'content', 'status']));
        $post->load('user:id,name,email');

        return response()->json([
            'message' => 'Post updated successfully',
            'post' => $post,
        ]);
    }

    /**
     * Remove the specified post.
     */
    public function destroy(string $id): JsonResponse
    {
        $post = Post::findOrFail($id);

        // Check if user is the author
        if (auth()->id() !== $post->user_id) {
            return response()->json([
                'message' => 'Unauthorized to delete this post'
            ], 403);
        }

        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully'
        ]);
    }

    /**
     * Get all posts for the authenticated user.
     */
    public function myPosts(): JsonResponse
    {
        $posts = Post::where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return response()->json($posts);
    }
}
