<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class CacheServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {

        if (Schema::hasTable('categories')) {
            $categories = Category::select('id', 'slug', 'name')->active()->get();
        }

         if (!Cache::has('posts')) {
            Cache::remember('posts', 3600, function () {
                return Post::with('images')->active()->take(3)->get();
            });
        }

        if (!Cache::has('categories')) {
            Cache::remember('categories', 3600, function () use ($categories) {
                return $categories;
            });
        }

         view()->share([
             'posts' => Cache::get('posts'),
             'categories' => Cache::get('categories'),
         ]);

    }
}
