<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
     public function index()
    {
        
        $data['posts'] =  Post::with('images')->active()->paginate(6);

        $data['latest_posts'] = Post::with('images')->active()->latest()->take(3)->get();

        $data['oldest_post'] = Post::with('images')->active()->oldest()->take(3)->get();


        $categories = Category::has('posts', '>=', 2)->with(['posts' => function ($query) {
            $query->active();
        }])->active()->get();

        $categories->each(function ($category) {
            $category->setRelation('posts', $category->posts->take(4));
        });

        $data['categories'] = $categories;




        return view('frontend.index', $data);
    }
}
