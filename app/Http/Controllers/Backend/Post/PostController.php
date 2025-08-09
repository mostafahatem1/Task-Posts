<?php

namespace App\Http\Controllers\Backend\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\PostRequest;
use App\Models\Post;
use App\Traits\UploadImages;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    use UploadImages;
    // Assuming you have a trait for handling image uploads
    public function __construct()
    {
        $this->middleware('can:posts')->only(['index']);
        $this->middleware('can:posts_show')->only(['show']);
        $this->middleware('can:posts_create')->only(['create']);
        $this->middleware('can:posts_store')->only(['store']);
        $this->middleware('can:posts_edit')->only(['edit']);
        $this->middleware('can:posts_update')->only(['update']);
        $this->middleware('can:posts_delete')->only(['destroy']);
        $this->middleware('can:post_status')->only(['status']);
    }

    public function index()
    {
        $posts = Post::with(['user', 'category'])
            ->when(\request()->keyword != null, function ($query) {
                $query->search(\request()->keyword);
            })
            ->when(\request()->status != null, function ($query) {
                $query->whereStatus(\request()->status);
            })
            ->orderBy(\request()->sort_by ?? 'id', \request()->order_by ?? 'desc')
            ->paginate(\request()->limit_by ?? 5);
        return view('backend.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('backend.posts.create');
    }

    public function store(PostRequest $request)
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
            DB::commit();
            Flasher::addSuccess('Post created successful!');
            return redirect()->route('admin.posts.index');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['errors' => $e->getMessage()]);
        }
    }
    public function edit($slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        return view('backend.posts.edit', compact('post'));
    }

    public function update(PostRequest $request, $slug)
    {
        try {
            DB::beginTransaction();
            $post = Post::where('slug', $slug)->firstOrFail();

            //  authorization check for post owner (admin or user)
            // Only allow update if current user is the owner
            $currentAdminId = auth('admin')->check() ? auth('admin')->id() : null;
            $currentUserId = auth('web')->check() ? auth('web')->id() : null;
            $isOwner = ($currentAdminId && $post->admin_id == $currentAdminId) || ($currentUserId && $post->user_id == $currentUserId);

            if (!$isOwner) {
                //  unauthorized update attempt
                Flasher::addError('You are not authorized to update this post!');
                return redirect()->back();
            }

            //  update post fields
            $post->title = $request->title;
            $post->desc = $request->desc;
            $post->category_id = $request->category_id;

            //  upload images if provided
            $this->uploadImages($request->images, $post);

            $post->save();

            DB::commit();
            //  success message after update
            Flasher::addSuccess('Post updated successful!');
            return redirect()->route('admin.posts.index');
        } catch (\Exception $e) {
            DB::rollBack();
            //  error handling for update
            return redirect()->back()->withErrors(['errors' => $e->getMessage()]);
        }
    }


    public function show(string $id)
    {
        $post = Post::with(['user', 'category', 'comments', 'images'])->withCount('comments')->findOrFail($id);
        return view('backend.posts.show', compact('post'));
    }

    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        Flasher::addSuccess('Post deleted successfully.');
        return redirect()->back();
        //
    }
    public function status($id)
    {
        $post = Post::findOrFail($id);
        $post->status = !$post->status;
        $post->save();
        return redirect()->back()->with('success', 'Post status updated successfully.');
    }
}
