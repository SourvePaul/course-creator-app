<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use Illuminate\Support\Str;

class CategoryController extends Controller
{

    public function index()
    {
        $categories = Category::latest()->paginate(10);
        return view('categories.index', compact('categories'));
    }

    // CREATE (Show the form to create a new category)
    public function create()
    {
        return view('categories.create');
    }

    // STORE (Save the new category)
    public function store(StoreCategoryRequest $request) // <-- Type-hint the request
    {
        // Validation is automatically handled by StoreCategoryRequest!
        Category::create([
            'name' => $request->validated('name'),
            'slug' => Str::slug($request->validated('name')),
        ]);

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    // READ (Show a single category - not typically needed for this use case)
    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

    // EDIT (Show the form to edit an existing category)
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    // UPDATE (Save the changes to the edited category)
    public function update(StoreCategoryRequest $request, Category $category) // <-- Use the same request
    {
        // Validation is handled again here.
        $category->update([
            'name' => $request->validated('name'),
            'slug' => Str::slug($request->validated('name')),
        ]);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    // DELETE (Remove the category)
    public function destroy(Category $category)
    {
        if ($category->courses()->exists()) {
            return redirect()->route('categories.index')->with('error', 'Cannot delete a category that has associated courses.');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}