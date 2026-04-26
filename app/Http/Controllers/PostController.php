<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PostController extends Controller
{
    private $posts = [
        [
            "id" => 1,
            "title" => "Post 1",
            "body" => "Body 1",
            "author" => "Author 1",
        ],
        [
            "id" => 2,
            "title" => "Post 2",
            "body" => "Body 2",
            "author" => "Author 2",
        ],
        [
            "id" => 3,
            "title" => "Post 3",
            "body" => "Body 3",
            "author" => "Author 3",
        ],
    ];
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = session('posts', $this->posts);
        return view('posts.index', ['posts' => $posts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $posts = session('posts', $this->posts);
        $posts[] = [
            'id' => count($posts) + 1,
            'title' => $request->title,
            'body' => $request->body,
            'author' => $request->author
        ];
        session(['posts' => $posts]);
        return redirect()->route('posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = $this->findById($id);
        return view('posts.show', ['post' => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post = $this->findById($id);
        return view('posts.edit', ['post' => $post]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $posts = session('posts', $this->posts);

        foreach ($posts as $index => $post) {
            if ($post['id'] == $id) {
                $posts[$index]['title'] = $request->title;
                $posts[$index]['body'] = $request->body;
                $posts[$index]['author'] = $request->author;
                break;
            }
        }

        session(['posts' => $posts]);

        return redirect()->route('posts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $posts = session('posts', $this->posts);
        $posts = array_filter($posts, function ($post) use ($id) {
            return $post['id'] != $id;
        });
        session(['posts' => $posts]);
        return redirect()->route('posts.index');
    }

    private function findById($id)
    {
        $posts = session('posts', $this->posts);

        foreach ($posts as $post) {
            if ($post['id'] == $id) {
                return $post;
            }
        }

        abort(404);
    }
}
