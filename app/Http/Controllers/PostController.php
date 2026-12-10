<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function post()
    {
        return view('post.Post');
    }

    public function create()
    {
        return view('post.Create');
    }

    public function show($id)
    {
        return view('post.show', compact('id'));
    }
}
