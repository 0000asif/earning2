<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->paginate(10);
        // dd($courses);
        return view('backend.content.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('backend.content.courses.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'duration' => 'required|string|max:100',
            'level' => 'required|in:Beginner,Intermediate,Advanced',
            'short_desc' => 'required|string|max:500',
            'price' => 'required|numeric|min:0',
            'full_desc' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        // Handle image manually
        $image = $request->file('image');
        if ($image) {
            $currentDate = Carbon::now()->toDateString();
            $imageName = $currentDate . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

            $uploadPath = public_path('uploads/courses');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $image->move($uploadPath, $imageName);

            $validated['image'] = $imageName;
        }

        Course::create($validated);

        return redirect()->route('admin.courses.index')->with('success', 'Course created successfully.');
    }

    public function edit(Course $course)
    {
        return view('backend.content.courses.edit', compact('course'));
    }


    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'duration' => 'required|string|max:100',
            'level' => 'required|in:Beginner,Intermediate,Advanced',
            'short_desc' => 'required|string|max:500',
            'price' => 'required|numeric|min:0',
            'full_desc' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        // Handle image manually
        $image = $request->file('image');
        if ($image) {
            $currentDate = Carbon::now()->toDateString();
            $imageName = $currentDate . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

            $uploadPath = public_path('uploads/courses');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Delete old image if it exists
            $oldImagePath = public_path('uploads/courses/' . $course->image);
            if (!empty($course->image) && file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            $image->move($uploadPath, $imageName);
            $validated['image'] = $imageName;
        }

        $course->update($validated);

        return redirect()->route('admin.courses.index')->with('success', 'Course updated successfully.');
    }


    public function destroy(Course $course)
    {
        if (!empty($course->image) && file_exists(public_path('uploads/courses/' . $course->image))) {
            unlink(public_path('uploads/courses/' . $course->image));
        }

        $course->delete();
        return redirect()->route('admin.courses.index')->with('success', 'Course deleted.');
    }
}
