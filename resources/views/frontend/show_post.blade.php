@extends('frontend.layouts.master')
@section('title', $single_post->title)

@section('breadcrumb')
@parent
 <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
<li class="breadcrumb-item"><a href="{{ route('frontend.post.show', $single_post->slug) }}">{{ $single_post->title }}</a></li>
@endsection

@section('content')
<!-- Single News Start-->
<div class="single-news">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Carousel -->
                <div id="newsCarousel" class="carousel slide" data-ride="carousel">
                    <ol class="carousel-indicators">
                        <li data-target="#newsCarousel" data-slide-to="0" class="active"></li>
                        <li data-target="#newsCarousel" data-slide-to="1"></li>

                    </ol>
                    <div class="carousel-inner">
                        @foreach ($single_post->images as $index => $image)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <img src="{{ asset('frontend/img/' . $image->path) }}" class="carousel-img-small" />
                            <div class="carousel-caption d-none d-md-block">
                                <h5>{{ $single_post->title }}</h5>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <a class="carousel-control-prev" href="#newsCarousel" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#newsCarousel" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
                <div class="sn-content">
                   {!! chunk_split($single_post->desc,30) !!}
                </div>

                <!-- Comment Section -->
                <div class="comment-section">
                    <!-- Comment Input -->
                    <form id="commentForm">
                        @csrf

                        <div class="comment-input">
                            @auth
                             <input type="hidden" name="post_id" value="{{ $single_post->id }}" />
                            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}" />
                            <input type="text" name="comment" placeholder="Add a comment..." id="commentBox" />
                            <button type="submit">Post</button>
                            @endauth

                        </div>
                    </form>
                    <div class="alert alert-success" id="success-alert" style="display: none;">

                    </div>
                    <div class="alert alert-danger" id="error-alert" style="display: none;">

                    </div>

                    <!-- Display Comments -->
                    <div class="comments">

                        <div class="comment">
                            <img src="{{ asset('frontend/img/user/' . $single_post->user->image) }}" alt="User Image"
                                class="comment-img" />
                            <div class="comment-content">
                                <span class="username">{{ $single_post->user->name }}</span>
                                <p class="comment-text">sdfsdffffsdfsdfdsfdsfsdff</p>
                            </div>
                        </div>

                        <!-- Add more comments here for demonstration -->
                    </div>

                    <!-- Show More Button -->
                    <button id="showMoreBtn" class="show-more-btn">Show more</button>

                </div>

                <!-- Related News -->
                <div class="sn-related">
                    <h2>Related News</h2>
                    <div class="row sn-slider">
                        @foreach ($posts_belonging_to_category as $post)
                        <div class="col-md-4">
                            <div class="sn-img">
                                <img style="width: 100%; height: 100px; object-fit: cover;"
                                    src="{{ asset('frontend/img/' . $post->images->first()->path) }}" />
                                <div class="sn-title">
                                    <a href="{{ route('frontend.post.show', $post->slug) }}">{{ $post->title }}</a>
                                </div>
                            </div>
                        </div>
                        @endforeach

                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sidebar">
                    <div class="sidebar-widget">
                        <h2 class="sw-title">In This Category</h2>
                        <div class="news-list">
                            @foreach ($posts_belonging_to_category as $post)
                            <div class="nl-item">
                                <div class="nl-img">
                                    <img src="{{ asset('frontend/img/' . $post->images->first()->path) }}" />
                                </div>
                                <div class="nl-title">
                                    <a href="{{ route('frontend.post.show', $post->slug) }}">{{ $post->title }}</a>
                                </div>
                            </div>
                            @endforeach

                        </div>
                    </div>



                    <div class="sidebar-widget">
                        <div class="tab-news">
                            <ul class="nav nav-pills nav-justified">
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="pill" href="#latest">Latest</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="pill" href="#popular">Popular</a>
                                </li>

                            </ul>

                            <div class="tab-content">

                                <div id="latest" class="container tab-pane active">
                                    @foreach ($posts as $post)
                                    <div class="tn-news">
                                        <div class="tn-img">
                                            <img src="{{ asset('frontend/img/' . $post->images->first()->path) }}" />
                                        </div>
                                        <div class="tn-title">
                                            <a href="{{ route('frontend.post.show', $post->slug) }}">{{ $post->title
                                                }}</a>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>


                                <div id="popular" class="container tab-pane fade">
                                    @foreach ($posts as $post)
                                    <div class="tn-news">
                                        <div class="tn-img">
                                            <img src="{{ asset('frontend/img/' . $post->images->first()->path) }}" />
                                        </div>
                                        <div class="tn-title">
                                            <a href="{{ route('frontend.post.show', $post->slug) }}">{{ $post->title }}
                                                <span style="color: blue; display:block"><i class="fas fa-comment"></i>
                                                    (5)
                                                </span> </a>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="sidebar-widget">
                        <h2 class="sw-title">News Category</h2>
                        <div class="category">
                            <ul>
                                @foreach ($categories as $category)
                                <li><a href="">{{ $category->name }}</a><span>({{ $category->posts->count() }})</span>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Single News End-->
@endsection


