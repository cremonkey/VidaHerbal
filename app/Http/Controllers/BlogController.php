<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::published()
            ->latest('published_at')
            ->paginate(9);
        
        return view('blog.index', compact('posts'));
    }
    
    public function show(BlogPost $post)
    {
        // Only show published posts
        if (!$post->published_at || $post->published_at->isFuture()) {
            abort(404);
        }
        
        // Get related posts from same category
        $relatedPosts = BlogPost::published()
            ->where('category', $post->category)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();
        
        return view('blog.show', compact('post', 'relatedPosts'));
    }
}
