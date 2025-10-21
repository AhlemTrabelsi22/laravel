@extends('front.layouts.template')

@section('title', 'Blog')
@section('page_title', 'Latest News & Updates')
@section('meta_description', 'Stay updated with the latest news, tips, and insights about waste management and sustainability.')

@section('breadcrumb_items')
    <li>Blog</li>
@endsection

@section('content')
    @include('front.layouts.partials.breadcrumb')

    <!-- Start Blog Section Area -->
    <section class="blog-section section">
        <div class="container">
            <div class="row">
                @forelse($posts as $post)
                    <div class="col-lg-4 col-md-6 col-12 wow fadeInUp" data-wow-delay=".4s">
                        <!-- Start Single Blog Grid -->
                        <div class="single-blog-grid">
                            <div class="blog-img">
                                <a href="{{ route('blog.show', $post->slug) }}">
                                    <img src="https://via.placeholder.com/500x310" alt="{{ $post->title }}">
                                </a>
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
                                <h4>
                                    <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                </h4>
                                <p>{{ Str::limit($post->excerpt, 100) }}</p>
                                <div class="button">
                                    <a href="{{ route('blog.show', $post->slug) }}" class="btn">Read More</a>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Blog Grid -->
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <h4>No blog posts yet</h4>
                            <p>Check back soon for updates and news about waste management and sustainability!</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    <!-- End Blog Section Area -->
@endsection
