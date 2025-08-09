<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
     public function show($slug)
    {
        $single_post = Post::
        where('slug', $slug)
        ->active()
        ->firstOrFail();


        $category = $single_post->category;

        $posts_belonging_to_category = Post::where('category_id', $category->id)
            ->active()
            ->where('id', '!=', $single_post->id)
            ->latest()
            ->take(5)
            ->select('id', 'title', 'slug')
            ->get();

        return view('frontend.show_post', compact('single_post',  'posts_belonging_to_category'));
    }
}
