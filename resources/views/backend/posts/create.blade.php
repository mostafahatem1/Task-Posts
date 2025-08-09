@extends('backend.layouts.master')

@section('title', 'Create Post')

@section('content')
<div class="container">
    <div class="row align-items-center">
        <div class="col-md-8">
            <div class="contact-form">
                <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data">
                    @csrf

                    <h3 class="mb-4">Create Post</h3>

                    <div class="form-row">
                        <!-- Post Title -->
                        <div class="form-group col-md-12">
                            <label for="title">Post Title</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" class="form-control" placeholder="Post Title" required />
                            @error('title')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Post Content -->
                        <div class="form-group col-md-12">
                            <label for="desc">Content</label>
                            <textarea name="desc" id="desc" class="form-control summernote" rows="3" placeholder="What's on your mind?">{{ old('desc') }}</textarea>
                            @error('desc')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Image Upload -->
                        <div class="form-group col-md-12">
                            <label for="post-image">Images</label>
                            <input type="file" id="post-image" name="images[]" class="form-control" accept="image/*" multiple />
                            @error('images')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Category Dropdown -->
                        <div class="form-group col-md-12">
                            <label for="category_id">Category</label>
                            <select name="category_id" id="category_id" class="form-control">
                                <option value="" disabled selected>Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <button class="btn btn-success" type="submit">Create Post</button>
                        <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(function() {
        $("#post-image").fileinput({
            theme: "fa5",
            maxFileCount: 5,
            allowedFileTypes: ['image'],
            showCancel: true,
            showRemove: false,
            showUpload: false,
            overwriteInitial: false
        });

        $('.summernote').summernote({
            tabsize: 2,
            height: 200,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    });
</script>
@endsection
