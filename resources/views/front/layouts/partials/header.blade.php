<!-- Start Header Area -->
<header class="header navbar-area">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <div class="nav-inner">
                    <!-- Start Navbar -->
                    <nav class="navbar navbar-expand-lg">
                        <a class="navbar-brand" href="{{ route('home') }}">
                            <img src="{{ asset('template/images/logo/white-logo.png') }}" alt="{{ config('app.name') }}">
                        </a>
                        <button class="navbar-toggler mobile-menu-btn" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                            <ul id="nav" class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}" aria-label="Toggle navigation">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}" aria-label="Toggle navigation">About</a>
                                </li>
                                <!-- <li class="nav-item">
                                    <a class="dd-menu collapsed" href="javascript:void(0)" data-bs-toggle="collapse"
                                        data-bs-target="#submenu-1-1" aria-controls="navbarSupportedContent"
                                        aria-expanded="false" aria-label="Toggle navigation">Pages</a>
                                    <ul class="sub-menu collapse" id="submenu-1-1">
                                        <li class="nav-item"><a href="{{ route('about') }}">About Us</a></li>
                                        <li class="nav-item"><a href="{{ route('pricing') }}">Our Pricing</a></li>
                                        @guest
                                            <li class="nav-item"><a href="{{ route('login') }}">Sign In</a></li>
                                            <li class="nav-item"><a href="{{ route('register') }}">Sign Up</a></li>
                                        @else
                                            <li class="nav-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                        @endguest
                                    </ul>
                                </li> -->
                                <li class="nav-item">
                                    <a href="{{ route('listings.index') }}" class="{{ request()->routeIs('listings.*') ? 'active' : '' }}" aria-label="Toggle navigation">Listings</a>
                                </li>
                               <li class="nav-item">
    <a href="{{ route('repair.requests.index') }}" 
       class="{{ request()->routeIs('repair.requests.*') ? 'active' : '' }}" 
       aria-label="Toggle navigation">
        Repair Requests
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('repair.requests.pending') }}" 
       class="{{ request()->routeIs('repair.requests.pending') ? 'active' : '' }}" 
       aria-label="Toggle navigation">
       Pending Repair Requests
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('repair.requests.accepted') }}" 
       class="{{ request()->routeIs('repair.requests.accepted') ? 'active' : '' }}">
       Products to Repair
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('repair.tickets.history') }}" 
       class="{{ request()->routeIs('repair.tickets.history') ? 'active' : '' }}">
        View Tickets
    </a>
</li>


                                                                </li>
                                 <li class="nav-item">
                                    <a href="{{ route('front.questions.index') }}" class="{{ request()->routeIs('front.questions.index') ? 'active' : '' }}" aria-label="Toggle navigation">Forum</a>
                                </li>
                                <!-- <li class="nav-item">
                                    <a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'active' : '' }}" aria-label="Toggle navigation">Blogs</a>
                                </li> -->
                                <li class="nav-item">
                                    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}" aria-label="Toggle navigation">Contact</a>
                                </li>
                                @guest
                                    <li class="nav-item d-md-none">
                                        <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}" aria-label="Toggle navigation">Login</a>
                                    </li>
                                    <li class="nav-item d-lg-none">
                                        <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}" aria-label="Toggle navigation">Sign Up</a>
                                    </li>
                                @endguest
                                @auth
                                    <li class="nav-item">
                                        <a class="dd-menu collapsed" href="javascript:void(0)" data-bs-toggle="collapse"
                                            data-bs-target="#submenu-1-3" aria-controls="navbarSupportedContent"
                                            aria-expanded="false" aria-label="Toggle navigation">{{ Auth::user()->name }}</a>
                                        <ul class="sub-menu collapse" id="submenu-1-3">
                                            <li class="nav-item"><a href="{{ route('profile.edit') }}">Profile</a></li>
                                            <li class="nav-item">
                                                <form method="POST" action="{{ route('logout') }}">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item" style="background: none; border: none; padding: 0; cursor: pointer; text-align: left; width: 100%;">
                                                        Logout
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </li>
                                @endauth
                            </ul>
                        </div> <!-- navbar collapse -->
                        <div class="button home-btn">
                            @guest
                                <a href="{{ route('login') }}" class="btn btn-white-header d-none d-md-inline-block">Login</a>
                                <a href="{{ route('register') }}" class="btn btn-outline-header d-none d-lg-inline-block">Sign Up</a>
                            @else
                                <a href="{{ route('listings.create') }}" class="btn btn-white-header">
                                    <i class="lni lni-plus"></i> Post Listing
                                </a>
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-header">Dashboard</a>
                            @endguest
                        </div>
                    </nav>
                    <!-- End Navbar -->
                </div>
            </div>
        </div>
    </div>
</header>
<!-- End Header Area -->
