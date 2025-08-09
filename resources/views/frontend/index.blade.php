@extends('frontend.layouts.master')

@section('title', 'Home')
@section('breadcrumb')
@parent
 <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
@endsection

@section('content')
<!-- Top News Start-->
<div class="top-news">
    <div class="container">
        <div class="row">
            <div class="col-md-6 tn-left">
                <div class="row tn-slider">
                    @foreach ($latest_posts as $post)
                    <div class="col-md-6">
                        <div class="tn-img">
                            <img class="img-fluid uniform-img" src="{{ asset('frontend/img/'.$post->images->first()->path) }}" />
                            <div class="tn-title">
                                <a href="{{ route('frontend.post.show', $post->slug) }}">{{ $post->title }}</a>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
            <div class="col-md-6 tn-right">
                <div class="row">
                    @foreach ($posts->take(4) as $post)
                    <div class="col-md-6 mb-4">
                        <!-- Added mb-4 for spacing -->
                        <div class="tn-img position-relative" style="height: 200px; overflow: hidden;">
                            @if($post->images->isNotEmpty())
                            <img src="{{ asset('frontend/img/'.$post->images->first()->path) }}" class="w-100 h-100"
                                style="object-fit: cover; object-position: center;" alt="{{ $post->title }}">
                            @else
                            <img src="{{ asset('frontend/img/default-image.jpg') }}" class="w-100 h-100"
                                style="object-fit: cover; object-position: center;" alt="Default Image">
                            @endif
                            <div class="tn-title position-absolute bottom-0 start-0 end-0 p-3"
                                style="background: rgba(0,0,0,0.7);">
                                <a href="{{ route('frontend.post.show', $post->slug) }}" class="text-white text-decoration-none">
                                    {{ $post->title }}
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Top News End-->

<!-- Category News Start-->
<div class="cat-news">
    <div class="container">
        <div class="row">

            @foreach($categories as $category )
            <div class="col-md-6">
                <h2>{{ $category->name }}</h2>
                <div class="row cn-slider">
                    @foreach ($category->posts as $post)
                    <div class="col-md-6">
                        <div class="cn-img" >
                            <img style="width:300px; height:200px; object-fit: cover; object-position: center; " src="{{ asset('frontend/img/'.$post->images->first()->path) }}" />
                            <div class="cn-title">
                                <a href="{{ route('frontend.post.show', $post->slug) }}">{{ $post->title }}</a>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
            @endforeach

        </div>
    </div>
</div>
<!-- Category News End-->



<!-- Tab News Start-->
<div class="tab-news">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <ul class="nav nav-pills nav-justified">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="pill" href="#featured">Oldest News</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="pill" href="#popular">Popular News</a>
                    </li>

                </ul>

                <div class="tab-content">
                    <div id="featured" class="container tab-pane active">
                        @foreach ($latest_posts as $post)
                        <div class="tn-news">
                            <div class="tn-img">
                                <img  src="{{ asset('frontend/img/'.$post->images->first()->path) }}"
                                     />
                            </div>
                            <div class="tn-title">
                                <a href="{{ route('frontend.post.show', $post->slug) }}">{{ $post->title }}</a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div id="popular" class="container tab-pane fade">
                        @foreach ($oldest_post as $post)
                        <div class="tn-news">
                            <div class="tn-img">
                                <img  src="{{ asset('frontend/img/'.$post->images->first()->path) }}"/>
                            </div>
                            <div class="tn-title">
                                <a href="{{ route('frontend.post.show', $post->slug) }}">{{ $post->title }} <span style="color: blue; display:block"><i
                                            class="fas fa-comment"></i>
                                        (5)</span> </a>
                            </div>
                        </div>
                        @endforeach

                    </div>

                </div>
            </div>

            <div class="col-md-6">
                <ul class="nav nav-pills nav-justified">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="pill" href="#m-viewed">Latest News</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="pill" href="#m-read">Most Viewed</a>
                    </li>

                </ul>

                <div class="tab-content">

                    <div id="m-viewed" class="container tab-pane active">
                        @foreach ($latest_posts as $post)
                        <div class="tn-news">
                            <div class="tn-img">
                                <img  src="{{ asset('frontend/img/'.$post->images->first()->path) }}"/>
                            </div>
                            <div class="tn-title">
                                <a href="{{ route('frontend.post.show', $post->slug) }}">{{ $post->title }}</a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div id="m-read" class="container tab-pane fade">
                        @foreach ($oldest_post as $post)
                        <div class="tn-news">
                            <div class="tn-img">
                                <img  src="{{ asset('frontend/img/'.$post->images->first()->path) }}"
                                     />
                            </div>
                            <div class="tn-title">
                                <a href="{{ route('frontend.post.show', $post->slug) }}">{{ $post->title }} <span style="color: blue"><i class="fas fa-eye"></i> (5)</span> </a>
                            </div>
                        </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- Tab News Start-->

<!-- Main News Start-->
<div class="main-news">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="row">
                    @forelse ($posts as $post)
                    <div class="col-md-4">
                        <div class="mn-img">
                            <img class="img-fluid uniform-img" src="{{ asset('frontend/img/'.$post->images->first()->path) }}" />
                            <div class="mn-title">
                                <a href="{{ route('frontend.post.show', $post->slug) }}">{{ $post->title }}</a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-md-12">
                        <div class="alert alert-warning">
                            No posts available.
                        </div>
                    </div>
                    @endforelse

                    <div class="col-md-12">
                        <div class="pagination">
                            {{ $posts->links() }}
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-lg-3">
                <div class="mn-list">
                    <h2>Read More</h2>
                    <ul>
                        @foreach ($posts as $post )
                            <li><a href="{{ route('frontend.post.show', $post->slug) }}">{{ $post->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Main News End-->

@endsection
