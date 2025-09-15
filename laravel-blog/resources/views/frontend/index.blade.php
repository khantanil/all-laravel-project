@extends('frontend.frontlayout.app')

@section('title', 'Index - College Bootstrap Template')
@section('meta_description', 'Home page of the College template integrated with Laravel')

@section('content')

    <!-- Hero Section -->
    <section id="hero" class="hero section">

        <div class="hero-wrapper">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 hero-content" data-aos="fade-right" data-aos-delay="100">
                        <h1>Inspiring Excellence Through Education</h1>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas eget lacus id tortor
                            facilisis tincidunt. Donec gravida risus at sollicitudin luctus.</p>
                        <div class="stats-row">
                            <div class="stat-item">
                                <span class="stat-number">96%</span>
                                <span class="stat-label">Employment Rate</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">12:1</span>
                                <span class="stat-label">Student-Teacher Ratio</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">50+</span>
                                <span class="stat-label">Programs</span>
                            </div>
                        </div>
                        <div class="action-buttons">
                            <a href="#" class="btn-primary">Start Your Journey</a>
                            <a href="#" class="btn-secondary">Virtual Tour</a>
                        </div>
                    </div>
                    <div class="col-lg-6 hero-media" data-aos="zoom-in" data-aos-delay="200">
                        <img src="{{ asset('frontend-assets/img/education/showcase-6.webp') }}" alt="Education"
                            class="img-fluid main-image">
                        <div class="image-overlay">
                            <div class="badge-accredited">
                                <i class="bi bi-patch-check-fill"></i>
                                <span>Accredited Excellence</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <div class="upcoming-event" data-aos="fade-up" data-aos-delay="400">
            <div class="container">
                <div class="event-content">
                    <div class="event-date">
                        <span class="day">15</span>
                        <span class="month">NOV</span>
                    </div>
                    <div class="event-info">
                        <h3>Spring Semester Open House</h3>
                        <p>Join us to explore campus facilities, meet our faculty, and learn about scholarship
                            opportunities.</p>
                    </div>
                    <div class="event-action">
                        <a href="#" class="btn-event">RSVP Now</a>
                        <span class="countdown">Starts in 3 weeks</span>
                    </div>
                </div>
            </div>
        </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="about-content" data-aos="fade-up" data-aos-delay="200">
                        <h3>Our Story</h3>
                        <h2>Educating Minds, Inspiring Hearts</h2>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas vitae odio ac nisi
                            tristique venenatis. Nullam feugiat ipsum vitae justo finibus, in sagittis dolor
                            malesuada. Aenean vel fringilla est, a vulputate massa.</p>

                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <h4>1965</h4>
                                    <p>Etiam at tincidunt arcu. Pellentesque habitant morbi tristique senectus et
                                        netus et malesuada fames ac turpis egestas.</p>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <h4>1982</h4>
                                    <p>Donec dignissim, odio ac imperdiet luctus, ante nisl accumsan justo, nec
                                        tempus augue mi in nulla.</p>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <h4>1998</h4>
                                    <p>Suspendisse potenti. Nullam lacinia dictum auctor. Phasellus euismod sem at
                                        dui imperdiet, ac tincidunt mi placerat.</p>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <h4>2010</h4>
                                    <p>Vestibulum ultrices magna ut faucibus sollicitudin. Sed eget venenatis enim,
                                        nec imperdiet ex.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="about-image" data-aos="zoom-in" data-aos-delay="300">
                        <img src="{{ asset('frontend-assets/img/education/campus-5.webp') }}" alt="Campus"
                            class="img-fluid rounded">

                        <div class="mission-vision" data-aos="fade-up" data-aos-delay="400">
                            <div class="mission">
                                <h3>Our Mission</h3>
                                <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia
                                    curae; Donec velit neque, auctor sit amet aliquam vel, ullamcorper sit amet
                                    ligula.</p>
                            </div>

                            <div class="vision">
                                <h3>Our Vision</h3>
                                <p>Nulla porttitor accumsan tincidunt. Mauris blandit aliquet elit, eget tincidunt
                                    nibh pulvinar a. Cras ultricies ligula sed magna dictum porta.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-lg-12">
                    <div class="core-values" data-aos="fade-up" data-aos-delay="500">
                        <h3 class="text-center mb-4">Core Values</h3>
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                            <div class="col">
                                <div class="value-card">
                                    <div class="value-icon">
                                        <i class="bi bi-book"></i>
                                    </div>
                                    <h4>Academic Excellence</h4>
                                    <p>Praesent sapien massa, convallis a pellentesque nec, egestas non nisi.</p>
                                </div>
                            </div>

                            <div class="col">
                                <div class="value-card">
                                    <div class="value-icon">
                                        <i class="bi bi-people"></i>
                                    </div>
                                    <h4>Community Engagement</h4>
                                    <p>Vivamus magna justo, lacinia eget consectetur sed, convallis at tellus.</p>
                                </div>
                            </div>

                            <div class="col">
                                <div class="value-card">
                                    <div class="value-icon">
                                        <i class="bi bi-lightbulb"></i>
                                    </div>
                                    <h4>Innovation</h4>
                                    <p>Curabitur arcu erat, accumsan id imperdiet et, porttitor at sem.</p>
                                </div>
                            </div>

                            <div class="col">
                                <div class="value-card">
                                    <div class="value-icon">
                                        <i class="bi bi-globe"></i>
                                    </div>
                                    <h4>Global Perspective</h4>
                                    <p>Donec sollicitudin molestie malesuada. Curabitur non nulla sit amet nisl
                                        tempus.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </section><!-- /About Section -->


    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Testimonials</h2>
            <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="testimonial-slider swiper init-swiper">
                <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 4000
              },
              "slidesPerView": 1,
              "spaceBetween": 30,
              "navigation": {
                "nextEl": ".swiper-button-next",
                "prevEl": ".swiper-button-prev"
              },
              "breakpoints": {
                "768": {
                  "slidesPerView": 2
                },
                "1200": {
                  "slidesPerView": 3
                }
              }
            }
          </script>

                <div class="swiper-wrapper">

                    <!-- Testimonial Slide 1 -->
                    <div class="swiper-slide">
                        <div class="testimonial-item" data-aos="zoom-in" data-aos-delay="200">
                            <div class="testimonial-header">
                                <img src="{{ asset('frontend-assets/img/person/person-f-12.webp') }}" alt="Client"
                                    class="img-fluid" loading="lazy">

                                <div class="rating">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                            </div>
                            <div class="testimonial-body">
                                <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia
                                    deserunt mollit anim id est laborum consectetur adipiscing elit sed eiusmod
                                    tempor.</p>
                            </div>
                            <div class="testimonial-footer">
                                <h5>Jessica Martinez</h5>
                                <span>UX Designer</span>
                                <div class="quote-icon">
                                    <i class="bi bi-chat-quote-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div><!-- End Testimonial Slide -->

                    <!-- Testimonial Slide 2 -->
                    <div class="swiper-slide">
                        <div class="testimonial-item" data-aos="zoom-in" data-aos-delay="300">
                            <div class="testimonial-header">
                                <img src="{{ asset('frontend-assets/img/person/person-m-12.webp') }}" alt="Client"
                                    class="img-fluid" loading="lazy">


                                <div class="rating">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                            </div>
                            <div class="testimonial-body">
                                <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu
                                    fugiat nulla pariatur excepteur sint occaecat cupidatat non proident sunt in
                                    culpa.</p>
                            </div>
                            <div class="testimonial-footer">
                                <h5>David Rodriguez</h5>
                                <span>Software Engineer</span>
                                <div class="quote-icon">
                                    <i class="bi bi-chat-quote-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div><!-- End Testimonial Slide -->

                    <!-- Testimonial Slide 3 -->
                    <div class="swiper-slide">
                        <div class="testimonial-item" data-aos="zoom-in" data-aos-delay="400">
                            <div class="testimonial-header">
                                <img src="{{ asset('frontend-assets/img/person/person-f-6.webp') }}" alt="Client"
                                    class="img-fluid" loading="lazy">

                                <div class="rating">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                            </div>
                            <div class="testimonial-body">
                                <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor
                                    incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis
                                    nostrud.</p>
                            </div>
                            <div class="testimonial-footer">
                                <h5>Amanda Wilson</h5>
                                <span>Creative Director</span>
                                <div class="quote-icon">
                                    <i class="bi bi-chat-quote-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div><!-- End Testimonial Slide -->

                    <!-- Testimonial Slide 4 -->
                    <div class="swiper-slide">
                        <div class="testimonial-item" data-aos="zoom-in" data-aos-delay="500">
                            <div class="testimonial-header">
                                <img src="{{ asset('frontend-assets/img/person/person-m-12.webp') }}" alt="Client"
                                    class="img-fluid" loading="lazy">

                                <div class="rating">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                            </div>
                            <div class="testimonial-body">
                                <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium
                                    doloremque laudantium totam rem aperiam eaque ipsa quae ab illo inventore
                                    veritatis.</p>
                            </div>
                            <div class="testimonial-footer">
                                <h5>Ryan Thompson</h5>
                                <span>Business Analyst</span>
                                <div class="quote-icon">
                                    <i class="bi bi-chat-quote-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div><!-- End Testimonial Slide -->

                    <!-- Testimonial Slide 5 -->
                    <div class="swiper-slide">
                        <div class="testimonial-item" data-aos="zoom-in" data-aos-delay="600">
                            <div class="testimonial-header">
                                <img src="{{ asset('frontend-assets/img/person/person-f-10.webp') }}" alt="Client"
                                    class="img-fluid" loading="lazy">
                                <div class="rating">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                            </div>
                            <div class="testimonial-body">
                                <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis
                                    praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias
                                    excepturi.</p>
                            </div>
                            <div class="testimonial-footer">
                                <h5>Rachel Chen</h5>
                                <span>Project Manager</span>
                                <div class="quote-icon">
                                    <i class="bi bi-chat-quote-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div><!-- End Testimonial Slide -->

                </div>

                <div class="swiper-navigation">
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>

            </div>

        </div>

    </section><!-- /Testimonials Section -->

@endsection
