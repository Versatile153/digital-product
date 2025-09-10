@extends("layouts.app")

@section("content")
<!-- New CSS -->
<style>
    /* Base Styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    body {
        background: #FFFFFF;
        color: #333333;
        font-family: 'Arial', sans-serif;
        line-height: 1.6;
    }
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
    }

    /* Category Navigation */
    .category-nav {
        background: #FFFFFF;
        padding: 20px 0;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        position: sticky;
        top: 0;
        z-index: 1000;
        font-family: 'Poppins', sans-serif;
    }
    .category-nav ul {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 20px;
        list-style: none;
        flex-wrap: wrap;
        margin: 0;
        padding: 0;
    }
    .category-nav a {
        color: #333333;
        text-decoration: none;
        font-size: 1.1rem;
        font-weight: 600;
        padding: 10px 25px;
        border-radius: 30px;
        background: #F9FAFB;
        border: 2px solid #EDE9FE;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    .category-nav a::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        background: rgba(250, 128, 0, 0.2); /* Using #FA8000 with opacity */
        border-radius: 50%;
        transform: translate(-50%, -50%);
        transition: width 0.4s ease, height 0.4s ease;
        z-index: -1;
    }
    .category-nav a:hover::after {
        width: 200%;
        height: 200%;
    }
    .category-nav a:hover {
        background: #FA8000; /* Brand color: Orange */
        color: #FFFFFF;
        border-color: #FA8000;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(250, 128, 0, 0.2);
    }
    .category-nav a.active {
        background: linear-gradient(135deg, #FA8000, #1A3C34); /* Gradient with orange and dark green */
        color: #FFFFFF;
        border-color: transparent;
        box-shadow: 0 6px 20px rgba(26, 60, 52, 0.3); /* Using #1A3C34 for shadow */
        transform: scale(1.05);
    }

    /* Hero Section */
    .hero {
        position: relative;
        padding: 80px 0;
        min-height: 70vh;
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #FFFFFF 0%, rgba(26, 60, 52, 0.1) 100%); /* Using #1A3C34 with opacity */
        overflow: hidden;
    }
    .hero-background {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%231A3C34" fill-opacity="0.15" d="M0,160L48,144C96,128,192,96,288,106.7C384,117,480,171,576,186.7C672,203,768,181,864,154.7C960,128,1056,96,1152,112C1248,128,1344,192,1392,224L1440,256L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path></svg>') no-repeat top;
        background-size: cover;
        animation: twinkle 10s infinite ease-in-out;
        z-index: 1;
    }
    .hero .container {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }
    .hero-content {
        flex: 1;
        max-width: 50%;
        text-align: left;
    }
    .hero-content h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 15px;
        color: #FA8000; /* Brand color: Orange */
        text-shadow: 0 0 5px rgba(250, 128, 0, 0.3);
    }
    .hero-content h2 {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 10px;
        color: #333333;
    }
    .hero-content p {
        font-size: 1rem;
        margin-bottom: 20px;
        color: #666666;
    }
    .cta-btn {
        background: #FA8000; /* Brand color: Orange */
        color: #FFFFFF;
        padding: 12px 25px;
        border: 2px solid #FA8000;
        border-radius: 25px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-block;
        text-decoration: none;
    }
    .cta-btn:hover {
        background: #E07300; /* Slightly darker orange for hover */
        border-color: #E07300;
        transform: scale(1.05);
    }
    .hero-visuals {
        flex: 1;
        max-width: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .hero-image {
        width: 100%;
        max-width: 300px;
        height: auto;
        object-fit: cover;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(26, 60, 52, 0.3); /* Using #1A3C34 for shadow */
    }

    /* Why Advertise Section */
    .why-advertise {
        padding: 80px 0;
        background: #F9FAFB;
        text-align: center;
    }
    .why-advertise h2 {
        color: #1A3C34; /* Brand color: Dark Green */
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 40px;
    }
    .benefits {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 30px;
    }
    .benefit-card {
        flex: 1;
        min-width: 250px;
        max-width: 300px;
        padding: 20px;
        background: #FFFFFF;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(26, 60, 52, 0.1);
        transition: transform 0.3s ease;
    }
    .benefit-card:hover {
        transform: translateY(-5px);
    }
    .benefit-card i {
        font-size: 2.5rem;
        color: #FA8000; /* Brand color: Orange */
        margin-bottom: 15px;
    }
    .benefit-card h3 {
        color: #333333;
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 10px;
    }
    .benefit-card p {
        color: #666666;
        font-size: 0.9rem;
    }

    /* How It Works Section */
    .how-it-works {
        padding: 80px 0;
        background: #FFFFFF;
        text-align: center;
    }
    .how-it-works h2 {
        color: #1A3C34; /* Brand color: Dark Green */
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 40px;
    }
    .steps {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 30px;
    }
    .step {
        flex: 1;
        min-width: 250px;
        max-width: 300px;
        padding: 20px;
        text-align: center;
    }
    .step-number {
        display: inline-block;
        width: 40px;
        height: 40px;
        line-height: 40px;
        background: #FA8000; /* Brand color: Orange */
        color: #FFFFFF;
        font-size: 1.2rem;
        font-weight: 600;
        border-radius: 50%;
        margin-bottom: 15px;
    }
    .step h3 {
        color: #333333;
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 10px;
    }
    .step p {
        color: #666666;
        font-size: 0.9rem;
    }

    /* Testimonials Section */
    .testimonials {
        padding: 80px 0;
        background: linear-gradient(135deg, #1A3C34 0%, #FA8000 100%);
        color: #FFFFFF;
        text-align: center;
    }
    .testimonials h2 {
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 40px;
    }
    .testimonial-cards {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 30px;
    }
    .testimonial-card {
        flex: 1;
        min-width: 250px;
        max-width: 300px;
        padding: 20px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        backdrop-filter: blur(5px);
        transition: transform 0.3s ease;
    }
    .testimonial-card:hover {
        transform: translateY(-5px);
    }
    .testimonial-card p {
        font-size: 0.9rem;
        margin-bottom: 15px;
        font-style: italic;
    }
    .testimonial-card h4 {
        font-size: 1rem;
        font-weight: 600;
    }

    /* Top Earners Section */
    .top-earners {
        padding: 80px 0;
        background: #F9FAFB;
        text-align: center;
    }
    .top-earners h2 {
        color: #1A3C34; /* Brand color: Dark Green */
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 40px;
    }
    .earners {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 30px;
    }
    .earner-card {
        flex: 1;
        min-width: 250px;
        max-width: 300px;
        padding: 20px;
        background: #FFFFFF;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(26, 60, 52, 0.1);
        transition: transform 0.3s ease;
    }
    .earner-card:hover {
        transform: translateY(-5px);
    }
    .earner-card img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 15px;
    }
    .earner-card h3 {
        color: #FA8000; /* Brand color: Orange */
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 5px;
    }
    .earner-card p {
        color: #666666;
        font-size: 0.9rem;
    }

    /* Products Section */
    .products-section {
        padding: 80px 0;
        background: #FFFFFF;
        text-align: center;
    }
    .products-section h2 {
        color: #1A3C34; /* Brand color: Dark Green */
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 40px;
    }
    .product-category {
        display: none;
    }
    .product-category.active {
        display: block;
    }
    .row {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
    }
    .col-md-4 {
        flex: 1;
        min-width: 300px;
        max-width: 33.33%;
    }
    .product-card {
        padding: 20px;
        margin: 10px 0;
        background: #F5F7FA;
        border-radius: 10px;
        border: 1px solid rgba(26, 60, 52, 0.2); /* Using #1A3C34 with opacity */
        transition: all 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(250, 128, 0, 0.2); /* Using #FA8000 for shadow */
    }
    .product-image {
        width: 200px; /* Enlarged image size */
        height: 200px; /* Enlarged image size */
        border-radius: 10px;
        object-fit: cover;
        margin-bottom: 15px;
        display: block;
        margin-left: auto;
        margin-right: auto;
        transition: transform 0.3s ease; /* Smooth transition for hover zoom */
        cursor: pointer; /* Indicate clickability */
    }
    .product-image:hover {
        transform: scale(1.1); /* Slight zoom on hover */
    }
    .product-card h3 {
        color: #FA8000; /* Brand color: Orange */
        font-weight: 600;
        font-size: 1.2rem;
        margin-bottom: 10px;
    }
    .product-card p {
        color: #666666;
        font-size: 0.9rem;
        margin-bottom: 15px;
    }
    .place-ad {
        background: #1A3C34; /* Brand color: Dark Green */
        color: #FFFFFF;
        border: none;
        padding: 10px 20px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }
    .place-ad:hover {
        background: #123028; /* Slightly darker green for hover */
        transform: scale(1.05);
    }

    /* CTA Footer Section */
    .cta-footer {
        padding: 60px 0;
        background: #1A3C34; /* Brand color: Dark Green */
        color: #FFFFFF;
        text-align: center;
    }
    .cta-footer h2 {
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 20px;
    }
    .cta-footer p {
        font-size: 1rem;
        margin-bottom: 30px;
        color: #E0E0E0;
    }
    .cta-footer .cta-btn {
        background: #FA8000; /* Brand color: Orange */
        border-color: #FA8000;
    }
    .cta-footer .cta-btn:hover {
        background: #E07300;
        border-color: #E07300;
    }

    /* Zoom Modal */
    .zoom-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        justify-content: center;
        align-items: center;
        z-index: 2000;
    }
    .zoom-modal.active {
        display: flex;
    }
    .zoom-modal img {
        max-width: 90%;
        max-height: 90%;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }
    .zoom-modal .close-btn {
        position: absolute;
        top: 20px;
        right: 20px;
        color: #FFFFFF;
        font-size: 2rem;
        cursor: pointer;
        transition: color 0.3s ease;
    }
    .zoom-modal .close-btn:hover {
        color: #FA8000; /* Brand color: Orange */
    }

    /* Animations */
    @keyframes twinkle {
        0%, 100% { opacity: 0.5; }
        50% { opacity: 0.8; }
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .hero-content, .hero-visuals {
            max-width: 100%;
            text-align: center;
        }
        .hero .container {
            flex-direction: column;
        }
        .hero-visuals {
            margin-top: 30px;
        }
        .col-md-4 {
            max-width: 50%;
        }
        .product-image {
            width: 180px; /* Slightly smaller for medium screens */
            height: 180px;
        }
    }
   /* Responsive Design */
