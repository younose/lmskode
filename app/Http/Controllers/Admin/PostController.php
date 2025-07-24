<?php

namespace App\Http\Controllers\Admin;

use App\Models\Tag;
use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class PostController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $posts = Post::latest()->when(request()->q, function ($posts) {
            $posts = $posts->where('title', 'like', '%' . request()->q . '%');
        })->paginate(10);

        return Inertia::render('Admin/Posts/Index', [
            'posts' => $posts,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $tags = Tag::latest()->get();

        return Inertia::render('Admin/Posts/Create', [
            'tags' => $tags,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'image'   => 'required|image|mimes:jpeg,jpg,png|max:2000',
            'title'   => 'required|unique:posts',
            'content' => 'required',
        ]);

        // Upload image
        $image = $request->file('image');
        $image->storeAs('posts', $image->hashName(), 'public');

        // Buat post dengan user_id dari user yang sedang login
        $post = Post::create([
            'user_id'     => auth()->id(), // ← Tambahkan ini
            'image'       => $image->hashName(),
            'title'       => $request->input('title'),
            'slug'        => Str::slug($request->input('title'), '-'),
            'content'     => $request->input('content'),
        ]);

        // Assign tags
        $post->tags()->attach($request->input('tags'));

        return redirect()->route('admin.posts.index');
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Post $post)
    {
        $tags = Tag::latest()->get();

        // Load tags relationship untuk post
        $post->load('tags');

        return Inertia::render('Admin/Posts/Edit', [
            'post' => $post,
            'tags' => $tags,
        ]);
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title'         => 'required|unique:posts,title,' . $post->id,
            'content'       => 'required',
        ]);

        if ($request->file('image') == "") {

            $post = Post::findOrFail($post->id);
            $post->update([
                'title'       => $request->input('title'),
                'slug'        => Str::slug($request->input('title'), '-'),
                'content'     => $request->input('content')
            ]);
        } else {

            //remove old image
            Storage::disk('public')->delete('posts/' . basename($post->image));

            //upload new image
            $image = $request->file('image');
            $image->storeAs('posts', $image->hashName(), 'public');

            $post = Post::findOrFail($post->id);
            $post->update([
                'image'       => $image->hashName(),
                'title'       => $request->input('title'),
                'slug'        => Str::slug($request->input('title'), '-'),
                'content'     => $request->input('content')
            ]);
        }

        //assign tags
        $post->tags()->sync($request->input('tags'));

        if ($post) {
            //redirect dengan pesan sukses
            return redirect()->route('admin.posts.index');
        } else {
            //redirect dengan pesan error
            return redirect()->route('admin.posts.index');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $image = Storage::disk('public')->delete('posts/' . basename($post->image));
        $post->delete();

        return redirect()->back();
    }
}
