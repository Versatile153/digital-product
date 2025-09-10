@extends('layouts.app')

@section('content')
    <style>
        /* Hero Section */
        .hero {
            background: url('https://via.placeholder.com/1920x700?text=Image+Coming+Soon') no-repeat center center/cover;
            height: 80vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color:#000033;
            text-align: center;
        }

        .hero h1 {
           
            font-weight: bold;
        }

        .hero p {
            font-size:16px;
            margin-top: 1rem;
        }

        .hero .btn {
            margin-top: 2rem;
            padding: 0.8rem 2rem;
            font-size: 16px;
        }

        /* Stories Section */
        .stories p {
            font-size: 16px;
            color: #000033;
        }

        .stories .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s;
        }

        .stories .card:hover {
            transform: translateY(-10px);
        }

        .stories .card img {
            height: 200px;
            object-fit: cover;
            background: #f0f0f0;
            color: #555;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.2rem;
        }

        /* Testimonials Section */
        .testimonials p {
            font-size: 16px;
            color: #000033;
        }

        .testimonials {
            background-color: #f9f9f9;
            padding: 4rem 0;
        }

        .testimonials .testimonial-quote {
            font-size: 1.2rem;
            font-style: italic;
        }

        .testimonials .client-name {
            margin-top: 1rem;
            font-weight: bold;
        }


    </style>

    <!-- Hero Section -->
  <section class="hero py-4">
    <div class="container text-center">
        <h1 class="fw-bold display-4 display-md-3 display-lg-1">Impact Stories That Inspire Change</h1>
        <p class="lead  fs-5 fs-md-4 fs-lg-3" style="font-size:16px;color:#000033;">
            We are a new organization committed to making a difference. Follow our journey as we create change.
        </p>
        <a href="#stories" class="btn btn-light btn-lg" style="background-color: #34A853; color:#000033; font-weight: bold; font-size: 16px;">Explore Stories</a>
    </div>
</section>


    <!-- Stories Section -->
 <section id="stories" class="stories py-4">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="fw-bold">Our Impact Stories</h2>
                <p class="text-muted">We are just starting, but we’re excited about the impact we aim to create.</p>
            </div>

            <!-- Placeholder Story Cards -->
            @for ($i = 1; $i <= 3; $i++)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card">
                        <!-- Image Placeholder -->
                        <div class="card-img-top d-flex justify-content-center align-items-center" style="height: 200px; background-color: #f0f0f0; border-radius: 5px;">
                            <span style="color: #777; font-size: 1.2rem;">Image Coming Soon</span>
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title">Story Placeholder {{ $i }}</h5>
                            <p class="card-text">Stay tuned as we work on creating impactful stories to share with you.</p>
                            <a href="/projects/shareplus" class="btn btn-link" style="background-color: #34A853; color: #000033; font-weight:normal; padding: 0.8rem 1.5rem; border-radius: 5px;text-decoration:none;">Learn More</a>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <div class="row text-center">
                <div class="col-12 mb-5">
                    <h2 class="fw-bold">What People Are Saying</h2>
                </div>

                <!-- Testimonial Slider -->
                <div class="col-12">
                    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <p class="testimonial-quote">"This organization has immense potential. Looking forward to their impact."</p>
                                <p class="client-name">- A Supporter</p>
                            </div>
                            <div class="carousel-item">
                                <p class="testimonial-quote">"Excited to see the great work they'll accomplish."</p>
                                <p class="client-name">- Community Member</p>
                            </div>
                        </div>
                        <a class="carousel-control-prev" href="#testimonialCarousel" role="button" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        </a>
                        <a class="carousel-control-next" href="#testimonialCarousel" role="button" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