@media (max-width: 768px) {
    .hero {
        padding: 60px 0;
        min-height: 60vh;
    }
    .hero-content h1 {
        font-size: 2rem;
    }
    .category-nav ul {
        gap: 15px;
    }
    .category-nav a {
        padding: 8px 20px;
        font-size: 1rem;
    }
    .col-md-4 {
        max-width: 100%;
    }
    .product-image {
        width: 100%; /* Full width on mobile */
        height: auto; /* Maintain aspect ratio */
        max-width: none; /* Remove any max-width restrictions */
    }
}

@media (max-width: 576px) {
    .hero {
        padding: 40px 0;
        min-height: 50vh;
    }
    .hero-content h1 {
        font-size: 1.5rem;
    }
    .category-nav ul {
        gap: 10px;
    }
    .category-nav a {
        font-size: 0.9rem;
        padding: 6px 15px;
    }
    .product-image {
        width: 100%; /* Full width on mobile */
        height: auto; /* Maintain aspect ratio */
        max-width: none; /* Remove any max-width restrictions */
    }
    .why-advertise h2, .how-it-works h2, .testimonials h2, .top-earners h2, .cta-footer h2 {
        font-size: 1.5rem;
    }
}
</style>

<!-- Hero Section -->
<section id="home" class="hero">
    <div class="hero-background"></div>
    <div class="container">
        <div class="hero-content">
            <h1>Profit from Every Sale</h1>
            <h2>Advertise Across All Categories</h2>
            <p>Promote food, clothes, electronics, phones, and more. Earn daily profits by showcasing top-selling products to a massive audience!</p>
            <a href="{{ auth()->check() ? route('home') : route('register') }}" class="cta-btn">
                {{ auth()->check() ? 'Dashboard' : 'Get Started Now' }}
            </a>
  <a href="https://chat.whatsapp.com/LQ40I665vJn8ncSptQt3ds" target="_blank" rel="noopener noreferrer" style="text-decoration: none; color: #25D366; font-weight: bold;">
  <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp Icon" style="width: 20px; height: 20px; vertical-align: middle; margin-right: 5px;">
  Chat on whatsapp
