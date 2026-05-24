<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->paginate(6);

        return view('frontend.home', compact('blogs'));
    }

    public function show($slug)
    {
        $blog = Blog::where('slug',$slug)->firstOrFail();

        return view('frontend.single-blog', compact('blog'));
    }

    public function search(Request $request)
    {
        $search = $request->search;

        $blogs = Blog::where('title','like',"%$search%")
                    ->paginate(6);

        return view('frontend.search', compact('blogs'));
    }
}