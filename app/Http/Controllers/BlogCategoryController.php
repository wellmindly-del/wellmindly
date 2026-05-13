<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    /**
     * List all parent categories with eager loaded children
     */
    public function index()
    {
        $categories = BlogCategory::with('children')
            ->whereNull('parent_id')
            ->orderBy('created_at', 'desc')
            ->get();
			

        return view('admin.blogscat.index', compact('categories'));
    }

    /**
     * Show create form
     */
    public function create(Request $request)
    {
        // Only parent categories available for selection
        $parentCategories = BlogCategory::whereNull('parent_id')
            ->orderBy('name')
            ->get();

        // If coming from "Add Sub" button on list page
        $parentCategory = null;
        if ($request->has('parent_id')) {
            $parentCategory = BlogCategory::find($request->parent_id);
        }

        return view('admin.blogscat.create', compact('parentCategories', 'parentCategory'));
    }

    /**
     * Store new category
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255|unique:blog_categories,name',
            'parent_id' => 'nullable|exists:blog_categories,id',
            'slug'      => 'nullable|string|max:255|unique:blog_categories,slug',
        ]);

        $slug = $request->slug
            ? Str::slug($request->slug)
            : Str::slug($request->name);

        // Ensure unique slug
        $originalSlug = $slug;
        $count = 1;
        while (BlogCategory::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        BlogCategory::create([
            'name'      => $request->name,
            'slug'      => $slug,
            'parent_id' => $request->parent_id ?: null,
            'status'    => $request->has('status') ? 1 : 0,
        ]);

        return redirect()
            ->route('admin.blog-categories.index')
            ->with('success', 'Category created successfully!');
    }

    /**
     * Show edit form
     */
    public function edit(BlogCategory $blogCategory)
    {
        // Only parent categories (exclude self to prevent self-reference)
        $parentCategories = BlogCategory::whereNull('parent_id')
            ->where('id', '!=', $blogCategory->id)
            ->orderBy('name')
            ->get();

        return view('admin.blogscat.create', [
            'category'         => $blogCategory,
            'parentCategories' => $parentCategories,
        ]);
    }

    /**
     * Update existing category
     */
    public function update(Request $request, BlogCategory $blogCategory)
    {
        $request->validate([
            'name'      => 'required|string|max:255|unique:blog_categories,name,' . $blogCategory->id,
            'parent_id' => 'nullable|exists:blog_categories,id',
            'slug'      => 'nullable|string|max:255|unique:blog_categories,slug,' . $blogCategory->id,
        ]);

        // Prevent assigning own child as parent (circular)
        if ($request->parent_id) {
            $child = BlogCategory::find($request->parent_id);
            if ($child && $child->parent_id == $blogCategory->id) {
                return back()->withErrors(['parent_id' => 'Cannot assign a child category as parent.']);
            }
        }

        $slug = $request->slug
            ? Str::slug($request->slug)
            : Str::slug($request->name);

        // Ensure unique slug (excluding self)
        $originalSlug = $slug;
        $count = 1;
        while (BlogCategory::where('slug', $slug)->where('id', '!=', $blogCategory->id)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $blogCategory->update([
            'name'      => $request->name,
            'slug'      => $slug,
            'parent_id' => $request->parent_id ?: null,
            'status'    => $request->has('status') ? 1 : 0,
        ]);

        return redirect()
            ->route('admin.blog-categories.index')
            ->with('success', 'Category updated successfully!');
    }

    /**
     * Delete category
     */
    public function destroy(BlogCategory $blogCategory)
    {
        // Set children's parent_id to null before deleting (orphan them as top-level)
        BlogCategory::where('parent_id', $blogCategory->id)
            ->update(['parent_id' => null]);

        $blogCategory->delete();

        return redirect()
            ->route('admin.blog-categories.index')
            ->with('success', 'Category deleted successfully!');
    }

    /**
     * Toggle status via AJAX
     */
    public function toggleStatus(BlogCategory $blogCategory)
    {
        $blogCategory->status = $blogCategory->status == 1 ? 0 : 1;
        $blogCategory->save();

        return response()->json([
            'success' => true,
            'status'  => $blogCategory->status,
            'message' => 'Status updated successfully!',
        ]);
    }
}