@extends('backend.layouts.master')

@section('title', 'Update Post')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center">
        <div class="col-md-8">
            <div class="contact-form bg-white p-4 rounded shadow-sm">
                <!-- Post update -->
                <form action="{{ route('admin.posts.update', $post->slug) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <section id="add-post" class="add-post-section mb-5">
                        <h2 class="mb-4 text-center text-primary font-weight-bold">Update Post</h2>
                        @if (session()->has('errors'))
                        <div class="alert alert-danger">
                            <ul>
                                @foreach (session('errors')->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        <div class="post-form p-4 border rounded bg-light">
                            <!-- Post Title -->
                            <input type="text" id="title" name="title" class="form-control mb-3 rounded-pill"
                                placeholder="Post Title" value="{{ old('title', $post->title ?? '') }}" required />
                            @error('title')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror

                            <!-- Post id -->
                            <input type="hidden" id="post_id" name="post_id"
                                value="{{ old('post_id', $post->id ?? '') }}" />

                            <!-- Post Content -->
                            <textarea id="postContent" name="desc" class="form-control mb-3 rounded" rows="4"
                                placeholder="What's on your mind?">{{ old('desc', $post->desc ?? '') }}</textarea>
                            @error('desc')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror

                            <!-- Image Upload -->
                            <input type="file" id="post-image" name="images[]" class="form-control mb-3 rounded"
                                accept="image/*" multiple />
                            <div class="tn-slider mb-3">
                                <div id="imagePreview" class="slick-slider"></div>
                            </div>
                            @error('images')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror

                            <!-- Category Dropdown -->
                            <select id="postCategory" name="category_id" class="form-select mb-3 rounded-pill">
                                <option value="" disabled>Select Category</option>
                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $post->category_id ?? '') ==
                                    $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror

                            <!-- Post Button -->
                            <div class="d-flex gap-2 mt-3">
                                <button class="btn btn-primary post-btn px-4 rounded-pill shadow-sm">Update</button>
                                <a href="{{ route('admin.posts.index') }}"
                                    class="btn btn-secondary px-4 rounded-pill shadow-sm">Cancel</a>
                            </div>
                        </div>
                    </section>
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
            overwriteInitial: false,
            initialPreview: [
                @if(isset($post) && $post->images)
                    @foreach($post->images as $img)
                    "{{ asset('frontend/img/' . $img->path) }}",
                    @endforeach
                @endif
            ],
            initialPreviewAsData: true,
            initialPreviewFileType: 'image',
            initialPreviewConfig: [
                @if(isset($post) && $post->images)
                    @foreach($post->images as $img)
                {
                    width: "120px",
                    url: "{{ route('frontend.dashboard.post.remove_image', ['image_id' => $img->id, 'post_id' => $post->id, '_token' => csrf_token()]) }}",
                    key: {{ $img->id }}
                },
                    @endforeach
                @endif
            ]
        }).on('filesorted', function (event, params) {
            console.log(params.previewId, params.oldIndex, params.newIndex, params.stack);
        });

        $(document).ready(function() {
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
    });
</script>

@endsection
