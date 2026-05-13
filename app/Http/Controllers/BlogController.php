<?php

namespace App\Http\Controllers;


use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index()
    {
      //  $blogs = Blog::latest()->paginate(10);
       // $blogs = Blog::all();
        $blogs = Blog::with('category')->orderBy('created_at', 'desc')->get();
        return view('admin.blogs.index', compact('blogs')); 
    }

    public function create()
    {
		$categories = BlogCategory::where('status', 1)->get();
        return view('admin.blogs.create', compact('categories'));
    }
	
	public function toggleStatus($id)
{
    $blog = Blog::findOrFail($id);
    $blog->status = $blog->status == 1 ? 0 : 1;
    $blog->save();

    return response()->json(['success' => true]);
}

    public function store(Request $request)
    {
        $request->validate([
            'page_title' => 'required|string|max:255',
            'page_headline' => 'required|string|max:255',
            'content' => 'required',
            'display_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
			'category_id' => 'required|exists:blog_categories,id'
        ]);

        $data = $request->only(['page_title', 'page_headline', 'category_id', 'content']);

        if ($request->hasFile('display_image')) {
            $image = $request->file('display_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/blogs'), $imageName);
            $data['display_image'] = 'uploads/blogs/' . $imageName;
        }

        Blog::create($data);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog created successfully!');
    }

    public function show(Blog $blog)
    {
        return view('admin.blogs.show', compact('blog'));
    }

    public function edit(Blog $blog)
    {
		$categories = BlogCategory::where('status', 1)->get();
        return view('admin.blogs.edit', compact('blog','categories'));
    }

    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'page_title' => 'required|string|max:255',
            'page_headline' => 'required|string|max:255',
            'content' => 'required',
			'category_id' => 'required|exists:blog_categories,id',
            'display_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['page_title', 'page_headline', 'category_id', 'content']);

        if ($request->hasFile('display_image')) {
            // Delete old image
            if ($blog->display_image && file_exists(public_path($blog->display_image))) {
                unlink(public_path($blog->display_image));
            }

            $image = $request->file('display_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/blogs'), $imageName);
            $data['display_image'] = 'uploads/blogs/' . $imageName;
        }

        $blog->update($data);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated successfully!');
    }

    public function destroy(Blog $blog)
    {
        if ($blog->display_image && file_exists(public_path($blog->display_image))) {
            unlink(public_path($blog->display_image));
        }

        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted successfully!');
    }
	
	 /**
     * Upload image from Summernote editor
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            
            // Create directory if not exists
            if (!file_exists(public_path('uploads/blogs/content'))) {
                mkdir(public_path('uploads/blogs/content'), 0777, true);
            }
            
            $image->move(public_path('uploads/blogs/content'), $imageName);
            $imageUrl = asset('uploads/blogs/content/' . $imageName);

            return response()->json([
                'success' => true,
                'url' => $imageUrl
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No image uploaded'
        ], 400);
    }
	
	
	  // ========== FRONTEND FUNCTIONS ==========
    
    /**
     * Display all blogs on frontend (Listing + Single Blog)
     */
public function frontendBlogsad($id = null, $slug = null)
{
    // Agar ID hai to single blog dikhao, warna listing dikhao
    if ($id) {
        // Single Blog View
        $blog = Blog::where('status', 1)->findOrFail($id);

        // Agar slug URL me galat hai ya missing hai, correct slug pe redirect karo
        $correctSlug = Str::slug($blog->page_headline);
        if ($slug !== $correctSlug) {
            return redirect()->route('blog.show', [
                'id' => $id,
                'slug' => $correctSlug
            ]);
        }

        $viewType = 'single';
        return view('blog', compact('blog', 'viewType'));
    } else {
        // Blog Listing View
        $blogs = Blog::where('status', 1)->latest()->paginate(6);
        //$blogs = Blog::where('status', 1)->latest()->paginate(12);
        $viewType = 'listing';
        return view('blog', compact('blogs', 'viewType'));
        //return view('newblog', compact('blogs', 'viewType'));
    }
}

public function frontendBlogs(Request $request,$id = null, $slug = null)
{
    if ($id) {
        // 🔹 Single Blog
        $blog = Blog::where('status', 1)->findOrFail($id);
		
		  if (!$blog || $blog->status != 1) {
        abort(404); // ya custom message
    }

        $correctSlug = Str::slug($blog->page_headline);

        if ($slug !== $correctSlug) {
            return redirect()->route('blog.show', [
                'id' => $id,
                'slug' => $correctSlug
            ]);
        }

        // 👉 Recent blogs (sidebar ke liye)
        $recentBlogs = Blog::where('status', 1)
            ->where('id', '!=', $id)
            ->latest()
            ->take(3)
            ->get();

        $viewType = 'single';

        return view('blog', compact('blog', 'viewType', 'recentBlogs'));

    } else {
        // All Blogs
		
  $categories = BlogCategory::all();

    $query = Blog::query();

    // Category filter
    if ($request->category_id) {
        $query->where('category_id', $request->category_id);
    }
	
	//  Category filter
if ($request->category) { 
    $query->whereHas('category', function($q) use ($request) {
        $q->where('slug', $request->category);
    });
}

// 👉 Search filter - page_title ke hisaab se
if ($request->search) {
    $query->where('page_title', 'LIKE', '%' . $request->search . '%');
}

        // $blogs = Blog::where('status', 1)
            // ->latest()
            // ->paginate(6);
			

			$blogs = $query->latest()->where('status', 1)->paginate(6)->appends($request->all());
 

        $featured = Blog::where('status', 1)
            ->latest()
            ->first();

        // 👉 Recent sidebar blogs
        $recentBlogs = Blog::where('status', 1)
            ->latest()
            ->take(3)
            ->get();

        $viewType = 'listing';

        return view('newblog', compact('blogs', 'viewType', 'featured' , 'categories', 'recentBlogs'));
    }
}
	
}