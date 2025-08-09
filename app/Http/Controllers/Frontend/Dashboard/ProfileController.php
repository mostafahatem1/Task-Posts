<?php

namespace App\Http\Controllers\Frontend\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\PostRequest;
use App\Models\Admin;
use App\Models\Post;
use App\Notifications\NewPostNotification;
use App\Traits\UploadImages;
use Flasher\Laravel\Facade\Flasher;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification ;


class ProfileController extends Controller
{
    use UploadImages;

    // Display the user's posts in the dashboard profile
    function index()
    {
        // Get posts for the authenticated user (admin or web guard)
        $posts = Post::with('images')->where('user_id', auth(auth('admin')->check() ? 'admin' : 'web')->id())->active()->latest()->get();
        return view('frontend.dashboard.profile', compact('posts'));
    }

    // Store a new post for the user
    function storePost(PostRequest $request)
    {
        try {
            DB::beginTransaction();
            // Prepare input data for post creation
            $input['title'] = $request->title;
            $input['desc'] = $request->desc;
            $input['category_id'] = $request->category_id;
            $input[auth('admin')->check() ? 'admin_id' : 'user_id'] = auth(auth('admin')->check() ? 'admin' : 'web')->id();

            $post = Post::create($input);

            // Use the trait method for image uploads
            $this->uploadImages($request->images, $post);


             // send notification to admin
            $admins = Admin::all();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new NewPostNotification($post));
            }


            Flasher::addSuccess('Post created successful!');
            DB::commit();
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['errors' => $e->getMessage()]);
        }
    }

    // Show the edit form for a post
    public function editPost($id)
    {
        $post = Post::findOrFail($id);
        $categories = \App\Models\Category::active()->get();
        // Check if the user is authorized to edit the post
        if ($post->user_id != auth(auth('admin')->check() ? 'admin' : 'web')->id()) {
            Flasher::addError('You are not authorized to edit this post!');
            return redirect()->back();
        }
        return view('frontend.dashboard.edit_post', compact('post', 'categories'));
    }

    // Update an existing post
    public function updatePost(Request $request)
    {
        try {
            DB::beginTransaction();
            $post = Post::findOrFail($request->post_id);
            // Check if the user is authorized to update the post
            if ($post->user_id != auth(auth('admin')->check() ? 'admin' : 'web')->id()) {
                Flasher::addError('You are not authorized to update this post!');
                return redirect()->back();
            }
            $post->title = $request->title;
            $post->desc = $request->desc;
            $post->category_id = $request->category_id;

            // Use the trait method for image uploads
            $this->uploadImages($request->images, $post);

            $post->save();
            Flasher::addSuccess('Post updated successful!');
            DB::commit();
            return redirect()->route('frontend.dashboard.profile');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['errors' => $e->getMessage()]);
        }
    }

    // Delete a single image from a post
    public function deletePostImage(Request $request)
    {
        try {
            DB::beginTransaction();
            $post = Post::findOrFail($request->post_id);
            // Check if the user is authorized to delete the image
            if ($post->user_id != auth(auth('admin')->check() ? 'admin' : 'web')->id()) {
                Flasher::addError('You are not authorized to delete this image!');
                return redirect()->back();
            }
            $image = $post->images()->findOrFail($request->image_id);
            $this->removeImage($image);
            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Image deleted successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['errors' => $e->getMessage()]);
        }
    }

    // Delete a post and its images
    public function deletePost($id)
    {
        try {
            DB::beginTransaction();
            $post = Post::findOrFail($id);
            // Check if the user is authorized to delete the post
            if ($post->user_id == auth(auth('admin')->check() ? 'admin' : 'web')->id()) {
                // Delete images associated with the post
                $this->removeImage($post->images);
                $post->delete();
                Flasher::addSuccess('Post deleted successful!');
            } else {
                Flasher::addError('You are not authorized to delete this post!');
            }
            DB::commit();
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['errors' => $e->getMessage()]);
        }
    }
}