</a>

        </div>
        <div class="hero-visuals">
            <img src="https://campus-cdhk.oss-cn-hongkong.aliyuncs.com/attachments/image/2023/05/02/c8cc8238-8a14-418c-87eb-af9a979075ec.jpg" alt="Hero Image" class="hero-image" loading="lazy">
        </div>
    </div>
</section>

<!-- Category Navigation -->
<section class="category-nav">
    <div class="container">
        <ul>
            <li><a href="#products" class="category-link active" data-category="food">Food</a></li>
            <li><a href="#products" class="category-link" data-category="clothes">Clothes</a></li>
            <li><a href="#products" class="category-link" data-category="electronics">Electronics</a></li>
            <li><a href="#products" class="category-link" data-category="phones">Phones</a></li>
            <li><a href="#products" class="category-link" data-category="others">Others</a></li>
        </ul>
    </div>
</section>

<!-- Why Advertise Section -->
<section class="why-advertise">
    <div class="container">
        <h2>Why Advertise With Us?</h2>
        <div class="benefits">
            <div class="benefit-card">
                <i class="fas fa-money-bill-wave"></i>
                <h3>High Earnings</h3>
                <p>Earn up to $1.50 per advert by promoting top-selling products in various categories.</p>
            </div>
            <div class="benefit-card">
                <i class="fas fa-users"></i>
                <h3>Wide Audience</h3>
                <p>Reach millions of potential customers daily with our extensive advertising network.</p>
            </div>
            <div class="benefit-card">
                <i class="fas fa-chart-line"></i>
                <h3>Track Performance</h3>
                <p>Monitor your earnings and ad performance with real-time analytics and insights.</p>
            </div>
            <div class="benefit-card">
                <i class="fas fa-headset"></i>
                <h3>24/7 Support</h3>
                <p>Our dedicated support team is available around the clock to assist you.</p>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="how-it-works">
    <div class="container">
        <h2>How It Works</h2>
        <div class="steps">
            <div class="step">
                <div class="step-number">1</div>
                <h3>Sign Up</h3>
                <p>Create an account in minutes and get started with your advertising journey.</p>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <h3>Choose Products</h3>
                <p>Select from a wide range of products across categories to advertise.</p>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <h3>Place Ads</h3>
                <p>Publish your ads and reach a massive audience instantly.</p>
            </div>
            <div class="step">
                <div class="step-number">4</div>
                <h3>Earn Money</h3>
                <p>Watch your earnings grow with every successful ad placement.</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials">
    <div class="container">
        <h2 style="color:white;">What Our Advertisers Say</h2>
        <div class="testimonial-slider">
            <div class="testimonial-cards">
                <div class="testimonial-card">
                    <div class="avatar">
                        <img src="https://randomuser.me/api/portraits/women/4.jpg" alt="Sarah M. Avatar" loading="lazy">
                    </div>
                    <p>"I started advertising here and my earnings have doubled in just a month! The platform is easy to use and the support team is amazing."</p>
                    <h4>— Sarah M., Food Vendor</h4>
                    <div class="like-section">
                        <button class="like-btn" data-liked="false">
                            <i class="far fa-heart"></i> <span class="like-count">12</span>
                        </button>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="avatar">
                        <img src="https://randomuser.me/api/portraits/men/5.jpg" alt="John K. Avatar" loading="lazy">
                    </div>
                    <p>"The ability to track my ad performance in real-time has been a game-changer. I’ve earned over $500 in my first week!"</p>
                    <h4>— John K., Electronics Seller</h4>
                    <div class="like-section">
                        <button class="like-btn" data-liked="false">
                            <i class="far fa-heart"></i> <span class="like-count">8</span>
                        </button>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="avatar">
                        <img src="https://randomuser.me/api/portraits/women/6.jpg" alt="Emily R. Avatar" loading="lazy">
                    </div>
                    <p>"I love the variety of products I can advertise. It’s helped me reach new customers and grow my business."</p>
                    <h4>— Emily R., Fashion Retailer</h4>
                    <div class="like-section">
                        <button class="like-btn" data-liked="false">
                            <i class="far fa-heart"></i> <span class="like-count">15</span>
                        </button>
                    </div>
                </div>
            </div>
            <!-- Navigation Arrows -->
            <button class="slider-arrow prev-arrow"><i class="fas fa-chevron-left"></i></button>
            <button class="slider-arrow next-arrow"><i class="fas fa-chevron-right"></i></button>
            <!-- Pagination Dots -->
            <div class="pagination-dots">
                <span class="dot active" data-index="0"></span>
                <span class="dot" data-index="1"></span>
                <span class="dot" data-index="2"></span>
            </div>
        </div>
    </div>
