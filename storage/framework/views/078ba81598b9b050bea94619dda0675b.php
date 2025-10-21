<?php $__env->startSection('title', 'Home'); ?>
<?php $__env->startSection('meta_description', 'Transform waste into valuable resources with Waste2Product - Your sustainable marketplace for waste management and recycling solutions.'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Testimonial slider spacing fix */
    .testimonials .testimonial-slider .single-testimonial {
        margin: 15px 15px !important;
    }
    
    /* Hero Button Styles */
    .hero-buttons {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 30px;
    }
    
    .btn-white-hero {
        background: #ffffff;
        color: #081828;
        padding: 16px 32px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 16px;
        border: 2px solid #ffffff;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
        text-decoration: none;
    }
    
    .btn-white-hero:hover {
        background: #081828;
        color: #ffffff;
        border-color: #081828;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(8, 24, 40, 0.3);
    }
    
    .btn-outline-hero {
        background: transparent;
        color: #081828;
        padding: 16px 32px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 16px;
        border: 2px solid #081828;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }
    
    .btn-outline-hero:hover {
        background: #081828;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(8, 24, 40, 0.2);
    }
    
    .btn-white-hero i,
    .btn-outline-hero i {
        font-size: 18px;
    }
    
    @media (max-width: 991px) {
        .hero-buttons {
            justify-content: center;
        }
    }
    
    @media (max-width: 768px) {
        .hero-buttons {
            flex-direction: column;
            justify-content: flex-start;
        }
        
        .btn-white-hero,
        .btn-outline-hero {
            width: 100%;
            justify-content: center;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <!-- Start Hero Area -->
    <section class="hero-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 col-md-12 col-12">
                    <div class="hero-content">
                        <h4>Sustainable Waste Management</h4>
                        <h1>Turn your waste<br>
                            into valuable products</h1>
                        <p>Join our marketplace to buy, sell, and recycle waste materials. <br>Contributing to a greener, more sustainable future.</p>
                        <div class="button hero-buttons">
                            <?php if(auth()->guard()->guest()): ?>
                                <a href="<?php echo e(route('register')); ?>" class="btn btn-white-hero">Get Started Free</a>
                                <a href="<?php echo e(route('listings.index')); ?>" class="btn btn-outline-hero">Browse Listings</a>
                            <?php else: ?>
                                <a href="<?php echo e(route('listings.create')); ?>" class="btn btn-white-hero">
                                    <i class="lni lni-plus"></i> Post Listing
                                </a>
                                <a href="<?php echo e(route('listings.index')); ?>" class="btn btn-outline-hero">Browse Listings</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 col-12">
                    <div class="hero-image wow fadeInRight" data-wow-delay=".4s">
                        <img class="main-image" src="<?php echo e(asset('template/images/Waste2Product_Hero_Image.png')); ?>" alt="Waste2Product Hero Image">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Hero Area -->

    <!-- Start Features Area -->
    <section class="freatures section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-12">
                    <div class="image wow fadeInLeft" data-wow-delay=".3s">
                        <img src="<?php echo e(asset('template/images/Waste2Product_About_Image.png')); ?>" alt="Features">
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="content">
                        <h3 class="heading wow fadeInUp" data-wow-delay=".5s">
                            <span>Core Features</span>Designed & built for<br> sustainable
                            waste management
                        </h3>
                        <!-- Start Single Feature -->
                        <div class="single-feature wow fadeInUp" data-wow-delay=".6s">
                            <div class="f-icon">
                                <i class="lni lni-reload"></i>
                            </div>
                            <h4>Easy Recycling</h4>
                            <p>Post your recyclable waste and connect with buyers who can transform it into valuable products.</p>
                        </div>
                        <!-- End Single Feature -->
                        <!-- Start Single Feature -->
                        <div class="single-feature wow fadeInUp" data-wow-delay=".7s">
                            <div class="f-icon">
                                <i class="lni lni-shield"></i>
                            </div>
                            <h4>Secure Transactions</h4>
                            <p>All transactions are verified and secured to ensure safe trading for both buyers and sellers.</p>
                        </div>
                        <!-- End Single Feature -->
                        <!-- Start Single Feature -->
                        <div class="single-feature wow fadeInUp" data-wow-delay=".8s">
                            <div class="f-icon">
                                <i class="lni lni-graph"></i>
                            </div>
                            <h4>Track Impact</h4>
                            <p>Monitor your environmental contribution with our comprehensive analytics and reporting tools.</p>
                        </div>
                        <!-- End Single Feature -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Features Area -->

    <!-- Start Services Area -->
    <div id="services" class="services section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-title">
                        <h3 class="wow zoomIn" data-wow-delay=".2s">Our Services</h3>
                        <h2 class="wow fadeInUp" data-wow-delay=".4s">What We Offer</h2>
                        <p class="wow fadeInUp" data-wow-delay=".6s">Comprehensive waste management solutions for businesses and individuals committed to sustainability.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 col-12 wow fadeInUp" data-wow-delay=".2s">
                    <div class="single-service">
                        <div class="main-icon">
                            <i class="lni lni-shopping-basket"></i>
                        </div>
                        <h4 class="text-title">Waste Marketplace</h4>
                        <p>Buy and sell recyclable materials through our secure platform connecting waste producers with recyclers.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12 wow fadeInUp" data-wow-delay=".4s">
                    <div class="single-service">
                        <div class="main-icon">
                            <i class="lni lni-layers"></i>
                        </div>
                        <h4 class="text-title">Category Management</h4>
                        <p>Organized categories for different types of waste including plastic, metal, paper, and electronic waste.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12 wow fadeInUp" data-wow-delay=".6s">
                    <div class="single-service">
                        <div class="main-icon">
                            <i class="lni lni-leaf"></i>
                        </div>
                        <h4 class="text-title">Green Solutions</h4>
                        <p>Environmentally friendly disposal and recycling options that help reduce your carbon footprint.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Services Area -->

    <!-- Start Testimonials Area -->
    <section class="testimonials section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-title">
                        <h3 class="wow zoomIn" data-wow-delay=".2s">What Our Users Say</h3>
                        <h2 class="wow fadeInUp" data-wow-delay=".4s">Testimonials</h2>
                        <p class="wow fadeInUp" data-wow-delay=".6s">Hear from businesses and individuals who are making a difference with Waste2Product.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="testimonial-slider">
                        <!-- Single Testimonial -->
                        <div class="single-testimonial">
                            <div class="content">
                                <i class="lni lni-quotation"></i>
                                <p>"Waste2Product a révolutionné la gestion de nos déchets industriels. Nous avons réduit nos coûts de 60% tout en contribuant à la durabilité."</p>
                            </div>
                            <div class="info">
                                <img class="image" src="https://via.placeholder.com/100x100/FF6B6B/FFFFFF?text=SBM" alt="Sarra Ben Mansour">
                                <h4 class="name">Sarra Ben Mansour</h4>
                                <span class="designation">Responsable Operations, TechnoPlast Tunis</span>
                            </div>
                        </div>
                        <!-- End Single Testimonial -->
                        <!-- Single Testimonial -->
                        <div class="single-testimonial">
                            <div class="content">
                                <i class="lni lni-quotation"></i>
                                <p>"En tant que centre de recyclage, cette plateforme nous connecte directement aux producteurs de déchets. Notre approvisionnement est devenu beaucoup plus efficace."</p>
                            </div>
                            <div class="info">
                                <img class="image" src="https://via.placeholder.com/100x100/4ECDC4/FFFFFF?text=MA" alt="Mohamed Amri">
                                <h4 class="name">Mohamed Amri</h4>
                                <span class="designation">Directeur, EcoRecycle Sfax</span>
                            </div>
                        </div>
                        <!-- End Single Testimonial -->
                        <!-- Single Testimonial -->
                        <div class="single-testimonial">
                            <div class="content">
                                <i class="lni lni-quotation"></i>
                                <p>"Simple à utiliser et incroyablement efficace. Nous avons transformé nos déchets en source de revenus. Je recommande vivement cette plateforme."</p>
                            </div>
                            <div class="info">
                                <img class="image" src="https://via.placeholder.com/100x100/95E1D3/FFFFFF?text=IT" alt="Ines Trabelsi">
                                <h4 class="name">Ines Trabelsi</h4>
                                <span class="designation">Chef de Durabilité, Maghreb Logistics Sousse</span>
                            </div>
                        </div>
                        <!-- End Single Testimonial -->
                        <!-- Single Testimonial -->
                        <div class="single-testimonial">
                            <div class="content">
                                <i class="lni lni-quotation"></i>
                                <p>"La plateforme facilite énormément la recherche d'acheteurs pour nos déchets industriels. Nous recyclons maintenant 95% de nos déchets au lieu de les jeter."</p>
                            </div>
                            <div class="info">
                                <img class="image" src="https://via.placeholder.com/100x100/F38181/FFFFFF?text=KJ" alt="Karim Jebali">
                                <h4 class="name">Karim Jebali</h4>
                                <span class="designation">Responsable Installations, ManufacTech Ariana</span>
                            </div>
                        </div>
                        <!-- End Single Testimonial -->
                        <!-- Single Testimonial -->
                        <div class="single-testimonial">
                            <div class="content">
                                <i class="lni lni-quotation"></i>
                                <p>"Service exceptionnel! Le processus de vérification qualité nous donne confiance dans chaque transaction. Notre équipe d'approvisionnement adore l'efficacité."</p>
                            </div>
                            <div class="info">
                                <img class="image" src="https://via.placeholder.com/100x100/AA96DA/FFFFFF?text=LB" alt="Leila Bouazizi">
                                <h4 class="name">Leila Bouazizi</h4>
                                <span class="designation">Chef Approvisionnement, Green Industries Bizerte</span>
                            </div>
                        </div>
                        <!-- End Single Testimonial -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Testimonials Area -->

    <!-- Start FAQ Area -->
    <section class="faq section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-title">
                        <h3 class="wow zoomIn" data-wow-delay=".2s">FAQ</h3>
                        <h2 class="wow fadeInUp" data-wow-delay=".4s">Frequently Asked Questions</h2>
                        <p class="wow fadeInUp" data-wow-delay=".6s">Have questions? We've got answers. Find the most common questions about Waste2Product below.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="accordion" id="accordionLeft">
                        <!-- FAQ Item 1 -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay=".2s">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="title">What is Waste2Product?</span><i class="lni lni-plus"></i>
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionLeft">
                                <div class="accordion-body">
                                    <p>Waste2Product is a sustainable marketplace that connects waste producers with recyclers and waste processors. We help businesses and individuals turn their waste materials into valuable resources, reducing environmental impact while creating economic value.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item 2 -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay=".3s">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    <span class="title">How does the marketplace work?</span><i class="lni lni-plus"></i>
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionLeft">
                                <div class="accordion-body">
                                    <p>Sellers list their waste materials with details about type, quantity, and condition. Buyers browse listings by category, location, and price. Once a match is found, parties connect through our platform to arrange pickup, delivery, and payment securely.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item 3 -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay=".4s">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    <span class="title">Is it free to use?</span><i class="lni lni-plus"></i>
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionLeft">
                                <div class="accordion-body">
                                    <p>Yes! Creating an account and browsing listings is completely free. We charge a small commission only when a successful transaction is completed through our platform. Check our pricing page for detailed information about fees.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="accordion" id="accordionRight">
                        <!-- FAQ Item 4 -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay=".2s">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    <span class="title">What types of waste can I list?</span><i class="lni lni-plus"></i>
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionRight">
                                <div class="accordion-body">
                                    <p>We accept most recyclable and reusable materials including plastics, metals, paper, cardboard, electronics, wood, textiles, and more. Hazardous materials require special certification. Check our category guide for full details on acceptable materials.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item 5 -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay=".3s">
                            <h2 class="accordion-header" id="headingFive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    <span class="title">How is payment handled?</span><i class="lni lni-plus"></i>
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#accordionRight">
                                <div class="accordion-body">
                                    <p>We offer secure escrow payment services. Buyers deposit funds which are held securely until the material is delivered and confirmed. This protects both parties. We support multiple payment methods including credit cards, bank transfers, and digital wallets.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item 6 -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay=".4s">
                            <h2 class="accordion-header" id="headingSix">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                    <span class="title">Do you handle shipping and logistics?</span><i class="lni lni-plus"></i>
                                </button>
                            </h2>
                            <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#accordionRight">
                                <div class="accordion-body">
                                    <p>While buyers and sellers typically arrange their own logistics, we partner with eco-friendly logistics providers who offer discounted rates to our users. You can request quotes from our partner network when completing a transaction.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End FAQ Area -->

    <!-- Start Blog Section Area -->
    <section class="blog-section section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-title">
                        <h3 class="wow zoomIn" data-wow-delay=".2s">Latest News</h3>
                        <h2 class="wow fadeInUp" data-wow-delay=".4s">Our Recent Articles</h2>
                        <p class="wow fadeInUp" data-wow-delay=".6s">Stay updated with the latest trends in recycling, waste management, and sustainable business practices.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 col-12 wow fadeInUp" data-wow-delay=".4s">
                    <!-- Single Blog Grid -->
                    <div class="single-blog-grid">
                        <div class="blog-img">
                            <a href="<?php echo e(route('blog.show', 'innovation-plastic-recycling-technology')); ?>">
                                <img src="https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?w=500&h=310&fit=crop" alt="Plastic Recycling">
                            </a>
                        </div>
                        <div class="blog-content">
                            <div class="meta-info">
                                <a href="javascript:void(0)"><i class="lni lni-calendar"></i> Sept 15, 2025</a>
                                <a href="javascript:void(0)"><i class="lni lni-user"></i> Amina Said</a>
                            </div>
                            <h4>
                                <a href="<?php echo e(route('blog.show', 'innovation-plastic-recycling-technology')); ?>">Innovation in Plastic Recycling Technology</a>
                            </h4>
                            <p>Discover new technologies transforming plastic recycling and creating economic value while protecting the environment.</p>
                            <div class="button">
                                <a href="<?php echo e(route('blog.show', 'innovation-plastic-recycling-technology')); ?>" class="btn">Read More</a>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Blog Grid -->
                </div>
                <div class="col-lg-4 col-md-6 col-12 wow fadeInUp" data-wow-delay=".6s">
                    <!-- Single Blog Grid -->
                    <div class="single-blog-grid">
                        <div class="blog-img">
                            <a href="<?php echo e(route('blog.show', 'circular-economy-model-for-future')); ?>">
                                <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=500&h=310&fit=crop" alt="Circular Economy">
                            </a>
                        </div>
                        <div class="blog-content">
                            <div class="meta-info">
                                <a href="javascript:void(0)"><i class="lni lni-calendar"></i> Sept 10, 2025</a>
                                <a href="javascript:void(0)"><i class="lni lni-user"></i> Youssef Khalil</a>
                            </div>
                            <h4>
                                <a href="<?php echo e(route('blog.show', 'circular-economy-model-for-future')); ?>">Circular Economy: A Model for the Future</a>
                            </h4>
                            <p>How Tunisian businesses are adopting circular economy principles to reduce waste and increase profitability.</p>
                            <div class="button">
                                <a href="<?php echo e(route('blog.show', 'circular-economy-model-for-future')); ?>" class="btn">Read More</a>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Blog Grid -->
                </div>
                <div class="col-lg-4 col-md-6 col-12 wow fadeInUp" data-wow-delay=".8s">
                    <!-- Single Blog Grid -->
                    <div class="single-blog-grid">
                        <div class="blog-img">
                            <a href="<?php echo e(route('blog.show', 'complete-guide-ewaste-management')); ?>">
                                <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=500&h=310&fit=crop" alt="E-waste Management">
                            </a>
                        </div>
                        <div class="blog-content">
                            <div class="meta-info">
                                <a href="javascript:void(0)"><i class="lni lni-calendar"></i> Sept 5, 2025</a>
                                <a href="javascript:void(0)"><i class="lni lni-user"></i> Fatma Mansouri</a>
                            </div>
                            <h4>
                                <a href="<?php echo e(route('blog.show', 'complete-guide-ewaste-management')); ?>">Complete Guide to E-Waste Management</a>
                            </h4>
                            <p>Electronic waste presents major challenges. Learn how to valorize it responsibly and profitably.</p>
                            <div class="button">
                                <a href="<?php echo e(route('blog.show', 'complete-guide-ewaste-management')); ?>" class="btn">Read More</a>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Blog Grid -->
                </div>
            </div>
        </div>
    </section>
    <!-- End Blog Section Area -->

    <!-- Start Call Action Area -->
    <section class="call-action">
        <div class="container">
            <div class="inner-content">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-7 col-12">
                        <div class="text">
                            <h2>Start Making a Difference Today
                                <br> Join Waste2Product Now
                            </h2>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-5 col-12">
                        <div class="button">
                            <?php if(auth()->guard()->guest()): ?>
                                <a href="<?php echo e(route('register')); ?>" class="btn">Sign Up Free</a>
                                <a href="<?php echo e(route('about')); ?>" class="btn btn-alt">Learn More</a>
                            <?php else: ?>
                                <a href="<?php echo e(route('dashboard')); ?>" class="btn">Go to Dashboard</a>
                                <a href="<?php echo e(route('contact')); ?>" class="btn btn-alt">Contact Us</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Call Action Area -->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Initialize WOW.js animations
    new WOW().init();
    
    // Initialize Testimonial Slider
    if (document.querySelector('.testimonial-slider')) {
        tns({
            container: '.testimonial-slider',
            items: 3,
            slideBy: 1,
            autoplay: true,
            autoplayButtonOutput: false,
            autoplayTimeout: 5000,
            speed: 400,
            nav: true,
            controls: false,
            mouseDrag: true,
            loop: true,
            rewind: false,
            autoplayHoverPause: true,
            gutter: 30,
            responsive: {
                0: {
                    items: 1,
                },
                540: {
                    items: 1,
                },
                768: {
                    items: 2,
                },
                992: {
                    items: 3,
                }
            }
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('front.layouts.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\validation laravel\Synapse_Waste2Product-main\resources\views/front/pages/home.blade.php ENDPATH**/ ?>