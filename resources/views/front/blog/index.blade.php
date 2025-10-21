@extends('front.layouts.template')

@section('title', 'Blogs')
@section('meta_description', 'Stay updated with the latest news, tips, and insights on waste management and recycling.')

@section('content')
    <!-- Start Breadcrumbs -->
    <div class="breadcrumbs">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 offset-lg-3 col-md-12 col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">Our Blogs</h1>
                        <ul class="breadcrumb-nav">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Blogs</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbs -->

    <!-- Start Blog Grid Area -->
    <section class="section blog-grid-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-12 col-12">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-12">
                            <!-- Start Single Blog Grid -->
                            <div class="single-blog-grid">
                                <div class="blog-img">
                                    <a href="{{ route('blog.show', 'innovation-plastic-recycling-technology') }}">
                                        <img src="https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?w=500&h=310&fit=crop" alt="Plastic Recycling">
                                    </a>
                                </div>
                                <div class="blog-content">
                                    <div class="meta-info">
                                        <a class="date" href="javascript:void(0)"><i class="lni lni-timer"></i> Oct 5, 2025</a>
                                        <a class="author" href="javascript:void(0)"><i class="lni lni-user"></i> Amina Said</a>
                                    </div>
                                    <h4>
                                        <a href="{{ route('blog.show', 'innovation-plastic-recycling-technology') }}">Innovation in Plastic Recycling Technology</a>
                                    </h4>
                                    <p>Discover new technologies transforming plastic recycling and creating economic value while protecting the environment.</p>
                                    <div class="button">
                                        <a href="{{ route('blog.show', 'innovation-plastic-recycling-technology') }}" class="btn">Read More</a>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Blog Grid -->
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <!-- Start Single Blog -->
                            <div class="single-blog-grid">
                                <div class="blog-img">
                                    <a href="{{ route('blog.show', 'circular-economy-model-for-future') }}">
                                        <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=500&h=310&fit=crop" alt="Circular Economy">
                                    </a>
                                </div>
                                <div class="blog-content">
                                    <div class="meta-info">
                                        <a class="date" href="javascript:void(0)"><i class="lni lni-timer"></i> Sept 28, 2025</a>
                                        <a class="author" href="javascript:void(0)"><i class="lni lni-user"></i> Youssef Khalil</a>
                                    </div>
                                    <h4>
                                        <a href="{{ route('blog.show', 'circular-economy-model-for-future') }}">Circular Economy: A Model for the Future</a>
                                    </h4>
                                    <p>How Tunisian businesses are adopting circular economy principles to reduce waste and increase profitability.</p>
                                    <div class="button">
                                        <a href="{{ route('blog.show', 'circular-economy-model-for-future') }}" class="btn">Read Blog</a>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Blog Grid -->
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <!-- Start Single Blog Grid -->
                            <div class="single-blog-grid">
                                <div class="blog-img">
                                    <a href="{{ route('blog.show', 'complete-guide-ewaste-management') }}">
                                        <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=500&h=310&fit=crop" alt="E-waste Management">
                                    </a>
                                </div>
                                <div class="blog-content">
                                    <div class="meta-info">
                                        <a class="date" href="javascript:void(0)"><i class="lni lni-timer"></i> Sept 20, 2025</a>
                                        <a class="author" href="javascript:void(0)"><i class="lni lni-user"></i> Fatma Mansouri</a>
                                    </div>
                                    <h4>
                                        <a href="{{ route('blog.show', 'complete-guide-ewaste-management') }}">Complete Guide to E-Waste Management</a>
                                    </h4>
                                    <p>Electronic waste presents major challenges. Learn how to valorize it responsibly and profitably.</p>
                                    <div class="button">
                                        <a href="{{ route('blog.show', 'complete-guide-ewaste-management') }}" class="btn">Read Blog</a>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Blog Grid -->
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <!-- Start Single Blog Grid -->
                            <div class="single-blog-grid">
                                <div class="blog-img">
                                    <a href="{{ route('blog.show', 'best-practices-waste-sorting-industries') }}">
                                        <img src="https://images.unsplash.com/photo-1611284446314-60a58ac0deb9?w=500&h=310&fit=crop" alt="Waste Sorting">
                                    </a>
                                </div>
                                <div class="blog-content">
                                    <div class="meta-info">
                                        <a class="date" href="javascript:void(0)"><i class="lni lni-timer"></i> Sept 15, 2025</a>
                                        <a class="author" href="javascript:void(0)"><i class="lni lni-user"></i> Karim Jebali</a>
                                    </div>
                                    <h4>
                                        <a href="{{ route('blog.show', 'best-practices-waste-sorting-industries') }}">Best Practices for Waste Sorting in Industries</a>
                                    </h4>
                                    <p>Effective waste sorting is the first step toward sustainability. Learn industry best practices for better results.</p>
                                    <div class="button">
                                        <a href="{{ route('blog.show', 'best-practices-waste-sorting-industries') }}" class="btn">Read More</a>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Blog Grid -->
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <!-- Start Single Blog -->
                            <div class="single-blog-grid">
                                <div class="blog-img">
                                    <a href="{{ route('blog.show', 'building-sustainable-green-business-model') }}">
                                        <img src="https://images.unsplash.com/photo-1624362800828-1b6a670e1245?w=500&h=310&fit=crop" alt="Green Business">
                                    </a>
                                </div>
                                <div class="blog-content">
                                    <div class="meta-info">
                                        <a class="date" href="javascript:void(0)"><i class="lni lni-timer"></i> Sept 8, 2025</a>
                                        <a class="author" href="javascript:void(0)"><i class="lni lni-user"></i> Leila Bouazizi</a>
                                    </div>
                                    <h4>
                                        <a href="{{ route('blog.show', 'building-sustainable-green-business-model') }}">Building a Sustainable Green Business Model</a>
                                    </h4>
                                    <p>Transform your business with sustainable practices that benefit both the environment and your bottom line.</p>
                                    <div class="button">
                                        <a href="{{ route('blog.show', 'building-sustainable-green-business-model') }}" class="btn">Read Blog</a>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Blog Grid -->
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <!-- Start Single Blog Grid -->
                            <div class="single-blog-grid">
                                <div class="blog-img">
                                    <a href="{{ route('blog.show', 'online-marketplaces-revolutionizing-recycling') }}">
                                        <img src="https://images.unsplash.com/photo-1606401543742-47b6a90c5e98?w=500&h=310&fit=crop" alt="Recycling Marketplace">
                                    </a>
                                </div>
                                <div class="blog-content">
                                    <div class="meta-info">
                                        <a class="date" href="javascript:void(0)"><i class="lni lni-timer"></i> Sept 1, 2025</a>
                                        <a class="author" href="javascript:void(0)"><i class="lni lni-user"></i> Sarra Ben Mansour</a>
                                    </div>
                                    <h4>
                                        <a href="{{ route('blog.show', 'online-marketplaces-revolutionizing-recycling') }}">How Online Marketplaces are Revolutionizing Recycling</a>
                                    </h4>
                                    <p>Digital platforms are connecting waste producers with recyclers like never before. Explore the revolution.</p>
                                    <div class="button">
                                        <a href="{{ route('blog.show', 'online-marketplaces-revolutionizing-recycling') }}" class="btn">Read Blog</a>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Blog Grid -->
                        </div>
                    </div>
                    <!-- Pagination -->
                    <div class="pagination left">
                        <ul class="pagination-list">
                            <li><a href="javascript:void(0)">Prev</a></li>
                            <li class="active"><a href="javascript:void(0)">1</a></li>
                            <li><a href="javascript:void(0)">2</a></li>
                            <li><a href="javascript:void(0)">3</a></li>
                            <li><a href="javascript:void(0)">Next</a></li>
                        </ul>
                    </div>
                    <!--/ End Pagination -->
                </div>
                <aside class="col-lg-4 col-md-12 col-12">
                    <div class="sidebar">
                        <!-- Start Single Widget -->
                        <div class="widget search-widget">
                            <h5 class="widget-title">Search This Site</h5>
                            <form action="#">
                                <input type="text" placeholder="Search ...">
                                <button type="submit"><i class="lni lni-search-alt"></i></button>
                            </form>
                        </div>
                        <!-- End Single Widget -->
                        <!-- Start Single Widget -->
                        <div class="widget popular-feeds">
                            <h5 class="widget-title">Trending News</h5>
                            <div class="popular-feed-loop">
                                <div class="single-popular-feed">
                                    <div class="feed-desc">
                                        <h6 class="post-title"><a href="{{ route('blog.show', 'innovation-plastic-recycling-technology') }}">Innovation in Plastic Recycling Technology</a></h6>
                                        <span class="time"><i class="lni lni-calendar"></i> Oct 5, 2025</span>
                                    </div>
                                </div>
                                <div class="single-popular-feed">
                                    <div class="feed-desc">
                                        <h6 class="post-title"><a href="{{ route('blog.show', 'circular-economy-model-for-future') }}">Circular Economy: A Model for the Future</a></h6>
                                        <span class="time"><i class="lni lni-calendar"></i> Sept 28, 2025</span>
                                    </div>
                                </div>
                                <div class="single-popular-feed">
                                    <div class="feed-desc">
                                        <h6 class="post-title"><a href="{{ route('blog.show', 'complete-guide-ewaste-management') }}">Complete Guide to E-Waste Management</a></h6>
                                        <span class="time"><i class="lni lni-calendar"></i> Sept 20, 2025</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Widget -->
                        <!-- Start Single Widget -->
                        <div class="widget categories-widget">
                            <h5 class="widget-title">Categories</h5>
                            <ul class="custom">
                                <li>
                                    <a href="javascript:void(0)">Recycling</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)">Sustainability</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)">Circular Economy</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)">E-waste</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)">Green Business</a>
                                </li>
                            </ul>
                        </div>
                        <!-- End Single Widget -->
                        <!-- Start Single Widget -->
                        <div class="widget popular-tag-widget">
                            <h5 class="widget-title">Popular Tags</h5>
                            <div class="tags">
                                <a href="javascript:void(0)">Recycling</a>
                                <a href="javascript:void(0)">Sustainability</a>
                                <a href="javascript:void(0)">Waste Management</a>
                                <a href="javascript:void(0)">E-waste</a>
                                <a href="javascript:void(0)">Circular Economy</a>
                                <a href="javascript:void(0)">Green Business</a>
                                <a href="javascript:void(0)">Plastic</a>
                                <a href="javascript:void(0)">Environment</a>
                            </div>
                        </div>
                        <!-- End Single Widget -->
                    </div>
                </aside>
            </div>
        </div>
    </section>
    <!-- End Blog Grid Area -->
@endsection

@push('scripts')
<script>
    // Initialize WOW.js animations
    new WOW().init();
</script>
@endpush
