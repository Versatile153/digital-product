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
        max-width: 1300px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Testimonials Section */
    .testimonials-section {
        padding: 100px 0;
        background: #FFFFFF;
        position: relative;
        overflow: hidden;
    }
    .testimonials-section h1 {
        color: #F26A00;
        font-weight: 700;
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        text-align: center;
        text-transform: uppercase;
        margin-bottom: 60px;
        position: relative;
    }
    .testimonials-section h1::after {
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

    /* Testimonial Cards */
    .testimonial-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 30px;
        margin-bottom: 80px;
    }
    .testimonial-card {
        background: #F9FAFB;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        padding: 30px;
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .testimonial-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 40px rgba(242, 106, 0, 0.15);
    }
    .testimonial-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        border: 4px solid #F26A00;
        margin: 0 auto 20px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .testimonial-card:hover .testimonial-avatar {
        transform: scale(1.05);
    }
    .testimonial-quote {
        color: #4B5563;
        font-size: clamp(1rem, 1.5vw, 1.15rem);
        line-height: 1.7;
        margin-bottom: 20px;
        font-style: italic;
        position: relative;
        padding: 0 20px;
    }
    .testimonial-quote::before,
    .testimonial-quote::after {
        color: #F26A00;
        font-size: 2rem;
        position: absolute;
    }
    .testimonial-quote::before {
        content: '“';
        top: -10px;
        left: 0;
    }
    .testimonial-quote::after {
        content: '”';
        bottom: -20px;
        right: 0;
    }
    .testimonial-name {
        color: #1F2937;
        font-weight: 600;
        font-size: clamp(1.25rem, 2vw, 1.5rem);
        margin-bottom: 5px;
    }
    .testimonial-role {
        color: #551A8A;
        font-size: clamp(0.9rem, 1.5vw, 1rem);
        font-weight: 500;
    }

    /* Visual Section */
    .testimonials-visual {
        text-align: center;
        margin: 80px 0;
    }
    .testimonials-image {
        width: 100%;
        max-width: 700px;
        height: auto;
        border-radius: 25px;
        border: 5px solid #F26A00;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
    }
    .testimonials-visual:hover .testimonials-image {
        transform: scale(1.03);
        box-shadow: 0 15px 50px rgba(242, 106, 0, 0.25);
    }

    /* CTA Section */
    .testimonials-cta {
        background: linear-gradient(135deg, #F26A00 0%, #551A8A 100%);
        padding: 60px 40px;
        border-radius: 25px;
        text-align: center;
        color: #FFFFFF;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        position: relative;
        overflow: hidden;
    }
    .cta-overlay {
        position: absolute;
        inset: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23FFFFFF" fill-opacity="0.2" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,208C672,213,768,203,864,192C960,181,1056,171,1152,181.3C1248,192,1344,224,1392,240L1440,256L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path></svg>') no-repeat bottom;
        background-size: cover;
        z-index: 1;
    }
    .cta-content {
        position: relative;
        z-index: 2;
    }
    .testimonials-cta h2 {
        font-weight: 700;
        font-size: clamp(2rem, 4vw, 3rem);
        margin-bottom: 20px;
        text-transform: uppercase;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }
    .testimonials-cta p {
        font-size: clamp(1rem, 2vw, 1.25rem);
        margin-bottom: 30px;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
        opacity: 0.9;
    }
    .cta-btn {
        background: #FFFFFF;
        color: #F26A00;
        padding: 14px 35px;
        border-radius: 50px;
        font-size: 1.2rem;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }
    .cta-btn:hover {
        background: #F26A00;
        color: #FFFFFF;
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(242, 106, 0, 0.4);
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
    .testimonial-card:nth-child(1) { animation-delay: 0.2s; }
    .testimonial-card:nth-child(2) { animation-delay: 0.4s; }
    .testimonial-card:nth-child(3) { animation-delay: 0.6s; }
    .testimonial-card:nth-child(4) { animation-delay: 0.8s; }
    .testimonial-card:nth-child(5) { animation-delay: 1s; }
    .testimonial-card:nth-child(6) { animation-delay: 1.2s; }
    .testimonials-visual { animation-delay: 1.4s; }
    .testimonials-cta { animation-delay: 1.6s; }

    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .testimonial-grid {
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        }
        .testimonials-image {
            max-width: 500px;
        }
    }
    @media (max-width: 768px) {
        .testimonials-section {
            padding: 60px 0;
        }
        .testimonials-section h1 {
            font-size: 2.5rem;
        }
        .testimonial-card {
            padding: 25px;
        }
        .testimonial-avatar {
            width: 80px;
            height: 80px;
        }
        .testimonials-cta {
            padding: 40px 20px;
        }
        .testimonials-image {
            max-width: 400px;
        }
    }
    @media (max-width: 576px) {
        .testimonials-section h1 {
            font-size: 2rem;
        }
        .testimonials-section h1::after {
            width: 80px;
        }
        .testimonial-grid {
            grid-template-columns: 1fr;
        }
        .testimonial-card {
            padding: 20px;
        }
        .testimonial-avatar {
            width: 70px;
            height: 70px;
        }
        .testimonials-cta h2 {
            font-size: 1.75rem;
        }
        .testimonials-cta p {
            font-size: 1rem;
        }
        .cta-btn {
            padding: 12px 25px;
            font-size: 1rem;
        }
        .testimonials-image {
            max-width: 300px;
        }
    }
</style>

<!-- Testimonials Section -->
<section id="testimonials" class="testimonials-section">
    <div class="container">
        <h1 class="fade-in">What Our Users Say</h1>

        <!-- Testimonial Grid -->
        <div class="testimonial-grid">
            <!-- Testimonial 1 -->
            <div class="testimonial-card fade-in">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/d/d9/United_Nations_Deputy_Secretary_General_Amina_Mohammed_in_2023_-_%28cropped%29.jpg/1200px-United_Nations_Deputy_Secretary_General_Amina_Mohammed_in_2023_-_%28cropped%29.jpg" alt="Aisha" class="testimonial-avatar" loading="lazy">
                <p class="testimonial-quote">
                    DigitalOnlineProducts transformed my side hustle into a full-time income. The returns are incredible, and the support team is top-notch!
                </p>
                <h3 class="testimonial-name">Aisha Okonkwo</h3>
                <p class="testimonial-role">Entrepreneur</p>
            </div>
            <!-- Testimonial 2 -->
            <div class="testimonial-card fade-in">
                <img src="https://media.istockphoto.com/id/1308053024/photo/portrait-of-a-smiling-woman-selling-onions-on-market.jpg?s=612x612&w=0&k=20&c=eHdjuzcUqk7KnhV9NdfVQTKbN4uSprEn2muzVfSRbdI=" alt="James" class="testimonial-avatar" loading="lazy">
                <p class="testimonial-quote">
                    I started with just ₦2,000 and saw profits in days. The referral program is a game-changer—highly recommend this platform!
                </p>
                <h3 class="testimonial-name">James Adebayo</h3>
                <p class="testimonial-role">Freelancer</p>
            </div>
            <!-- Testimonial 3 -->
            <div class="testimonial-card fade-in">
                <img src="https://contentfac.com/wp-content/uploads/african-american-business-woman-working-computer-bar.jpg" alt="Fatima" class="testimonial-avatar" loading="lazy">
                <p class="testimonial-quote">
                    The ease of setting up my store and earning consistent returns is unmatched. This is the future of online business!
                </p>
                <h3 class="testimonial-name">Fatima Yusuf</h3>
                <p class="testimonial-role">Business Owner</p>
            </div>
            <!-- Testimonial 4 -->
            <div class="testimonial-card fade-in">
                <img src="https://t3.ftcdn.net/jpg/03/82/02/18/360_F_382021894_YgVpXsRuwFr6lbSqa4uSzDiR9YLqqdtF.jpg" alt="Chinedu" class="testimonial-avatar" loading="lazy">
                <p class="testimonial-quote">
                    I was skeptical at first, but the platform delivered beyond my expectations. Withdrawals are fast and reliable!
                </p>
                <h3 class="testimonial-name">Chinedu Eze</h3>
                <p class="testimonial-role">Student</p>
            </div>
            <!-- Testimonial 5 -->
            <div class="testimonial-card fade-in">
                <img src="https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=150&q=80" alt="Ngozi" class="testimonial-avatar" loading="lazy">
                <p class="testimonial-quote">
                    A fantastic way to earn passive income. The community and resources make it easy for beginners like me.
                </p>
                <h3 class="testimonial-name">Ngozi Obi</h3>
                <p class="testimonial-role">Teacher</p>
            </div>
            <!-- Testimonial 6 -->
            <div class="testimonial-card fade-in">
                <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=150&q=80" alt="Tunde" class="testimonial-avatar" loading="lazy">
                <p class="testimonial-quote">
                    The best investment I’ve made this year. Quick setup, great profits, and a supportive team!
                </p>
                <h3 class="testimonial-name">Tunde Lawal</h3>
                <p class="testimonial-role">Marketer</p>
            </div>
        </div>

        <!-- Visual Section -->
        <div class="testimonials-visual fade-in">
            <img src="https://static.wixstatic.com/media/e8698b_a0aa01031bc74d338f93ddb499995b5d~mv2.png/v1/fill/w_587,h_1080,al_c,q_90,enc_avif,quality_auto/e8698b_a0aa01031bc74d338f93ddb499995b5d~mv2.png" alt="Testimonials Illustration" class="testimonials-image" loading="lazy">
        </div>

        <!-- CTA Section -->
        <div class="testimonials-cta fade-in">
            <div class="cta-overlay"></div>
            <div class="cta-content">
                <h2>Join Our Success Stories</h2>
                <p>Ready to experience the benefits of DigitalOnlineProducts? Start your journey today!</p>
                <a href="{{ route('register') }}" class="cta-btn">Get Started</a>
            </div>
        </div>
    </div>
</section>
@endsection