</section>

<style>
    /* Testimonials Section */
    .testimonials {
        padding: 80px 0;
        background: #1A3C34; /* Brand color: Dark Green */
        color: #FFFFFF;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .testimonials::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23FA8000" fill-opacity="0.1" d="M0,160L48,144C96,128,192,96,288,106.7C384,117,480,171,576,186.7C672,203,768,181,864,154.7C960,128,1056,96,1152,112C1248,128,1344,192,1392,224L1440,256L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
        background-size: cover;
        z-index: 1;
        animation: wave 15s infinite ease-in-out;
    }
    .testimonials .container {
        position: relative;
        z-index: 2;
    }
    .testimonials h2 {
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 40px;
        position: relative;
        z-index: 2;
    }

    /* Slider Container */
    .testimonial-slider {
        position: relative;
        max-width: 100%;
        margin: 0 auto;
        overflow: hidden;
    }
    .testimonial-cards {
        display: flex;
        transition: transform 0.5s ease-in-out;
        width: 100%;
    }
    .testimonial-card {
        flex: 0 0 100%;
        min-width: 100%;
        max-width: 100%;
        padding: 30px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 15px;
        backdrop-filter: blur(8px);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        margin: 0 10px;
        box-sizing: border-box;
    }
    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }
    .avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        overflow: hidden;
        margin: 0 auto 15px;
        border: 2px solid #FA8000; /* Brand color: Orange */
    }
    .avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .testimonial-card p {
        font-size: 1rem;
        margin-bottom: 15px;
        font-style: italic;
        line-height: 1.5;
    }
    .testimonial-card h4 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 15px;
    }
    .like-section {
        text-align: center;
    }
    .like-btn {
        background: none;
        border: none;
        color: #FFFFFF;
        font-size: 1rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: color 0.3s ease;
    }
    .like-btn.liked {
        color: #FA8000; /* Brand color: Orange */
    }
    .like-btn.liked i {
        color: #FA8000; /* Brand color: Orange */
    }
    .like-btn i {
        font-size: 1.2rem;
        transition: color 0.3s ease;
    }
    .like-btn:hover i {
        color: #FA8000; /* Brand color: Orange */
    }
    .like-count {
        font-size: 0.9rem;
    }

    /* Slider Arrows */
    .slider-arrow {
        position: Wabsolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: #FFFFFF;
        font-size: 1.5rem;
        padding: 10px;
        cursor: pointer;
        border-radius: 50%;
        transition: background 0.3s ease;
        z-index: 3;
    }
    .slider-arrow:hover {
        background: rgba(250, 128, 0, 0.5); /* Brand color: Orange with opacity */
    }
    .prev-arrow {
        left: 10px;
    }
    .next-arrow {
        right: 10px;
    }

    /* Pagination Dots */
    .pagination-dots {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 20px;
    }
    .dot {
        width: 12px;
        height: 12px;
        background: rgba(255, 255, 255, 0.5);
        border-radius: 50%;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    .dot.active {
        background: #FA8000; /* Brand color: Orange */
    }
    .dot:hover {
        background: #FA8000; /* Brand color: Orange */
    }

    /* Animations */
    @keyframes wave {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    /* Responsive Design */
    @media (min-width: 768px) {
        .testimonial-cards {
            flex: 0 0 33.33%;
        }
        .testimonial-card {
            flex: 0 0 33.33%;
            min-width: 33.33%;
            max-width: 33.33%;
        }
    }
    @media (max-width: 576px) {
        .testimonials h2 {
            font-size: 1.5rem;
        }
        .testimonial-card {
            padding: 20px;
        }
        .testimonial-card p {
            font-size: 0.9rem;
        }
        .testimonial-card h4 {
            font-size: 1rem;
        }
        .slider-arrow {
            font-size: 1.2rem;
            padding: 8px;
        }
        .dot {
            width: 10px;
            height: 10px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Slider Functionality
        const testimonialCards = document.querySelector('.testimonial-cards');
        const cards = document.querySelectorAll('.testimonial-card');
        const dots = document.querySelectorAll('.pagination-dots .dot');
        const prevArrow = document.querySelector('.prev-arrow');
        const nextArrow = document.querySelector('.next-arrow');
        let currentIndex = 0;
        const totalCards = cards.length;

        function updateSlider() {
            testimonialCards.style.transform = `translateX(-${currentIndex * 100}%)`;
            dots.forEach(dot => dot.classList.remove('active'));
            dots[currentIndex].classList.add('active');
        }

        function goToSlide(index) {
            currentIndex = index;
            if (currentIndex >= totalCards) currentIndex = 0;
            if (currentIndex < 0) currentIndex = totalCards - 1;
            updateSlider();
        }

        nextArrow.addEventListener('click', () => {
            goToSlide(currentIndex + 1);
        });

        prevArrow.addEventListener('click', () => {
            goToSlide(currentIndex - 1);
        });

        dots.forEach(dot => {
            dot.addEventListener('click', () => {
                const index = parseInt(dot.getAttribute('data-index'));
                goToSlide(index);
            });
        });

        // Auto-slide every 5 seconds
        let autoSlide = setInterval(() => {
            goToSlide(currentIndex + 1);
        }, 5000);

        // Pause auto-slide on hover
        testimonialCards.addEventListener('mouseenter', () => {
            clearInterval(autoSlide);
        });
        testimonialCards.addEventListener('mouseleave', () => {
            autoSlide = setInterval(() => {
                goToSlide(currentIndex + 1);
            }, 5000);
        });

        // Touch Support for Mobile
        let touchStartX = 0;
        let touchEndX = 0;

        testimonialCards.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        });

        testimonialCards.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            if (touchStartX - touchEndX > 50) {
                goToSlide(currentIndex + 1); // Swipe left
            }
            if (touchEndX - touchStartX > 50) {
                goToSlide(currentIndex - 1); // Swipe right
            }
        });

        // Like Button Functionality
        const likeButtons = document.querySelectorAll('.like-btn');
        likeButtons.forEach(button => {
            button.addEventListener('click', function () {
                const isLiked = this.getAttribute('data-liked') === 'true';
                const likeCountSpan = this.querySelector('.like-count');
                let likeCount = parseInt(likeCountSpan.textContent);

                if (isLiked) {
                    likeCount--;
                    this.setAttribute('data-liked', 'false');
                    this.classList.remove('liked');
                    this.querySelector('i').classList.remove('fas');
                    this.querySelector('i').classList.add('far');
                } else {
                    likeCount++;
                    this.setAttribute('data-liked', 'true');
                    this.classList.add('liked');
                    this.querySelector('i').classList.remove('far');
                    this.querySelector('i').classList.add('fas');
                }
                likeCountSpan.textContent = likeCount;
            });
        });
    });
