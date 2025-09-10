@extends('layouts.app')

@section('content')

<!-- Hero Section -->
<section id="hero" class="py-5" style=" color:#000033;">
    <div class="container text-center">
        <h1 class="fw-bold display-4" style=" color:#000033;">Making a Difference, One Project at a Time</h1>
        <p class="mt-3" style=" color:#000033;font-size:16px;">Join us in creating impactful change through our ongoing projects. Your support makes it possible!</p>
        <a href="/add/shareplus" class="btn btn-light mt-4 px-5 py-2 fw-bold" style="background-color: #34A853; color:#000033;text-decoration:none;font-weight:normal;">Volunteer Now</a>
    </div>
</section>


<!-- Ongoing Projects Section -->
<section id="ongoing-projects" class="py-5">
    <div class="container">
        <!-- Section Header -->
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="fw-bold">Ongoing Projects</h2>
                <p class="" style=" color:#000033;font-size:16px;">Explore the initiatives we are currently working on to make a meaningful impact.</p>
            </div>
        </div>

        <!-- Project Cards -->
        <div class="row">
            <!-- Project 1 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-img-top" style="height: 200px; background-color: #f0f0f0; border-radius: 5px; overflow: hidden;">
                        <img src="https://via.placeholder.com/300x200" alt="Food Redistribution Program" class="img-fluid w-100" style="height: 100%; object-fit: cover;">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Food Redistribution Program</h5>
                        <p class="card-text" style=" color:#000033;font-size:16px;">Partnering with local grocery stores to collect surplus food and deliver it to food-insecure communities.</p>
                        <div class="mt-auto">
                            <a href="/add/shareplus" class="btn btn-link w-100 text-center" style="background-color: #34A853; color:#000033;font-weight:normal;text-decoration:none;">
                                Volunteer for This Project
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 2 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-img-top" style="height: 200px; background-color: #f0f0f0; border-radius: 5px; overflow: hidden;">
                        <img src="https://via.placeholder.com/300x200" alt="Clothing Donation Drive" class="img-fluid w-100" style="height: 100%; object-fit: cover;">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Clothing Donation Drive</h5>
                        <p class="card-text text" style=" color:#000033;font-size:16px;">Collecting and distributing gently used clothing to underserved families and individuals in local communities.</p>
                        <div class="mt-auto">
                            <a href="/add/shareplus" class="btn btn-link w-100 text-center" style="background-color: #34A853; color:#000033;font-weight:normal;text-decoration:none;">
                                Volunteer for This Project
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 3 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-img-top" style="height: 200px; background-color: #f0f0f0; border-radius: 5px; overflow: hidden;">
                        <img src="https://via.placeholder.com/300x200" alt="School Supplies Distribution" class="img-fluid w-100" style="height: 100%; object-fit: cover;">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">School Supplies Distribution</h5>
                        <p class="card-text text" style=" color:#000033;font-size:16px;">Providing students in need with essential school supplies to ensure a better learning experience.</p>
                        <div class="mt-auto">
                            <a href="/add/shareplus" class="btn btn-link w-100 text-center" style="background-color: #34A853; color:#000033;font-weight:normal;text-decoration:none;">
                                Volunteer for This Project
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section id="cta" class="py-5 bg-light">
    <div class="container text-center">
        <h3 class="fw-bold">Ready to Make a Difference?</h3>
        <p class="text" style=" color:#000033;font-size:16px;">Join our community of volunteers to help redistribute resources and uplift those in need.</p>
        <a href="" class="btn btn px-5 py-2 fw-bold" style="background-color: #34A853; color:#000033;font-weight:normal;">Become a Volunteer</a>
    </div>
</section>

<!-- Testimonials Section -->
<section id="testimonials" class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="fw-bold">What Our Volunteers Say</h2>
                <p class="text" style="color: #000033; font-size: 16px;">Hear from those who have joined our mission to make a difference.</p>
            </div>
        </div>

        <div id="testimonialsCarousel" class="carousel slide" data-bs-ride="carousel">
            <!-- Carousel Indicators -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#testimonialsCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#testimonialsCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#testimonialsCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>

            <!-- Carousel Items -->
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <blockquote class="blockquote text-center">
                        <p class="mb-4" style="color: #000033; font-size: 16px;">"Volunteering with SharePlus Global has been a life-changing experience. Seeing the smiles on people's faces is priceless!"</p>
                        <footer class="blockquote-footer">Chidera A.</footer>
                    </blockquote>
                </div>
                <div class="carousel-item">
                    <blockquote class="blockquote text-center">
                        <p class="mb-4" style="color: #000033; font-size: 16px;">"I feel proud to be part of a team that redistributes surplus to empower communities."</p>
                        <footer class="blockquote-footer">Emeka O.</footer>
                    </blockquote>
                </div>
                <div class="carousel-item">
                    <blockquote class="blockquote text-center">
                        <p class="mb-4" style="color: #000033; font-size: 16px;">"It's amazing to see the real-world impact our projects have on local families."</p>
                        <footer class="blockquote-footer">Ada E.</footer>
                    </blockquote>
                </div>
            </div>

            <!-- Carousel Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>


@endsection
