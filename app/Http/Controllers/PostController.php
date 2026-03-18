<?php

namespace App\Http\Controllers;


class PostController extends Controller
{
    public function create()
    {
        // Just return a simple HTML form view
        return view('posts.create');
    }
}