</script>

<!-- Top Earners Section -->
<section class="top-earners">
    <div class="container">
        <h2>Meet Our Top Earners</h2>
        <div class="earners">
            <div class="earner-card">
                <img src="https://randomuser.me/api/portraits/women/1.jpg" alt="Top Earner 1" loading="lazy">
                <h3>Anna Ogadinhu</h3>
                <p>Earned N300,500 this month by advertising food products.</p>
            </div>
            <div class="earner-card">
                <img src="https://randomuser.me/api/portraits/men/2.jpg" alt="Top Earner 2" loading="lazy">
                <h3>Michael Adbul</h3>
                <p>Earned N50000 this month by promoting electronics.</p>
            </div>
            <div class="earner-card">
                <img src="https://randomuser.me/api/portraits/women/3.jpg" alt="Top Earner 3" loading="lazy">
                <h3>Lisa Davis</h3>
                <p>Earned N10,200 this month by advertising fashion items.</p>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section id="products" class="products-section">
    <div class="container">
        <h2>Top Products to Advertise</h2>

        <!-- Food Category -->
        <div class="product-category active" id="food-category">
            <div class="row">
                <div class="col-md-4 product-card">
                    <img src="https://down-id.img.susercontent.com/file/5397eddf13cd2ad66b44dd8c47e87af9" alt="Organic Rice" class="product-image" loading="lazy">
                    <h3>Organic Rice</h3>
                    <p>Earn $1.25 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://theplanetd.com/images/Nigerian-Food-Pounded-Yam.jpg" alt="Pounded Yam" class="product-image" loading="lazy">
                    <h3>Pounded Yam</h3>
                    <p>Earn $0.85 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://www.summahealth.org/-/media/project/summahealth/website/page-content/flourish/2_18a_fl_fastfood_400x400.webp?la=en&h=400&w=400&hash=145DC0CF6234A159261389F18A36742A" alt="Fast Food Combo" class="product-image" loading="lazy">
                    <h3>Fast Food Combo</h3>
                    <p>Earn $1.60 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://cdn.britannica.com/36/123536-050-95CB0C6E/Variety-fruits-vegetables.jpg" alt="Fresh Vegetables" class="product-image" loading="lazy">
                    <h3>Fresh Vegetables</h3>
                    <p>Earn $0.90 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://www.thespruceeats.com/thmb/UErUhM8I1u0eFsus_t52GBJA2JM=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/495287925-56a2f6f05f9b58b7d0cfe456.jpg" alt="Fresh Fish" class="product-image" loading="lazy">
                    <h3>Fresh Fish</h3>
                    <p>Earn $1.10 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://as1.ftcdn.net/v2/jpg/07/12/37/32/1000_F_712373271_hne4oSEqoH9q6MHJxtomPEVMWUWssbX8.jpg" alt="Fresh Chicken" class="product-image" loading="lazy">
                    <h3>Fresh Chicken</h3>
                    <p>Earn $1.00 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/0/0a/Jollof_Rice_with_Stew.jpg" alt="Jollof Rice" class="product-image" loading="lazy">
                    <h3>Jollof Rice</h3>
                    <p>Earn $1.20 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://www.fodabox.com/cdn/shop/collections/fruit-baskets-231565.jpg?v=1688640563" alt="Fruit Basket" class="product-image" loading="lazy">
                    <h3>Fruit Basket</h3>
                    <p>Earn $0.95 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://hips.hearstapps.com/hmg-prod/images/beef-stew-index-652e94c53b39b.jpg?crop=0.8891301070405547xw:1xh;center,top&resize=1200:*" alt="Beef Stew" class="product-image" loading="lazy">
                    <h3>Beef Stew</h3>
                    <p>Earn $1.30 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://food.fnr.sndimg.com/content/dam/images/food/fullset/2010/4/26/0/FNM_060110-Bobby-Grilling-013_s4x3.jpg.rend.hgtvcom.1280.1280.suffix/1382539247827.webp" alt="Grilled Steak" class="product-image" loading="lazy">
                    <h3>Grilled Steak</h3>
                    <p>Earn $1.50 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
            </div>
        </div>

        <!-- Clothes Category -->
        <div class="product-category" id="clothes-category">
            <div class="row">
                <div class="col-md-4 product-card">
                    <img src="https://assets.thenorthface.com/images/t_img/c_pad,b_white,f_auto,h_650,w_555,e_sharpen:70/NF0A3C8D4G3-HERO/Mens-1996-Retro-Nuptse-Jacket-in-Recycled-TNF-Black.png" alt="Winter Jacket" class="product-image" loading="lazy">
                    <h3>Winter Jacket</h3>
                    <p>Earn $1.25 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS8CuF3edmGkXexGnth2MlB-Z9VCiu-3qazoQ&s" alt="Cotton T-Shirt" class="product-image" loading="lazy">
                    <h3>Cotton T-Shirt</h3>
                    <p>Earn $0.80 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRcsiHMyi7pXfQT1ltWgK5J30-GthdD7S66aA&s" alt="Jeans" class="product-image" loading="lazy">
                    <h3>Denim Jeans</h3>
                    <p>Earn $1.10 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTavY7YsibL8T9fhiWS5TTcN-By7Us3zrZ1Tu2hYzo_B-afiVtOTlz3weug2obFq3cRjXI&usqp=CAU" alt="Hoodie" class="product-image" loading="lazy">
                    <h3>Fleece Hoodie</h3>
                    <p>Earn $1.00 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTyJCXPFRAh2IBpC5qOloVSUo2aFACBREjl2Q&s" alt="Polo Shirt" class="product-image" loading="lazy">
                    <h3>Polo Shirt</h3>
                    <p>Earn $0.90 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://storage.googleapis.com/windsor-cms/media/2022/06/0f4668ce-24-summer-vacation-outfit-ideas-2022.jpg" alt="Dress" class="product-image" loading="lazy">
                    <h3>Summer Dress</h3>
                    <p>Earn $1.15 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTtOzgHMxPN5_zE3TZmjVrS9HOEnTb2qDehSQ&s" alt="Sneakers" class="product-image" loading="lazy">
                    <h3>Casual Sneakers</h3>
                    <p>Earn $1.20 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://ng.jumia.is/unsafe/fit-in/500x500/filters:fill(white)/product/74/1784821/1.jpg?5693" alt="Sweater" class="product-image" loading="lazy">
                    <h3>Knit Sweater</h3>
                    <p>Earn $1.05 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTmm_N1LPmtlNSnnMfkFJDU0g_heH9QNEYvWQ&s" alt="Shorts" class="product-image" loading="lazy">
                    <h3>Cargo Shorts</h3>
                    <p>Earn $0.95 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR9OQAViCXeYEvBmyWR2I9Lb3VwmEV7iDHcqg&s" alt="Blazer" class="product-image" loading="lazy">
                    <h3>Tailored Blazer</h3>
                    <p>Earn $1.30 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
            </div>
        </div>

        <!-- Electronics Category -->
        <div class="product-category" id="electronics-category">
            <div class="row">
                <div class="col-md-4 product-card">
                    <img src="https://hips.hearstapps.com/hmg-prod/images/best-fridges-673bac80a584c.png?crop=0.502xw:1.00xh;0.250xw,0&resize=640:*" alt="Smart Refrigerator" class="product-image" loading="lazy">
                    <h3>Smart Refrigerator</h3>
                    <p>Earn $1.05 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://www.motortrend.com/uploads/2022/08/2022-Bugatti-Chiron-Super-Sport-2-1.jpg" alt="Power Blender" class="product-image" loading="lazy">
                    <h3>Power Blender</h3>
                    <p>Earn $1.15 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://www.tilyexpress.ug/wp-content/uploads/2023/08/1-2023-08-17T095013.748-1024x1024.jpg" alt="Smart TV" class="product-image" loading="lazy">
                    <h3>Smart TV</h3>
                    <p>Earn $1.40 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://cdn.thewirecutter.com/wp-content/media/2024/07/laptopstopicpage-2048px-3685-2x1-1.jpg?width=2048&quality=75&crop=2:1&auto=webp" alt="Laptop" class="product-image" loading="lazy">
                    <h3>High-End Laptop</h3>
                    <p>Earn $1.50 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://www-konga-com-res.cloudinary.com/f_auto,fl_lossy,dpr_3.0,q_auto/media/catalog/product/M/Y/197817_1708202489.jpg" alt="Ceiling Fan" class="product-image" loading="lazy">
                    <h3>Ceiling Fan</h3>
                    <p>Earn $0.95 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSordIcrWYBzpwZq0CCtUp4B3tdUlV1cVp8sQ&s" alt="Air Conditioner" class="product-image" loading="lazy">
                    <h3>Air Conditioner</h3>
                    <p>Earn $1.30 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://www.thelightbulb.co.uk/wp-content/uploads/2016/08/ultimate-guide-led-light-bulbs-2.jpg" alt="LED Bulb" class="product-image" loading="lazy">
                    <h3>LED Bulb</h3>
                    <p>Earn $0.80 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://www-konga-com-res.cloudinary.com/f_auto,fl_lossy,dpr_3.0,q_auto/media/catalog/product/X/D/79389_1526659737.jpg" alt="Microwave" class="product-image" loading="lazy">
                    <h3>Microwave Oven</h3>
                    <p>Earn $1.10 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://m.media-amazon.com/images/I/71gD8WdSlaL._AC_SL1500_.jpg" alt="Speaker" class="product-image" loading="lazy">
                    <h3>Bluetooth Speaker</h3>
                    <p>Earn $1.00 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://m.media-amazon.com/images/I/61pUul1oDlL._AC_SL1500_.jpg" alt="Headphones" class="product-image" loading="lazy">
                    <h3>Wireless Headphones</h3>
                    <p>Earn $1.20 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
            </div>
        </div>

        <!-- Phones Category -->
        <div class="product-category" id="phones-category">
            <div class="row">
                <div class="col-md-4 product-card">
                    <img src="https://m.media-amazon.com/images/I/51Nnp56PlbL._AC_SL1001_.jpg" alt="Smartphone X" class="product-image" loading="lazy">
                    <h3>Smartphone X</h3>
                    <p>Earn $0.95 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://m.media-amazon.com/images/I/71GLMJ7TQiL._AC_SL1500_.jpg" alt="iPhone 14" class="product-image" loading="lazy">
                    <h3>iPhone 14</h3>
                    <p>Earn $1.50 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://m.media-amazon.com/images/I/61bK6PMOC3L._AC_SL1500_.jpg" alt="Samsung Galaxy" class="product-image" loading="lazy">
                    <h3>Samsung Galaxy S23</h3>
                    <p>Earn $1.40 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://m.media-amazon.com/images/I/71d7rfSl0wL._AC_SL1500_.jpg" alt="Google Pixel" class="product-image" loading="lazy">
                    <h3>Google Pixel 8</h3>
                    <p>Earn $1.30 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://m.media-amazon.com/images/I/81qOD8EZTjL._AC_SL1500_.jpg" alt="OnePlus" class="product-image" loading="lazy">
                    <h3>OnePlus 11</h3>
                    <p>Earn $1.20 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://m.media-amazon.com/images/I/71gD8WdSlaL._AC_SL1500_.jpg" alt="Xiaomi" class="product-image" loading="lazy">
                    <h3>Xiaomi 13</h3>
                    <p>Earn $1.10 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQdzOGccwAC0p938QXxYncS6q0YwcAX54EyjA&s" alt="Oppo" class="product-image" loading="lazy">
                    <h3>Oppo Find X5</h3>
                    <p>Earn $1.15 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://m.media-amazon.com/images/I/61pUul1oDlL._AC_SL1500_.jpg" alt="Vivo" class="product-image" loading="lazy">
                    <h3>Vivo V27</h3>
                    <p>Earn $1.00 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://m.media-amazon.com/images/I/71GLMJ7TQiL._AC_SL1500_.jpg" alt="Nokia" class="product-image" loading="lazy">
                    <h3>Nokia G60</h3>
                    <p>Earn $0.90 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://m.media-amazon.com/images/I/71d7rfSl0wL._AC_SL1500_.jpg" alt="Motorola" class="product-image" loading="lazy">
                    <h3>Motorola Edge</h3>
                    <p>Earn $1.05 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
            </div>
        </div>

        <!-- Others Category -->
        <div class="product-category" id="others-category">
            <div class="row">
                <div class="col-md-4 product-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQFLFBZVEyNeKohIcaNZ88EM7DegbTL3TQelQ&s" alt="Yoga Mat" class="product-image" loading="lazy">
                    <h3>Yoga Mat</h3>
                    <p>Earn $0.85 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://images-cdn.ubuy.co.in/633cb71d65924c52d54ac9e0-vaupan-business-travel-laptop-backpack.jpg" alt="Backpack" class="product-image" loading="lazy">
                    <h3>Travel Backpack</h3>
                    <p>Earn $1.10 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSjYlC9X7tm56oGbUspjBdJKHJ1MqrwY-h7Ng&s" alt="Watch" class="product-image" loading="lazy">
                    <h3>Smart Watch</h3>
                    <p>Earn $1.20 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://shalomstores.com/wp-content/uploads/2022/09/eda4eafd-6cf0-4681-bde9-bf666759c963.44a73de0a3ab123bc7d02c6d577c98b4.png" alt="Cookware" class="product-image" loading="lazy">
                    <h3>Cookware Set</h3>
                    <p>Earn $1.15 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQojYAcNMdeOX8lMCcKA1jXnoA_ptRLSCG7qg&s" alt="Vacuum" class="product-image" loading="lazy">
                    <h3>Vacuum Cleaner</h3>
                    <p>Earn $1.25 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://i5.walmartimages.com/seo/Canon-EOS-5D-Mark-IV-DSLR-Camera-with-24-105mm-F-4L-II-Lens_761467b2-8369-4e43-bf35-7081f5fd4b87.5eb0e5b2f2866d05f02de5638f409d7b.jpeg" alt="Camera" class="product-image" loading="lazy">
                    <h3>DSLR Camera</h3>
                    <p>Earn $1.40 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://images.ctfassets.net/16nm6vz43ids/6VOypdbEEkUj2DFPYiTqZ2/23f9e68371a728d2a8f95a92f2822a9d/Game_console_choices.jpg?fm=webp&q=65" alt="Gaming" class="product-image" loading="lazy">
                    <h3>Gaming Console</h3>
                    <p>Earn $1.50 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://i5.walmartimages.com/seo/D97-GPS-Drone-with-8K-UHD-Camera-Foldable-Drones-for-Adults-Beginners-RC-Quadcopter-Drone-Brushless-Motor-VR-Mode-GPS-Auto-Follow_8d720195-da77-4e6b-a55e-093164d85efa.0934a43569cb6cef52d77b935a0cf133.jpeg?odnHeight=768&odnWidth=768&odnBg=FFFFFF" alt="Drone" class="product-image" loading="lazy">
                    <h3>Drone</h3>
                    <p>Earn $1.30 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://m.media-amazon.com/images/I/81dKu77j3EL._AC_UF894,1000_QL80_.jpg" alt="Bike" class="product-image" loading="lazy">
                    <h3>Electric Bike</h3>
                    <p>Earn $1.45 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
                <div class="col-md-4 product-card">
                    <img src="https://m.media-amazon.com/images/I/61ITPARP+nS._AC_SL1500_.jpg" alt="Grill" class="product-image" loading="lazy">
                    <h3>Outdoor Grill</h3>
                    <p>Earn $1.20 per advert</p>
                    <a href="/login" class="place-ad">Place Advert</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Footer Section -->
