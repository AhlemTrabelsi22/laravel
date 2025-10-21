@extends('front.layouts.template')

@section('title', $post->title ?? 'Blog Post')
@section('page_title', $post->title ?? 'Blog Post')
@section('meta_description', $post->excerpt ?? 'Read our latest blog post')

@section('breadcrumb_items')
    <li><a href="{{ route('blog.index') }}">Blog</a></li>
    <li>{{ $post->title ?? 'Post' }}</li>
@endsection

@section('content')
    @include('front.layouts.partials.breadcrumb')

    <!-- Start Blog Single Area -->
    <section class="blog-single section">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1 col-12">
                    @if($post)
                        <div class="blog-detail">
                            <div class="blog-img">
                                <img src="https://via.placeholder.com/1200x600" alt="{{ $post->title }}">
                            </div>
                            <div class="blog-content">
                                <div class="meta-info">
                                    <a class="date" href="javascript:void(0)">
                                        <i class="lni lni-timer"></i> {{ $post->published_at->format('d M Y') }}
                                    </a>
                                    <a class="author" href="javascript:void(0)">
                                        <i class="lni lni-user"></i> {{ $post->author->name }}
                                    </a>
                                </div>
                                <h1 class="title">{{ $post->title }}</h1>
                                <div class="detail-inner">
                                    {!! $post->content !!}
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <h4>Post not found</h4>
                            <p>The blog post you're looking for doesn't exist.</p>
                            <a href="{{ route('blog.index') }}" class="btn">Back to Blog</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <!-- End Blog Single Area -->
@endsection
