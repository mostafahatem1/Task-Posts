@extends('frontend.layouts.master')
@section('title', 'Edit Post')

@section('breadcrumbs')
@parent
<li class="breadcrumb-item active">Edit Post</li>
@endsection

@section('content')
<!-- Profile Start -->
<div class="dashboard container">
    <!-- Sidebar -->
    <aside class="col-md-3 nav-sticky dashboard-sidebar">
        <!-- User Info Section -->
        <div class="user-info text-center p-3">
            <img src="{{ asset('frontend/img/user/' . auth()->user()->image) }}" alt="User Image"
                class="rounded-circle mb-2" style="width: 80px; height: 80px; object-fit: cover" />
            <h5 class="mb-0" style="color: #ff6f61">{{ auth()->user()->name }}</h5>
        </div>

        <!-- Sidebar Menu -->
        <div class="list-group profile-sidebar-menu">
            <a href="{{ route('frontend.dashboard.profile') }}"
                class="list-group-item list-group-item-action active menu-item" data-section="profile">
                <i class="fas fa-user"></i> Profile
            </a>

            <a href="{{ route('frontend.dashboard.setting') }}" class="list-group-item list-group-item-action menu-item"
                data-section="settings">
                <i class="fas fa-cog"></i> Settings
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Profile Section -->
        <section id="profile" class="content-section active">
            <h2>User Profile</h2>
            <div class="user-profile mb-3">
                <img src="{{ asset('frontend/img/user/' . auth()->user()->image) }}" alt="User Image"
                    class="profile-img rounded-circle" style="width: 100px; height: 100px;" />
                <span class="username">{{ auth()->user()->name }}</span>
            </div>
            <br>

            <!--  Post update -->
            <form action="{{ route('frontend.dashboard.post.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <section id="add-post" class="add-post-section mb-5">
                    <h2>Add Post</h2>
                    @if (session()->has('errors'))
                    <div class="alert alert-danger">
                        <ul>
                            @foreach (session('errors')->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <div class="post-form p-3 border rounded">

                        <!-- Post Title -->
                        <input type="text" id="title" name="title" class="form-control mb-2" placeholder="Post Title"
                            value="{{ old('title', $post->title ?? '') }}" />

                        <!-- Post id -->
                        <input type="hidden" id="post_id" name="post_id" class="form-control mb-2"
                            placeholder="post_id Title" value="{{ old('post_id', $post->id ?? '') }}" />


                        <!-- Post Content -->
                        <textarea id="postContent" name="desc" class="form-control mb-2 summernote" rows="3"
                            placeholder="What's on your mind?">{{ old('desc', $post->desc ?? '') }}</textarea>

                        <!-- Image Upload -->
                        <!-- Image Upload -->
                        <input type="file" id="post-image" name="images[]" class="form-control mb-2" accept="image/*"
                            multiple />
                        <div class="tn-slider mb-2">
                            <div id="imagePreview" class="slick-slider"></div>
                        </div>

                        <!-- Category Dropdown -->
                        <select id="postCategory" name="category_id" class="form-select mb-2">
                            <option value="" disabled>Select Category</option>
                            @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $post->category_id ?? '') ==
                                $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>



                        <!-- Post Button -->
                        <button class="btn btn-primary post-btn">Upadte</button>
                    </div>
                </section>
            </form>

        </section>
    </div>

</div>
<!-- Profile End -->
@endsection

