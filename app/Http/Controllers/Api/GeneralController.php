<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryCollection;
use App\Http\Resources\PostCollection;
use App\Http\Resources\PostResource;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class GeneralController extends Controller
{

    //  Fetch all posts    ////////////////////////
     public function allPosts(){
         $query = Post::query()->with(['user','category','images'])->activeUser()->activeCategory()->active();

        if(!$query){
            return api_response('No posts found', 404, null);
        }

         $posts = $this->posts(clone $query);

        $latest_posts = $this->latest_posts(clone $query);
        $oldest_posts = $this->oldest_posts(clone $query);

        $category_with_posts =$this->category_with_posts();

        $data = [
             'posts' => (new PostCollection($posts))->response()->getData(true),
            'latest_posts' => new PostCollection($latest_posts),
            'oldest_posts' => new PostCollection($oldest_posts),
            'category_with_posts' => new CategoryCollection($category_with_posts),
        ];
        return api_response('Posts retrieved successfully', 200, $data);
    }
    //////////////////////////////////////////////////////////////////////////

    ///////////////////////////////  Function ////////////////////////////////////////////
     public function posts($query){
          return $query->paginate(4);
     }

     public function latest_posts($query){
         return $query->latest()->take(4)->get();
     }

     public function oldest_posts($query){
          return $query->oldest()->take(3)->get();
     }

     public function category_with_posts(){

          $categories = Category::active()->get();

        return $categories->each(function ($category) {
            $category->setRelation('posts', $category->posts->take(4));
        });
     }
    //////////////////////////////////////////////////////////////////////////////

      // Show a single post  /////////////////////////////////////////////////////
      public function showPosts($slug){
           $post = Post::with(['user', 'category','images'])->activeUser()->activeCategory()->active()->where('slug', $slug)->first();
        if (!$post) {
            return api_response('Post not found', 404, null);
        }
            return api_response('Post retrieved successfully', 200, new PostResource($post));
     }
     ///////////////////////////////////////////////////////////////////////////////////////////

      public function searchPosts(Request $request){
         $search = strip_tags($request->input('search'));
         $posts = Post::where('title', 'LIKE', "%{$search}%")
            ->orWhere('desc', 'LIKE', "%{$search}%")
            ->active()
            ->latest()
            ->paginate(6);

        if ($posts->isEmpty()) {
            return api_response('No posts found', 404, null);
        }
        return api_response('Posts retrieved successfully', 200, new PostCollection($posts));
     }



}
