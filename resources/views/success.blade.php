@extends('layouts.app')

@section('content')
<style>
    /* Base Styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    body {
        background: linear-gradient(135deg, #F9FAFB 0%, #EDE9FE 100%);
        color: #1F2937;
        font-family: 'Poppins', sans-serif;
        line-height: 1.6;
        overflow-x: hidden;
    }
    .container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Success Stories Section */
    .success-section {
        padding: 100px 0;
        background: #FFFFFF;
        position: relative;
    }
    .section-title {
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        font-weight: 700;
        color: #F26A00;
        text-align: center;
        margin-bottom: 60px;
        text-transform: uppercase;
        letter-spacing: 1px;
        position: relative;
    }
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 5px;
        background: #551A8A;
        border-radius: 3px;
    }
    .section-title svg {
        width: 40px;
        height: 40px;
        fill: #551A8A;
        margin-right: 10px;
        vertical-align: middle;
    }

    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, #F26A00 0%, #551A8A 100%);
        padding: 60px 40px;
        border-radius: 25px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        margin-bottom: 80px;
        position: relative;
        color: #FFFFFF;
        text-align: center;
        overflow: hidden;
        clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
    }
    .hero-overlay {
        position: absolute;
        inset: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23FFFFFF" fill-opacity="0.2" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,208C672,213,768,203,864,192C960,181,1056,171,1152,181.3C1248,192,1344,224,1392,240L1440,256L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path></svg>') no-repeat bottom;
        background-size: cover;
        z-index: 1;
    }
    .hero-content {
        position: relative;
        z-index: 2;
    }
    .hero-section h2 {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }
    .hero-section p {
        font-size: clamp(1rem, 2vw, 1.25rem);
        margin-bottom: 30px;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
        opacity: 0.9;
    }
    .hero-story {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 40px;
        flex-wrap: wrap;
    }
    .hero-image {
        width: 320px;
        height: 320px;
        object-fit: cover;
        border-radius: 50%;
        border: 5px solid #FFFFFF;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        transition: transform 0.4s ease;
    }
    .hero-image:hover {
        transform: scale(1.05);
    }
    .hero-cta {
        padding: 14px 35px;
        background: #FFFFFF;
        color: #F26A00;
        border-radius: 50px;
        font-size: 1.2rem;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }
    .hero-cta:hover {
        background: #F26A00;
        color: #FFFFFF;
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(242, 106, 0, 0.4);
    }

    /* Stories Section */
    .stories-category {
        margin-bottom: 60px;
    }
    .category-title {
        font-size: clamp(1.75rem, 3vw, 2.25rem);
        font-weight: 700;
        color: #551A8A;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .category-title svg {
        width: 30px;
        height: 30px;
        fill: #F26A00;
    }
    .story-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
    }
    .story-card {
        background: #F9FAFB;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        padding: 30px;
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .story-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
    }
    .story-image {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        margin-bottom: 20px;
        border: 3px solid #F26A00;
        transition: transform 0.3s ease;
    }
    .story-card:hover .story-image {
        transform: scale(1.05);
    }
    .story-name {
        font-size: clamp(1.25rem, 2vw, 1.5rem);
        font-weight: 600;
        color: #1F2937;
        margin-bottom: 10px;
    }
    .story-earnings {
        font-size: clamp(1rem, 1.5vw, 1.2rem);
        color: #F26A00;
        font-weight: 600;
        margin-bottom: 15px;
    }
    .story-testimonial {
        font-size: clamp(0.9rem, 1.5vw, 1rem);
        color: #4B5563;
        font-style: italic;
        margin-bottom: 20px;
    }
    .cta-btn {
        display: inline-block;
        padding: 10px 25px;
        background: #F26A00;
        color: #FFFFFF;
        border-radius: 25px;
        font-size: 1rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .cta-btn:hover {
        background: #E55A00;
        transform: scale(1.05);
    }

    /* Final CTA Section */
    .cta-section {
        background: linear-gradient(135deg, #551A8A 0%, #7C3AED 100%);
        padding: 60px 40px;
        border-radius: 25px;
        text-align: center;
        color: #FFFFFF;
        margin-bottom: 80px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    }
    .cta-section h2 {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        margin-bottom: 20px;
    }
    .cta-section p {
        font-size: clamp(1rem, 2vw, 1.25rem);
        margin-bottom: 30px;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
        opacity: 0.9;
    }

    /* Animations */
    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .fade-in {
        opacity: 0;
        animation: fadeIn 0.8s ease-out forwards;
    }
    .hero-section { animation-delay: 0.2s; }
    .stories-category:nth-child(2) { animation-delay: 0.4s; }
    .stories-category:nth-child(3) { animation-delay: 0.6s; }
    .cta-section { animation-delay: 0.8s; }

    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .hero-story {
            flex-direction: column;
            gap: 30px;
        }
        .hero-image {
            width: 260px;
            height: 260px;
        }
        .story-grid {
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        }
    }
    @media (max-width: 768px) {
        .success-section {
            padding: 60px 0;
        }
        .section-title {
            font-size: 2.5rem;
        }
        .hero-section, .cta-section {
            padding: 40px 20px;
        }
        .hero-image {
            width: 220px;
            height: 220px;
        }
        .story-image {
            width: 120px;
            height: 120px;
        }
        .story-card {
            padding: 20px;
        }
    }
    @media (max-width: 576px) {
        .section-title {
            font-size: 2rem;
        }
        .section-title svg {
            width: 30px;
            height: 30px;
        }
        .category-title {
            font-size: 1.75rem;
        }
        .category-title svg {
            width: 25px;
            height: 25px;
        }
        .hero-section h2, .cta-section h2 {
            font-size: 1.75rem;
        }
        .hero-section p, .cta-section p {
            font-size: 1rem;
        }
        .hero-image {
            width: 180px;
            height: 180px;
        }
        .hero-cta {
            padding: 12px 25px;
            font-size: 1rem;
        }
        .story-grid {
            grid-template-columns: 1fr;
        }
        .story-image {
            width: 100px;
            height: 100px;
        }
        .cta-btn {
            padding: 8px 20px;
            font-size: 0.9rem;
        }
    }
</style>

<!-- Success Stories Section -->
<section class="success-section">
    <div class="container">
        <!-- Main Title -->
        <h1 class="section-title fade-in">
            <svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm0 18a8 8 0 1 1 8-8 8 8 0 0 1-8 8zm4-9h-3V8h-2v3H8v2h3v3h2v-3h3z"/></svg>
            Success Stories
        </h1>

        <!-- Hero Section -->
        <div class="hero-section fade-in">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <h2>Meet Our Top Earner</h2>
                <p>Amina turned her passion into profit, earning over ₦1,000,000 in just 6 months with DOP!</p>
                <div class="hero-story">
                    <img src="https://www.sfconsulting.com.my/wp-content/uploads/2020/06/Business-plan-in-Malaysia.png" alt="Amina" class="hero-image" loading="lazy">
                    <a href="/register" class="hero-cta">Start Your Journey</a>
                </div>
            </div>
        </div>

        <!-- Entrepreneurs Category -->
        <div class="stories-category fade-in">
            <h2 class="category-title">
                <svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm3 15h-2v-2h-2v2H9v-3h6zm0-5H9V7h6z"/></svg>
                Entrepreneurs
            </h2>
            <div class="story-grid">
                <div class="story-card">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/d/d9/United_Nations_Deputy_Secretary_General_Amina_Mohammed_in_2023_-_%28cropped%29.jpg/1200px-United_Nations_Deputy_Secretary_General_Amina_Mohammed_in_2023_-_%28cropped%29.jpg" alt="Amina" class="story-image" loading="lazy">
                    <h3 class="story-name">Amina K.</h3>
                    <p class="story-earnings">Earned ₦10,000+</p>
                    <p class="story-testimonial">"DOP gave me the tools to build a thriving business from home."</p>
                    <a href="/register" class="cta-btn">Join Now</a>
                </div>
                <div class="story-card">
                    <img src="https://media.istockphoto.com/id/1308053024/photo/portrait-of-a-smiling-woman-selling-onions-on-market.jpg?s=612x612&w=0&k=20&c=eHdjuzcUqk7KnhV9NdfVQTKbN4uSprEn2muzVfSRbdI=" alt="James" class="story-image" loading="lazy">
                    <h3 class="story-name">James O.</h3>
                    <p class="story-earnings">Earned ₦50,000+</p>
                    <p class="story-testimonial">"The referral system boosted my income beyond expectations!"</p>
                    <a href="/register" class="cta-btn">Join Now</a>
                </div>
                <div class="story-card">
                    <img src="https://img.freepik.com/premium-photo/young-african-female-fruit-seller-blue-apron-standing-front-fruit-stand_536628-1299.jpg?semt=ais_hybrid" alt="Sarah" class="story-image" loading="lazy">
                    <h3 class="story-name">Sarah M.</h3>
                    <p class="story-earnings">Earned ₦3,500+</p>
                    <p class="story-testimonial">"Selling trending products has never been easier."</p>
                    <a href="/register" class="cta-btn">Join Now</a>
                </div>
                <div class="story-card">
                    <img src="https://t3.ftcdn.net/jpg/03/82/02/18/360_F_382021894_YgVpXsRuwFr6lbSqa4uSzDiR9YLqqdtF.jpg" alt="Chinedu" class="story-image" loading="lazy">
                    <h3 class="story-name">Chinedu A.</h3>
                    <p class="story-earnings">Earned ₦7,000+</p>
                    <p class="story-testimonial">"I turned my side hustle into a full-time income."</p>
                    <a href="/register" class="cta-btn">Join Now</a>
                </div>
            </div>
        </div>

        <!-- Small Business Owners Category -->
        <div class="stories-category fade-in">
            <h2 class="category-title">
                <svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm5 16h-2v-2h-2v2H7v-3h10zm0-5H7V7h10z"/></svg>
                Small Business Owners
            </h2>
            <div class="story-grid">
                <div class="story-card">
                    <img src="https://contentfac.com/wp-content/uploads/african-american-business-woman-working-computer-bar.jpg" alt="Fatima" class="story-image" loading="lazy">
                    <h3 class="story-name">Fatima B.</h3>
                    <p class="story-earnings">Earned ₦4,200+</p>
                    <p class="story-testimonial">"Daily payouts keep my business growing."</p>
                    <a href="/register" class="cta-btn">Join Now</a>
                </div>
                <div class="story-card">
                    <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=150&q=80" alt="Michael" class="story-image" loading="lazy">
                    <h3 class="story-name">Michael T.</h3>
                    <p class="story-earnings">Earned ₦6,800+</p>
                    <p class="story-testimonial">"No inventory, just profits—what a game changer!"</p>
                    <a href="/register" class="cta-btn">Join Now</a>
                </div>
                <div class="story-card">
                    <img src="https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=150&q=80" alt="Ngozi" class="story-image" loading="lazy">
                    <h3 class="story-name">Ngozi E.</h3>
                    <p class="story-earnings">Earned ₦2,900+</p>
                    <p class="story-testimonial">"This platform simplified my sales process."</p>
                    <a href="/register" class="cta-btn">Join Now</a>
                </div>
                <div class="story-card">
                    <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=150&q=80" alt="David" class="story-image" loading="lazy">
                    <h3 class="story-name">David L.</h3>
                    <p class="story-earnings">Earned ₦5,500+</p>
                    <p class="story-testimonial">"Earning daily has transformed my finances."</p>
                    <a href="/register" class="cta-btn">Join Now</a>
                </div>
            </div>
        </div>

        <!-- Final CTA Section -->
        <div class="cta-section fade-in">
            <h2>Write Your Success Story</h2>
            <p>Join Digital Online Products and turn your dreams into earnings today!</p>
            <a href="/register" class="hero-cta">Get Started Now</a>
        </div>
    </div>
</section>
@endsection