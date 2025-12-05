<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->get();
        return view('backend.content.blog.index', compact('blogs'));
    }

    public function create()
    {
        return view('backend.content.blog.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image',
            'content' => 'nullable',
        ]);

        $data = $request->all();

        // Handle image manually
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $currentDate = Carbon::now()->toDateString();
            $imageName = $currentDate . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

            $uploadPath = public_path('uploads/blogs');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $image->move($uploadPath, $imageName);
            $data['image'] = $imageName;
        }

        Blog::create($data);

        return redirect()->route('admin.blog.index')->with('success', 'Blog added successfully!');
    }

    public function edit(Blog $blog)
    {
        return view('backend.content.blog.form', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image',
            'content' => 'nullable',
        ]);

        $data = $request->all();

        // Handle image manually
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $currentDate = Carbon::now()->toDateString();
            $imageName = $currentDate . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

            $uploadPath = public_path('uploads/blogs');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Delete old image if exists
            $oldImagePath = public_path('uploads/blogs/' . $blog->image);
            if (!empty($blog->image) && file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            $image->move($uploadPath, $imageName);
            $data['image'] = $imageName;
        }
        $blog->title = $request->title;
        $blog->content = $request->content;
        $blog->status = $request->status ?? 0; // Default to 0
        $blog->image = $data['image'] ?? $blog->image;
        $blog->save();
        // dd($blog);
        return redirect()->route('admin.blog.index')->with('success', 'Blog updated successfully!');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();
        if (!empty($blog->image) && file_exists(public_path('uploads/blogs/' . $blog->image))) {
            unlink(public_path('uploads/blogs/' . $blog->image));
        }
        return back()->with('success', 'Blog deleted successfully!');
    }
}