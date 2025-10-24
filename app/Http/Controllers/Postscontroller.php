<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\File;

class Postscontroller extends Controller
{
    /**
     * 
     * Display a listing of the resource.
     */
     public function __construct()
    {
        $this->middleware('auth');
    }


    public function index()
    {
        $post = Post::all();

        return view('post.index', compact('post'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('post.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'title' => 'required|string|max:255',
                'content' => 'required|string|max:255',
                // 'cover' => 'required|string|max:255',
            ],
            [
                'title.required' => 'tidak boleh kosong',
                'content.required' => 'tidak boleh kosong',
                // 'cover.required' => 'tidak boleh kosong',

            ]
        );
        $posts           = new post;
        $posts->title    = $request->title;
        $posts->content    = $request->content;

        if ($request->hasFile('cover')) {
            $img = $request->file('cover');
            $name = rand(1000, 9999) . $img->getClientOriginalName();
            $img->move('images/post', $name);
            $posts->cover = $name;
        }

        $posts->save();

        session()->flash('success', 'data berhasil di simpan');
        return redirect()->route('posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)

    {
        $post = Post::findOrFail($id);
        return view('post.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $posts = Post::findOrFail($id);
        return view('post.edit', compact('posts'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $posts           = Post::findOrFail($id);
        $posts->title    = $request->title;
        $posts->content    = $request->content;

        if ($request->hasFile('cover')) {
            $img = $request->file('cover');
            $name = rand(1000, 9999) . $img->getClientOriginalName();
            $img->move('images/post', $name);
            $posts->cover = $name;
        }

        $posts->save();

        session()->flash('success', 'data berhasil di update');
        return redirect()->route('posts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $posts = Post::findOrFail($id);
        if ($posts->cover) {
            $filepath = public_path('storage/images/posts/' . $posts->cover);
            if (File::exists($filepath)) {
                File::delete($filepath);
            }
        }
        $posts->delete();
        return redirect()->route('posts.index')->with('success', 'data berhasil di hapus');
    }
}
