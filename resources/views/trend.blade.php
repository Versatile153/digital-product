@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS -->

<!-- Font Awesome for Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<style>
    /* Trends Section */
    .trends-section {
        padding: 5rem 0;
        background: linear-gradient(135deg, #F9FAFB 0%, #E5E7EB 100%);
        margin-top:3rem;
    }
    .trends-container {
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
    .hero-trend {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 2rem;
        flex-wrap: wrap;
    }
    .hero-image {
        width: 350px;
        height: 350px;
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

    /* Category Section */
    .trend-category {
        margin-bottom: 4rem;
    }
    .category-title {
        font-size: clamp(1.75rem, 3vw, 2.25rem);
        font-weight: 700;
        color: #1F2937;
        margin-bottom: 2rem;
        position: relative;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .category-title i {
        color: #F26A00;
        font-size: 2rem;
        animation: pulse 2s infinite ease-in-out;
    }
    .trend-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }
    .trend-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        padding: 1.5rem;
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .trend-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 36px rgba(242, 106, 0, 0.2);
    }
    .trend-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 15px;
        margin-bottom: 1rem;
        transition: transform 0.3s ease;
    }
    .trend-card:hover .trend-image {
        transform: scale(1.05);
    }
    .trend-title {
        font-size: clamp(1.25rem, 2vw, 1.5rem);
        font-weight: 600;
        color: #1F2937;
        margin-bottom: 0.75rem;
    }
    .trend-earnings {
        font-size: clamp(1rem, 1.5vw, 1.25rem);
        color: #F26A00;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }
    .trend-desc {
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
        .hero-trend {
            flex-direction: column;
            gap: 1.5rem;
        }
        .hero-image {
            width: 250px;
            height: 250px;
        }
    }
    @media (max-width: 768px) {
        .trends-section {
            padding: 3rem 0;
        }
        .trend-grid {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        .trend-card {
            padding: 1rem;
        }
        .trend-image {
            height: 150px;
        }
        .hero-section, .cta-section {
            padding: 2rem;
        }
    }
    @media (max-width: 576px) {
        .section-title {
            font-size: 2rem;
        }
        .category-title {
            font-size: 1.5rem;
        }
        .trend-grid {
            grid-template-columns: 1fr;
        }
        .trend-image {
            height: 120px;
        }
        .cta-btn, .hero-cta {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        .hero-image {
            width: 200px;
            height: 200px;
        }
    }
</style>

<!-- Trends Section -->
<section class="trends-section">
    <div class="trends-container">
        <!-- Main Title -->
        <h1 class="section-title fade-in">
            <i class="fas fa-fire"></i> Latest Trends
        </h1>

        <!-- Hero Section -->
        <div class="hero-section fade-in">
            <h2>Top Trending Advert</h2>
            <p>Earn big by promoting this premium smartphone—limited stock available!</p>
            <div class="hero-trend">
                <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=350&q=80" alt="Smartphone" class="hero-image">
                <a href="#" class="hero-cta">Place Advert Now</a>
            </div>
        </div>

        <!-- Trending Food Items -->
        <div class="trend-category fade-in">
            <h2 class="category-title"><i class="fas fa-utensils"></i> Trending Food Items</h2>
            <div class="trend-grid">
                <div class="trend-card">
                    <img src="https://felixabeshop.com/wp-content/uploads/2024/05/Cassava-roots.jpg" alt="Cassava" class="trend-image">
                    <h3 class="trend-title">Cassava</h3>
                    <p class="trend-earnings">Earn $0.50 per sale</p>
                    <p class="trend-desc">High-demand staple food with consistent sales.</p>
                    <a href="#" class="cta-btn">Place Advert</a>
                </div>
                <div class="trend-card">
                    <img src="https://www.adamafro.co.uk/cdn/shop/files/GTstockfishboneless_1edf4f1e-8b99-469d-bbea-1c83b8cc5aae-570x570.jpg?v=1720681616" alt="Stock Fish" class="trend-image">
                    <h3 class="trend-title">Stock Fish</h3>
                    <p class="trend-earnings">Earn $1.00 per sale</p>
                    <p class="trend-desc">Popular seafood trending in multiple markets.</p>
                    <a href="#" class="cta-btn">Place Advert</a>
                </div>
                <div class="trend-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQQDsVVnI3Cjr2JARr1rbttUCy-PP3JWdukFg&s" alt="Plantain" class="trend-image">
                    <h3 class="trend-title">Plantain</h3>
                    <p class="trend-earnings">Earn $0.30 per sale</p>
                    <p class="trend-desc">Fast-moving item with growing popularity.</p>
                    <a href="#" class="cta-btn">Place Advert</a>
                </div>
                <div class="trend-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQkbOoQ3p-EZSGPtBMQ1jRFPoUSiO5-dKxIbg&s" alt="Yam" class="trend-image">
                    <h3 class="trend-title">Yam</h3>
                    <p class="trend-earnings">Earn $0.40 per sale</p>
                    <p class="trend-desc">Seasonal favorite with high earning potential.</p>
                    <a href="#" class="cta-btn">Place Advert</a>
                </div>
            </div>
        </div>

        <!-- Trending Home Appliances -->
        <div class="trend-category fade-in">
            <h2 class="category-title"><i class="fas fa-home"></i> Trending Home Appliances</h2>
            <div class="trend-grid">
                <div class="trend-card">
                    <img src="https://res.cloudinary.com/sharkninja-na/image/upload/c_fit,h_600,w_600/v1/SharkNinja-NA/TB201C_07?_a=BAKAACDX0" alt="Blender" class="trend-image">
                    <h3 class="trend-title">Blender</h3>
                    <p class="trend-earnings">Earn $2.00 per sale</p>
                    <p class="trend-desc">Top-rated kitchen appliance trending now.</p>
                    <a href="#" class="cta-btn">Place Advert</a>
                </div>
                <div class="trend-card">
                    <img src="https://ng.jumia.is/unsafe/fit-in/500x500/filters:fill(white)/product/45/272858/1.jpg?4989" alt="Microwave Oven" class="trend-image">
                    <h3 class="trend-title">Microwave Oven</h3>
                    <p class="trend-earnings">Earn $5.00 per sale</p>
                    <p class="trend-desc">High-demand item for modern homes.</p>
                    <a href="#" class="cta-btn">Place Advert</a>
                </div>
                <div class="trend-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTtpJ5t5BGyH57mjmi-xZFnvBA3pcgmH_6FPw&s" alt="Electric Kettle" class="trend-image">
                    <h3 class="trend-title">Electric Kettle</h3>
                    <p class="trend-earnings">Earn $1.50 per sale</p>
                    <p class="trend-desc">Essential appliance with steady sales.</p>
                    <a href="#" class="cta-btn">Place Advert</a>
                </div>
                <div class="trend-card">
                    <img src="https://ng.jumia.is/unsafe/fit-in/500x500/filters:fill(white)/product/52/3876192/1.jpg?1327" alt="Toaster" class="trend-image">
                    <h3 class="trend-title">Toaster</h3>
                    <p class="trend-earnings">Earn $1.00 per sale</p>
                    <p class="trend-desc">Trending breakfast companion.</p>
                    <a href="#" class="cta-btn">Place Advert</a>
                </div>
            </div>
        </div>

        <!-- Trending Electronics -->
        <div class="trend-category fade-in">
            <h2 class="category-title"><i class="fas fa-plug"></i> Trending Electronics</h2>
            <div class="trend-grid">
                <div class="trend-card">
                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=300&q=80" alt="Headphones" class="trend-image">
                    <h3 class="trend-title">Headphones</h3>
                    <p class="trend-earnings">Earn $3.00 per sale</p>
                    <p class="trend-desc">Hot audio accessory in high demand.</p>
                    <a href="#" class="cta-btn">Place Advert</a>
                </div>
                <div class="trend-card">
                    <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=300&q=80" alt="Smartphone" class="trend-image">
                    <h3 class="trend-title">Smartphone</h3>
                    <p class="trend-earnings">Earn $10.00 per sale</p>
                    <p class="trend-desc">Top trending gadget this season.</p>
                    <a href="#" class="cta-btn">Place Advert</a>
                </div>
                <div class="trend-card">
                    <img src="https://media.wired.com/photos/66d4713537f07a518551fdd7/4:3/w_1732,h_1299,c_limit/How%20to%20Buy%20A%20Laptop%20Abstract%20Background%20%20082024%20SOURCE.jpg" alt="Laptop" class="trend-image">
                    <h3 class="trend-title">Laptop</h3>
                    <p class="trend-earnings">Earn $20.00 per sale</p>
                    <p class="trend-desc">Premium device with massive earning potential.</p>
                    <a href="#" class="cta-btn">Place Advert</a>
                </div>
                <div class="trend-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSjYlC9X7tm56oGbUspjBdJKHJ1MqrwY-h7Ng&s" alt="Smartwatch" class="trend-image">
                    <h3 class="trend-title">Smartwatch</h3>
                    <p class="trend-earnings">Earn $5.00 per sale</p>
                    <p class="trend-desc">Wearable tech trending worldwide.</p>
                    <a href="#" class="cta-btn">Place Advert</a>
                </div>
            </div>
        </div>

        <!-- Final CTA Section -->
        <div class="cta-section fade-in">
            <h2>Earn More with Trends</h2>
            <p>Place adverts for the hottest products and watch your earnings soar!</p>
            <a href="#" class="hero-cta">Start Earning Now</a>
        </div>
    </div>
</section>

@endsection