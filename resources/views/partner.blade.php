@extends('layouts.app')

@section('content')
    <style>
        /* Custom Styles */
        .cta-section {
            background-color: #005BBE;
            color: #fff;
            padding: 60px 0;
            text-align: center;
            transition: background-color 0.3s ease-in-out;
        }
        .cta-section:hover {
            background-color: #003366;
        }
        .testimonial-card {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
        }
        .testimonial-card:hover {
            transform: scale(1.05);
        }
        .testimonial-carousel .carousel-item {
            text-align: center;
            padding: 30px;
        }
        .testimonial-carousel .carousel-item p {
            font-size: 1.2rem;
            color: #6c757d;
            font-style: italic;
        }
        .partner-section {
            padding: 60px 0;
            background-color: #f1f1f1;
        }
        .partner-logo {
            max-height: 150px;
            margin: 20px;
        }
    </style>
</head>
<body>

    <!-- Hero Section (Introduce SharePlus Global) -->
    <section class="hero-section text-center py-5">
        <div class="container">
            <h1 class="display-4">Partner with SharePlus Global</h1>
            <p class="lead" style="font-size:16px;color:#000033;">We are a company committed to sharing surplus items with underserved areas. Join us in making a difference.</p>
            <a href="#cta" class="btn btn-primary btn-lg mt-3">Become a Partner</a>
        </div>
    </section>

<!-- Partners Section -->
<!-- Partners Section -->
<section class="partner-section">
    <div class="container text-center">
        <h2 class="mb-4">Our Partners</h2>
        <p>Although we don’t have partners yet, we’re open to collaborations with organizations and individuals who share our mission of making a difference.</p>
        
        <!-- Carousel for Partners -->
        <div id="partnerCarousel" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                <!-- Partner Placeholder 1 -->
                <div class="carousel-item active">
                    <div class="row">
                        <div class="col-md-4 col-sm-12 mb-4">
                            <div class="partner-logo" style="background-image: url('https://via.placeholder.com/150'); height: 150px; background-size: contain; background-repeat: no-repeat; background-position: center;"></div>
                            <p>SharePlus Global</p>
                        </div>
                    </div>
                </div>

                <!-- Partner Placeholder 2 -->
                <div class="carousel-item">
                    <div class="row">
                        <div class="col-md-4 col-sm-12 mb-4">
                            <div class="partner-logo" style="background-image: url('https://via.placeholder.com/150'); height: 150px; background-size: contain; background-repeat: no-repeat; background-position: center;"></div>
                            <p>Partner 2</p>
                        </div>
                        <div class="col-md-4 col-sm-12 mb-4">
                            <div class="partner-logo" style="background-image: url('https://via.placeholder.com/150'); height: 150px; background-size: contain; background-repeat: no-repeat; background-position: center;"></div>
                            <p>Partner 3</p>
                        </div>
                        <div class="col-md-4 col-sm-12 mb-4">
                            <div class="partner-logo" style="background-image: url('https://via.placeholder.com/150'); height: 150px; background-size: contain; background-repeat: no-repeat; background-position: center;"></div>
                            <p>Partner 4</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carousel Controls -->
            <a class="carousel-control-prev" href="#partnerCarousel" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#partnerCarousel" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>
    </div>
</section>



    <!-- Testimonial Carousel Section -->
    <section class="testimonial-carousel py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">What Our Customers Say</h2>
            <div id="carouselTestimonials" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="testimonial-card">
                            <p>"SharePlus Global has been a game-changer in helping underserved communities. Their approach is sustainable and impactful!"</p>
                            <footer>- John Doe, CEO of ABC Charity</footer>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="testimonial-card">
                            <p>"A brilliant initiative that brings people together to help those in need. Truly inspiring!"</p>
                            <footer>- Jane Smith, Founder of XYZ Foundation</footer>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="testimonial-card">
                            <p>"Working with SharePlus Global has been an eye-opener. Their commitment to positive change is remarkable!"</p>
                            <footer>- Michael Brown, Director at Global Aid</footer>
                        </div>
                    </div>
                </div>
                <a class="carousel-control-prev" href="#carouselTestimonials" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carouselTestimonials" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Section for Partners -->
    <section class="cta-section" id="cta" style="background: linear-gradient(120deg, #f0f8ff, #dbe4ff);color:#000033;">
        <div class="container">
            <h2 class="display-4">Ready to Partner?</h2>
            <p class="lead" style="font-size:16px;color:#000033;">We welcome partnerships that share our vision. Together, we can make a difference in underserved areas. Let’s create change.</p>
            <a href="mailto:info@shareplusglobal.com" class="btn btn-primary btn-lg">Contact Us to Partner</a>
        </div>
    </section>

@endsection
