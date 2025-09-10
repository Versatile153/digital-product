@extends("layouts.app")

@section("content")
<!-- Consolidated Lightweight CSS -->
<style>
    /* Base Styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    body {
        background: #1a0b2e; /* Deep starry purple */
        color: #fff;
        font-family: 'Arial', sans-serif;
    }

    /* Hero Section */
    .hero {
        position: relative;
        padding: 80px 0; /* Reduced padding */
        min-height: 70vh; /* Slightly shorter */
        display: flex;
        align-items: center;
        overflow: hidden;
        background: linear-gradient(135deg, #4b1e8e 0%, #ff8c00 100%); /* Magical gradient */
    }
    .hero-background {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle at center, rgba(255, 215, 0, 0.1), transparent 70%);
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
        font-size: 2.5rem; /* Slightly smaller */
        font-weight: 700;
        margin-bottom: 15px;
        color: #ffd700; /* Glowing gold */
        text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
    }
    .hero-content h2 {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 10px;
        color: #fff;
    }
    .hero-content p {
        font-size: 1rem;
        line-height: 1.5;
        margin-bottom: 20px;
        color: #e0d4ff; /* Light purple */
    }
    .cta-btn {
        background: #ff8c00;
        color: #fff;
        padding: 12px 25px; /* Smaller padding */
        border: none;
        border-radius: 25px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.2s ease;
    }
    .cta-btn:hover {
        transform: scale(1.05);
    }
    .hero-visuals {
        flex: 1;
        max-width: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .hero-svg {
        width: 200px; /* Smaller SVG */
        height: 200px;
        filter: drop-shadow(0 0 5px #ffd700);
    }

    /* How It Works Section */
    .how-it-works {
        padding: 80px 0; /* Reduced padding */
        background: #2a1547; /* Darker mystical tone */
        text-align: center;
        position: relative;
    }
    .how-it-works h2 {
        color: #ffd700;
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 40px;
    }
    .step-card {
        padding: 25px; /* Reduced padding */
        margin: 20px 0;
        background: rgba(255, 255, 255, 0.1); /* Glass-like effect */
        border-radius: 15px;
        backdrop-filter: blur(5px);
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.5s ease;
    }
    .step-card.active {
        opacity: 1;
        transform: translateY(0);
    }
    .step-image {
        width: 120px; /* Smaller images */
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 15px;
        border: 2px solid #ffd700;
    }
    .step-icon {
        width: 40px;
        height: 40px;
        fill: #ff8c00;
        margin-bottom: 15px;
    }
    .step-card h3 {
        color: #fff;
        font-weight: 600;
        font-size: 1.3rem;
        margin-bottom: 10px;
    }
    .step-card p {
        color: #e0d4ff;
        font-size: 0.9rem;
    }

    /* Products Section */
    .products-section {
        padding: 80px 0;
        background: linear-gradient(135deg, #3c1a6b 0%, #2a1547 100%);
        text-align: center;
    }
    .products-section h2 {
        color: #ffd700;
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 40px;
    }
    .product-card {
        padding: 20px; /* Reduced padding */
        margin: 15px 0;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        border: 1px solid #ffd700;
        transition: transform 0.2s ease;
    }
    .product-card:hover {
        transform: translateY(-5px);
    }
    .product-card .product-image {
        width: 150px; /* Smaller images */
        height: 150px;
        border-radius: 10px;
        object-fit: cover;
        margin-bottom: 15px;
    }
    .product-card h3 {
        color: #fff;
        font-weight: 600;
        font-size: 1.2rem;
        margin-bottom: 10px;
    }
    .product-card p {
        color: #e0d4ff;
        font-size: 0.9rem;
        margin-bottom: 15px;
    }
    .place-ad {
        background: #ff8c00;
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.2s ease;
    }
    .place-ad:hover {
        transform: scale(1.05);
    }

    /* FAQ Section */
    .faq {
        padding: 80px 0;
        background: #2a1547;
        text-align: center;
    }
    .faq h2 {
        color: #ffd700;
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 30px;
    }
    .faq-icon {
        width: 50px;
        height: 50px;
        fill: #ff8c00;
        margin-bottom: 20px;
    }
    .faq-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        max-width: 1000px;
        margin: 0 auto;
    }
    .faq-item {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        overflow: hidden;
    }
    .faq-question {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;
        background: #ff8c00;
        color: #fff;
        cursor: pointer;
        transition: background 0.2s ease;
    }
    .faq-question:hover {
        background: #ffd700;
        color: #1a0b2e;
    }
    .faq-question h3 {
        margin: 0;
        font-size: 1rem;
        font-weight: 600;
    }
    .faq-toggle {
        font-size: 1.2rem;
        font-weight: 700;
        transition: transform 0.2s ease;
    }
    .faq-item.active .faq-toggle {
        transform: rotate(45deg);
    }
    .faq-answer {
        max-height: 0;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.05);
        transition: max-height 0.3s ease;
    }
    .faq-answer p {
        color: #e0d4ff;
        padding: 15px 20px;
        margin: 0;
        font-size: 0.9rem;
    }
    .faq-item.active .faq-answer {
        max-height: 120px; /* Reduced height */
    }

    /* Lightweight Animations */
    @keyframes twinkle {
        0%, 100% { opacity: 0.5; }
        50% { opacity: 0.8; }
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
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
    }
    @media (max-width: 768px) {
        .hero {
            padding: 60px 0;
        }
        .hero-content h1 {
            font-size: 2rem;
        }
        .hero-content h2 {
            font-size: 1.3rem;
        }
        .how-it-works h2, .products-section h2, .faq h2 {
            font-size: 1.5rem;
        }
        .faq-grid {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 576px) {
        .hero-content h1 {
            font-size: 1.5rem;
        }
        .hero-content h2 {
            font-size: 1rem;
        }
        .hero-content p {
            font-size: 0.9rem;
        }
        .cta-btn {
            padding: 10px 20px;
            font-size: 0.9rem;
        }
        .hero-svg {
            width: 150px;
            height: 150px;
        }
        .step-image {
            width: 100px;
            height: 100px;
        }
        .product-card .product-image {
            width: 120px;
            height: 120px;
        }
    }
</style>

<!-- Hero Section -->
<section id="home" class="hero">
    <div class="hero-background"></div>
    <div class="container">
       <div class="hero-content" style="margin-top:1rem !important;">
    <h1>Earn Big with Digital Online Products</h1>
    <h2>Unlock Your Passive Income Potential</h2>
    <p>Place ads for high-demand digital products like e-books, courses, and tools. Cash out your earnings daily and build a steady income stream from anywhere!</p>
    <a href="/register" class="cta-btn">Seize Your Throne</a>
</div>
        <div class="hero-visuals">
            <div class="hero-svg">
                <svg width="200" height="200" viewBox="0 0 100 100">
                    <circle cx="50" cy="30" r="10" fill="none" stroke="#ffd700" stroke-width="2"/>
                    <path d="M50 40 V60" stroke="#ffd700" stroke-width="2"/>
                    <path d="M50 50 L40 60 M50 50 L60 60" stroke="#ffd700" stroke-width="2"/>
                    <rect x="65" y="55" width="20" height="15" fill="none" stroke="#ffd700" stroke-width="2"/>
                    <path d="M60 60 L70 55 M70 55 L65 50 M70 55 L65 60" stroke="#ffd700" stroke-width="2"/>
                </svg>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section id="how" class="how-it-works">
    <div class="container">
        <h2>Your Magical Journey</h2>
        <div class="row">
            <div class="col-md-4 step-card">
                <img src="https://t3.ftcdn.net/jpg/04/00/15/38/360_F_400153852_vDf0oAJ55rP7ooEXRVikHoMLsEvilfQW.jpg" alt="Sign Up" class="step-image" loading="lazy">
                <svg viewBox="0 0 24 24" class="step-icon"><path d="M12 2a10 10 0 100 20 10 10 0 000-20zm-2 14l-4-4 1.41-1.41L10 13.17l6.59-6.59L18 8l-8 8z"/></svg>
                <h3>Enter the Realm</h3>
                <p>Join our mystical circle for free.</p>
            </div>
            <div class="col-md-4 step-card">
                <img src="https://i.ytimg.com/vi/9jr5YyAGiao/hq720.jpg?sqp=-oaymwE7CK4FEIIDSFryq4qpAy0IARUAAAAAGAElAADIQj0AgKJD8AEB-AH-CYAC0AWKAgwIABABGH8gHCgTMA8=&rs=AOn4CLAxVnKgL2VAfiqKtofL_salJ652Ig" alt="Place Ads" class="step-image" loading="lazy">
                <svg viewBox="0 0 24 24" class="step-icon"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                <h3>Cast Spells</h3>
                <p>Unleash enchanted digital wares.</p>
            </div>
            <div class="col-md-4 step-card">
                <img src="https://images-cdn.ubuy.co.in/66f8a1b7417d17484f3b780d-sony-playstation-4-pro-1tb-console.jpg" alt="Earn Daily" class="step-image" loading="lazy">
                <svg viewBox="0 0 24 24" class="step-icon"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm-1 12H5V8h14v8z"/></svg>
                <h3>Reap Rewards</h3>
                <p>Watch your treasure grow daily!</p>
            </div>
        </div>
    </div>
</section>

<!-- Products to Advertise Section -->
<section id="products" class="products-section">
    <div class="container">
        <h2>Enchanted Offerings</h2>
        <div class="row">
            <div class="col-md-4 col-12 product-card">
                <img src="https://down-id.img.susercontent.com/file/5397eddf13cd2ad66b44dd8c47e87af9" alt="Skincare Set" class="product-image" loading="lazy">
                <h3>Skincare Elixir</h3>
                <p>Earn $1.25 per spell</p>
                <button class="place-ad">Cast Now</button>
            </div>
            <div class="col-md-4 col-12 product-card">
                <img src="https://assets.thenorthface.com/images/t_img/c_pad,b_white,f_auto,h_650,w_555,e_sharpen:70/NF0A3C8D4G3-HERO/Mens-1996-Retro-Nuptse-Jacket-in-Recycled-TNF-Black.png" alt="Pet Harness" class="product-image" loading="lazy">
                <h3>Beast Charm</h3>
                <p>Earn $0.95 per spell</p>
                <button class="place-ad">Cast Now</button>
            </div>
            <div class="col-md-4 col-12 product-card">
                <img src="https://www.summahealth.org/-/media/project/summahealth/website/page-content/flourish/2_18a_fl_fastfood_400x400.webp?la=en&h=400&w=400&hash=145DC0CF6234A159261389F18A36742A" alt="Pain Relief Gel" class="product-image" loading="lazy">
                <h3>Healing Potion</h3>
                <p>Earn $1.60 per spell</p>
                <button class="place-ad">Cast Now</button>
            </div>
            <div class="col-md-4 col-12 product-card">
                <img src="https://theplanetd.com/images/Nigerian-Food-Pounded-Yam.jpg" alt="Eco-Friendly Bag" class="product-image" loading="lazy">
                <h3>Earth Satchel</h3>
                <p>Earn $0.85 per spell</p>
                <button class="place-ad">Cast Now</button>
            </div>
            <div class="col-md-4 col-12 product-card">
                <img src="https://www.motortrend.com/uploads/2022/08/2022-Bugatti-Chiron-Super-Sport-2-1.jpg" alt="Garden Tool Kit" class="product-image" loading="lazy">
                <h3>Green Wand</h3>
                <p>Earn $1.15 per spell</p>
                <button class="place-ad">Cast Now</button>
            </div>
            <div class="col-md-4 col-12 product-card">
                <img src="https://hips.hearstapps.com/hmg-prod/images/best-fridges-673bac80a584c.png?crop=0.502xw:1.00xh;0.250xw,0&resize=640:*" alt="Warm Blanket" class="product-image" loading="lazy">
                <h3>Cozy Cloak</h3>
                <p>Earn $1.05 per spell</p>
                <button class="place-ad">Cast Now</button>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section id="faq" class="faq">
    <div class="container">
        <h2>Mystical Queries</h2>
        <svg viewBox="0 0 24 24" class="faq-icon">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
        </svg>
        <div class="faq-grid">
            <div class="faq-column">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How do I claim my gold?</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Daily treasures flow via PayPal or bank transfer—pick your magic!</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Is there a cost to join?</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Nay! Entry to this realm is free—no tolls, just wonders.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How many spells can I cast?</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Endless! Weave as many as your heart desires.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>What wares can I enchant?</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>E-books, tools, and more—our grimoire is vast!</p>
                    </div>
                </div>
            </div>
            <div class="faq-column">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How soon do I earn?</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>With your first spell, riches may bloom within a day!</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Need I be a sorcerer?</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>No mastery needed! Our magic guides all.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Can I weave from afar?</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Aye! Anywhere the winds of the web reach.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>What if I seek aid?</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Our sages are ever-present via ether or scroll.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- JavaScript with defer -->
<script defer>
    document.addEventListener("DOMContentLoaded", () => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("active");
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll(".step-card").forEach(card => observer.observe(card));

        const faqQuestions = document.querySelectorAll(".faq-question");
        faqQuestions.forEach(question => {
            question.addEventListener("click", () => {
                const item = question.parentElement;
                const isActive = item.classList.contains("active");
                document.querySelectorAll(".faq-item").forEach(el => el.classList.remove("active"));
                if (!isActive) item.classList.add("active");
            });
        });
    });
</script>

<!-- Production Optimization -->
<!--
    Move CSS to public/css/magic.css:
    <link rel="stylesheet" href="{{ asset('css/magic.css') }}">
    Move JS to public/js/magic.js:
    <script src="{{ asset('js/magic.js') }}" defer></script>
-->

@endsection