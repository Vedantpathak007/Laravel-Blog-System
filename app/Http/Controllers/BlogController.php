<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->paginate(10);

        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        $categories = Category::all();

        $tags = Tag::all();

        return view('admin.blogs.create', compact('categories','tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'category_id' => 'required',
            'featured_image' => 'required|image',
            'writer_name' => 'required',
            'publish_date' => 'date',
            'short_description' => 'required'

        ]);

        $imageName = time().'.'.$request->featured_image->extension();

        $request->featured_image->move(public_path('uploads'), $imageName);

        $blog = Blog::create([

'title' => $request->title,

'slug' => Str::slug($request->title),

'description' => $request->description,

'featured_image' => $imageName,

'category_id' => $request->category_id,

'user_id' => auth()->id(),

'writer_name' => $request->writer_name,

'publish_date' => $request->publish_date ?? today()->toDateString(),

'short_description' => $request->short_description,

]);

        $blog->tags()->attach($request->tags);

        return redirect('/admin/blogs');
    }

    public function edit(Blog $blog)
    {
        $categories = Category::all();

        $tags = Tag::all();

        return view('admin.blogs.create', compact('blog','categories','tags'));
    }

    public function update(Request $request, Blog $blog)
    {
        $data = [
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'category_id' => $request->category_id,
            'writer_name' => $request->writer_name,

'publish_date' => $request->publish_date,

'short_description' => $request->short_description,
        ];

        if($request->hasFile('featured_image')){

            $imageName = time().'.'.$request->featured_image->extension();

            $request->featured_image->move(public_path('uploads'), $imageName);

            $data['featured_image'] = $imageName;
        }

        $blog->update($data);

        $blog->tags()->sync($request->tags);

        return redirect('/admin/blogs');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();

        return back();
    }
}