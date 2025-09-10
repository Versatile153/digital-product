@extends('layouts.app')

@section('content')

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<style>
    /* Why Us Section */
    .whyus-section {
        padding: 5rem 0;
        background: linear-gradient(135deg, #F9FAFB 0%, #E5E7EB 100%);
        margin-top:3rem;
    }
    .whyus-container {
        max-width: 1300px;
        margin: 0 auto;
        padding: 0 15px;
    }
    .section-title {
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 800;
        color: #1F2937;
        text-align: center;
        margin-bottom: 3rem;
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 1rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .section-title i {
        color: #F26A00;
        font-size: 2.5rem;
        animation: bounce 2s infinite ease-in-out;
    }
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -0.75rem;
        width: 100px;
        height: 4px;
        background: linear-gradient(90deg, #F26A00, #ff8c00);
        border-radius: 2px;
    }

    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, #F26A00 0%, #FFD700 100%);
        padding: 4rem 2rem;
        border-radius: 25px;
        box-shadow: 0 15px 40px rgba(242, 106, 0, 0.3);
        margin-bottom: 4rem;
        position: relative;
        overflow: hidden;
        color: #fff;
        text-align: center;
    }
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('data:image/svg+xml,<svg viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="1"><path d="M12 2v20M2 12h20"/></svg>') repeat;
        z-index: 0;
    }
    .hero-section h2 {
        font-size: clamp(2.25rem, 4vw, 3.5rem);
        font-weight: 800;
        margin-bottom: 1.5rem;
        position: relative;
        z-index: 1;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }
    .hero-section p {
        font-size: clamp(1.125rem, 2vw, 1.5rem);
        margin-bottom: 2rem;
        position: relative;
        z-index: 1;
    }
    .hero-content {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 2rem;
        flex-wrap: wrap;
    }
    .hero-image {
        width: 400px;
        height: 300px;
        object-fit: cover;
        border-radius: 15px;
        border: 4px solid #fff;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease;
    }
    .hero-image:hover {
        transform: scale(1.05);
    }
    .hero-cta {
        padding: 1rem 2rem;
        background: #1F2937;
        color: #FFD700;
        border-radius: 30px;
        font-weight: 700;
        font-size: 1.25rem;
        text-decoration: none;
        transition: background 0.3s ease, transform 0.3s ease;
        position: relative;
        z-index: 1;
    }
    .hero-cta:hover {
        background: #FFD700;
        color: #1F2937;
        transform: scale(1.1);
    }

    /* Benefits Section */
    .benefits-section {
        margin-bottom: 4rem;
    }
    .benefits-title {
        font-size: clamp(1.75rem, 3vw, 2.25rem);
        font-weight: 700;
        color: #1F2937;
        margin-bottom: 2rem;
        position: relative;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .benefits-title i {
        color: #F26A00;
        font-size: 2rem;
        animation: pulse 2s infinite ease-in-out;
    }
    .benefits-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }
    .benefit-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        padding: 2rem;
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .benefit-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 36px rgba(242, 106, 0, 0.2);
    }
    .benefit-icon {
        font-size: 3rem;
        color: #F26A00;
        margin-bottom: 1rem;
        transition: transform 0.3s ease;
    }
    .benefit-card:hover .benefit-icon {
        transform: scale(1.2);
    }
    .benefit-title {
        font-size: clamp(1.25rem, 2vw, 1.5rem);
        font-weight: 600;
        color: #1F2937;
        margin-bottom: 0.75rem;
    }
    .benefit-desc {
        font-size: clamp(0.875rem, 1.5vw, 1rem);
        color: #6B7280;
        margin-bottom: 1rem;
    }
    .cta-btn {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        background: #F26A00;
        color: #fff;
        border: none;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.3s ease, transform 0.3s ease;
    }
    .cta-btn:hover {
        background: #e55a00;
        transform: scale(1.05);
    }

    /* Final CTA Section */
    .cta-section {
        background: linear-gradient(135deg, #1F2937 0%, #374151 100%);
        padding: 4rem 2rem;
        border-radius: 25px;
        text-align: center;
        color: #fff;
        margin-bottom: 4rem;
    }
    .cta-section h2 {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        margin-bottom: 1.5rem;
    }
    .cta-section p {
        font-size: clamp(1rem, 1.5vw, 1.25rem);
        margin-bottom: 2rem;
    }

    /* Animations */
    .fade-in {
        animation: fadeIn 1s ease-out;
    }
    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .hero-content {
            flex-direction: column;
            gap: 1.5rem;
        }
        .hero-image {
            width: 300px;
            height: 200px;
        }
    }
    @media (max-width: 768px) {
        .whyus-section {
            padding: 3rem 0;
        }
        .benefits-grid {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        .benefit-card {
            padding: 1.5rem;
        }
        .hero-section, .cta-section {
            padding: 2rem;
        }
    }
    @media (max-width: 576px) {
        .section-title {
            font-size: 2rem;
        }
        .benefits-title {
            font-size: 1.5rem;
        }
        .benefits-grid {
            grid-template-columns: 1fr;
        }
        .benefit-icon {
            font-size: 2.5rem;
        }
        .cta-btn, .hero-cta {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        .hero-image {
            width: 250px;
            height: 150px;
        }
    }
</style>

<!-- Why Us Section -->
<section class="whyus-section">
    <div class="whyus-container">
        <!-- Main Title -->
        <h1 class="section-title fade-in">
            <i class="fas fa-star"></i> Why Choose Us?
        </h1>

        <!-- Hero Section -->
        <div class="hero-section fade-in">
            <h2>Unmatched E-Commerce Opportunities</h2>
            <p>Discover why Digital Online Products is the ultimate platform for earning through adverts.</p>
            <div class="hero-content">
                <img src="https://www.smefinanceforum.org/sites/default/files/styles/sm_size_480x340/public/shutterstock_1897733392r.jpg?itok=ZOnhUdR5" alt="E-Commerce" class="hero-image">
                <a href="#" class="hero-cta">Learn More</a>
            </div>
        </div>

        <!-- Key Benefits Section -->
        <div class="benefits-section fade-in">
            <h2 class="benefits-title"><i class="fas fa-check-circle"></i> Our Key Benefits</h2>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <i class="fas fa-globe benefit-icon"></i>
                    <h3 class="benefit-title">Sell Anywhere, Anytime</h3>
                    <p class="benefit-desc">Use online stores, websites, or social channels like Facebook and WhatsApp to reach customers globally.</p>
                    <a href="#" class="cta-btn">Join Now</a>
                </div>
                <div class="benefit-card">
                    <i class="fas fa-money-bill-wave benefit-icon"></i>
                    <h3 class="benefit-title">Daily Payouts</h3>
                    <p class="benefit-desc">Get paid every day for your efforts—no delays, just consistent earnings.</p>
                    <a href="#" class="cta-btn">Join Now</a>
                </div>
                <div class="benefit-card">
                    <i class="fas fa-box-open benefit-icon"></i>
                    <h3 class="benefit-title">No Inventory Hassle</h3>
                    <p class="benefit-desc">Focus on selling without managing physical stock—we handle it all.</p>
                    <a href="#" class="cta-btn">Join Now</a>
                </div>
                <div class="benefit-card">
                    <i class="fas fa-users benefit-icon"></i>
                    <h3 class="benefit-title">Lucrative Referrals</h3>
                    <p class="benefit-desc">Boost your income by inviting others to join our thriving community.</p>
                    <a href="#" class="cta-btn">Join Now</a>
                </div>
                <div class="benefit-card">
                    <i class="fas fa-chart-line benefit-icon"></i>
                    <h3 class="benefit-title">Trending Products</h3>
                    <p class="benefit-desc">Access a diverse range of high-demand items to maximize your profits.</p>
                    <a href="#" class="cta-btn">Join Now</a>
                </div>
                <div class="benefit-card">
                    <i class="fas fa-lock benefit-icon"></i>
                    <h3 class="benefit-title">Secure Platform</h3>
                    <p class="benefit-desc">Enjoy peace of mind with our reliable and secure e-commerce system.</p>
                    <a href="#" class="cta-btn">Join Now</a>
                </div>
            </div>
        </div>

        <!-- Final CTA Section -->
        <div class="cta-section fade-in">
            <h2>Ready to Succeed?</h2>
            <p>Join Digital Online Products and start earning with the best in e-commerce today!</p>
            <a href="#" class="hero-cta">Get Started Now</a>
        </div>
    </div>
</section>

@endsection