<section class="cta-footer">
    <div class="container">
        <h2 style="color:white;">Ready to Start Earning?</h2>
        <p>Join thousands of advertisers who are making money daily by promoting products on our platform.</p>
        <a href="{{ auth()->check() ? route('home') : route('register') }}" class="cta-btn">
            {{ auth()->check() ? 'Go to Dashboard' : 'Sign Up Now' }}
        </a>
    </div>
</section>

<!-- Zoom Modal -->
<div class="zoom-modal" id="zoomModal">
    <span class="close-btn" id="closeModal">×</span>
    <img id="zoomedImage" src="" alt="Zoomed Product Image">
</div>

<!-- JavaScript for Category Toggle and Zoom Effect -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Category Toggle
        const categoryLinks = document.querySelectorAll('.category-link');
        const productCategories = document.querySelectorAll('.product-category');

        categoryLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const category = this.getAttribute('data-category');

                // Remove active class from all links and categories
                categoryLinks.forEach(l => l.classList.remove('active'));
                productCategories.forEach(c => c.classList.remove('active'));

                // Add active class to clicked link and corresponding category
                this.classList.add('active');
                document.getElementById(`${category}-category`).classList.add('active');

                // Smooth scroll to the products section
                document.querySelector('#products').scrollIntoView({ behavior: 'smooth' });
            });
        });

        // Zoom Effect
        const productImages = document.querySelectorAll('.product-image');
        const zoomModal = document.getElementById('zoomModal');
        const zoomedImage = document.getElementById('zoomedImage');
        const closeModal = document.getElementById('closeModal');

        productImages.forEach(image => {
            image.addEventListener('click', function () {
                zoomedImage.src = this.src;
                zoomModal.classList.add('active');
            });
        });

        closeModal.addEventListener('click', function () {
            zoomModal.classList.remove('active');
        });

        zoomModal.addEventListener('click', function (e) {
            if (e.target === zoomModal) {
                zoomModal.classList.remove('active');
            }
        });
    });
</script>

@endsection