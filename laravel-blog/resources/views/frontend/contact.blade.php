@extends('frontend.frontlayout.app')

@section('title', 'Contact - College')
@section('meta_description', 'Contact page of the College template integrated with Laravel')

@section('content')

    <!-- Contact Section -->
    <section id="contact" class="contact section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="contact-main-wrapper">
                <div class="map-wrapper">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48389.78314118045!2d-74.006138!3d40.710059!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1676961268712!5m2!1sen!2sus"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>

                <div class="contact-content">
                    <div class="contact-cards-container" data-aos="fade-up" data-aos-delay="300">
                        <div class="contact-card">
                            <div class="icon-box">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div class="contact-text">
                                <h4>Location</h4>
                                <p>8721 Broadway Avenue, New York, NY 10023</p>
                            </div>
                        </div>

                        <div class="contact-card">
                            <div class="icon-box">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div class="contact-text">
                                <h4>Email</h4>
                                <p>info@examplecompany.com</p>
                            </div>
                        </div>

                        <div class="contact-card">
                            <div class="icon-box">
                                <i class="bi bi-telephone"></i>
                            </div>
                            <div class="contact-text">
                                <h4>Call</h4>
                                <p>+1 (212) 555-7890</p>
                            </div>
                        </div>

                        <div class="contact-card">
                            <div class="icon-box">
                                <i class="bi bi-clock"></i>
                            </div>
                            <div class="contact-text">
                                <h4>Open Hours</h4>
                                <p>Monday-Friday: 9AM - 6PM</p>
                            </div>
                        </div>
                    </div>

                    <div class="contact-form-container" data-aos="fade-up" data-aos-delay="400">
                        <h3>Get in Touch</h3>
                        <p>Lorem ipsum…</p>

                        {{-- Success flash --}}
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        {{-- Validation errors --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $e)
                                        <li>{{ $e }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="post" class="php-email-form">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                        placeholder="Your Name" required>
                                </div>
                                <div class="col-md-6 form-group mt-3 mt-md-0">
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                        placeholder="Your Email" required>
                                </div>
                            </div>

                            <div class="form-group mt-3">
                                <input type="text" name="subject" class="form-control" value="{{ old('subject') }}"
                                    placeholder="Subject" required>
                            </div>

                            <div class="form-group mt-3">
                                <textarea name="message" class="form-control" rows="5" placeholder="Message" required>{{ old('message') }}</textarea>
                            </div>

                            {{-- you can keep the loading/sent placeholders if your template JS uses them --}}
                            <div class="my-3 d-none">
                                <div class="loading">Loading</div>
                                <div class="error-message"></div>
                                <div class="sent-message">Your message has been sent. Thank you!</div>
                            </div>

                            <div class="form-submit">
                                <button type="submit">Send Message</button>
                                <div class="social-links">
                                    <a href="#"><i class="bi bi-twitter"></i></a>
                                    <a href="#"><i class="bi bi-facebook"></i></a>
                                    <a href="#"><i class="bi bi-instagram"></i></a>
                                    <a href="#"><i class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section><!-- /Contact Section -->

@endsection
