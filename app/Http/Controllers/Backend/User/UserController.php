<?php

namespace App\Http\Controllers\Backend\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\UserRequest;
use App\Models\User;
use App\Traits\UploadImages;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\DB;


class UserController extends Controller
{
    use UploadImages;

    public function __construct()
    {
        $this->middleware('can:users')->only(['index']);
        $this->middleware('can:users_show')->only(['show']);
        $this->middleware('can:users_create')->only(['create']);
        $this->middleware('can:users_store')->only(['store']);
        $this->middleware('can:users_edit')->only(['edit']);
        $this->middleware('can:users_update')->only(['update']);
        $this->middleware('can:users_delete')->only(['destroy']);
    }
   // List all users
    public function index()
    {
        // Fetch users from the database and return a view
        // For example:
        $users = User::when(\request()->keyword != null, function ($query) {
            $query->search(\request()->keyword);
        })
            ->when(\request()->status != null, function ($query) {
                $query->whereStatus(\request()->status);
            })
            ->orderBy(\request()->sort_by ?? 'id', \request()->order_by ?? 'desc')
            ->paginate(\request()->limit_by ?? 5);

        return view('backend.users.index', compact('users'));
    }

    // Show the form for creating a new user
    public function create()
    {
        return view('backend.users.create');
    }

    // Store a newly created user in storage
    public function store(UserRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();

            // Handle image upload
            $imageName = $this->uploadImage($request->file('image'), $request->username, 'frontend/img/user');
            $data['image'] = $imageName ?? 'default.jpg';

            // Hash password
            if (!empty($data['password'])) {
                $data['password'] = bcrypt($data['password']);
            }

            User::create($data);

            DB::commit();
            Flasher::addSuccess('User created successfully!');
            return redirect()->route('admin.users.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Flasher::addError('User creation failed!');
            return redirect()->back()->withInput();
        }
    }

    // Show the form for editing a user
    public function show(string $id)
    {
        // Fetch a single user by ID and return a view
        $user = User::findOrFail($id);
        return view('backend.users.show', compact('user'));
    }

    // Show the form for editing a user
    public function edit(string $id)
    {
        // Fetch a single user by ID for editing
        $user = User::findOrFail($id);
        return view('backend.users.edit', compact('user'));
    }

    // Update an existing user
    public function update(UserRequest $request, string $id)
    {
        $user = User::findOrFail($id);

        try {
            DB::beginTransaction();

            $data = $request->validated();

            // Handle image upload
            $imageName = $this->uploadImage($request->file('image'), $request->username, 'frontend/img/user', $user->image);
            $data['image'] = $imageName ?? $user->image;

            // Password check (optional: add current password check if needed)
            if (!empty($data['password'])) {
                $data['password'] = bcrypt($data['password']);
            } else {
                unset($data['password']);
            }

            $user->update($data);

            DB::commit();
            Flasher::addSuccess('User updated successfully!');
            return redirect()->route('admin.users.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Flasher::addError('User update failed!');
            return redirect()->back()->withInput();
        }
    }

    // Delete a user
    public function destroy(string $id)
    {
        // Delete a user by ID
        $user = User::findOrFail($id);

        // Delete user image if exists and not default
        if ($user->image && $user->image != 'default.jpg') {
            $this->deleteUserImage($user->image);
        }

        $user->delete();

        // Redirect back with a success message
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
