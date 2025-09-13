<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreCourseRequest; // <-- Import the new request

class CourseController extends Controller
{
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('courses.create', compact('categories'));
    }

    public function store(StoreCourseRequest $request) // <-- Type-hint here
    {
        // Validation is now automatically handled before this code runs!
        $validated = $request->validated();

        DB::beginTransaction();
        try {
            $imagePath = null;
            if ($request->hasFile('feature_image')) {
                $imagePath = $request->file('feature_image')->store('course_features', 'public');
            }

            $course = Course::create([
                'user_id' => Auth::id(),
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'level' => $validated['level'],
                'price' => $validated['price'],
                'summary' => $validated['summary'],
                'feature_video_url' => $validated['feature_video_url'] ?? null,
                'feature_image_path' => $imagePath,
            ]);

            foreach ($validated['modules'] as $moduleData) {
                $module = $course->modules()->create(['title' => $moduleData['title']]);

                if (!empty($moduleData['contents'])) {
                    foreach ($moduleData['contents'] as $contentData) {
                        $module->contents()->create($contentData);
                    }
                }
            }

            DB::commit();
            return redirect()->route('dashboard')->with('success', 'Course created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Course Creation Failed: ' . $e->getMessage());
            return back()->withInput()->with('error', 'An unexpected error occurred. Please try again.');
        }
    }
}