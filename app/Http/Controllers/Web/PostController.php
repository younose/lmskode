<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class PostController extends Controller
{

    public function index()
    {
        $posts = Post::with(['author', 'tags'])
            ->latest()
            ->paginate(8); // Optional: paginate

        return inertia('Web/Post/Index', [
            'posts' => $posts
        ]);
    }
    public function show($slug)
    {
        $post = Post::with('tags', 'author') // Tidak perlu relasi 'author'
            ->where('slug', $slug)
            ->firstOrFail();

        // Hitung waktu baca (estimasi 200 kata per menit)
        $wordCount = str_word_count(strip_tags($post->content));
        $readTime = ceil($wordCount / 200);

        return inertia('Web/Post/Show', [
            'post' => $post,
            'readTime' => $readTime,
        ]);
    }


    public function byTag($slug)
    {
        $tag = Tag::where('slug', $slug)->firstOrFail();

        $posts = $tag->posts()
            ->with(['author', 'tags'])
            ->latest()
            ->paginate(8);

        return inertia('Web/Post/TagPosts', [
            'tag' => $tag,
            'posts' => $posts,
        ]);
    }
}
