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

    /* Hero Section */
    .hero {
        position: relative;
        padding: 120px 0 80px;
        min-height: 80vh;
        display: flex;
        align-items: center;
        background: linear-gradient(145deg, #F26A00 0%, #551A8A 100%);
        overflow: hidden;
        clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
    }
    .hero-overlay {
        position: absolute;
        inset: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23FFFFFF" fill-opacity="0.25" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,208C672,213,768,203,864,192C960,181,1056,171,1152,181.3C1248,192,1344,224,1392,240L1440,256L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path></svg>') no-repeat bottom;
        background-size: cover;
        z-index: 1;
    }
    .hero .container {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 40px;
    }
    .hero-content {
        flex: 1;
        max-width: 50%;
        color: #FFFFFF;
    }
    .hero-content h1 {
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 700;
        margin-bottom: 20px;
        line-height: 1.2;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }
    .hero-content p {
        font-size: clamp(1rem, 2vw, 1.25rem);
        margin-bottom: 30px;
        opacity: 0.9;
    }
    .hero-btn {
        background: #FFFFFF;
        color: #F26A00;
        padding: 14px 35px;
        border-radius: 50px;
        font-size: 1.2rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }
    .hero-btn:hover {
        background: #F26A00;
        color: #FFFFFF;
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(242, 106, 0, 0.4);
    }
    .hero-visual {
        flex: 1;
        max-width: 50%;
        position: relative;
        display: flex;
        justify-content: center;
    }
    .hero-image {
        width: 100%;
        max-width: 450px;
        border-radius: 20px;
        border: 4px solid #FFFFFF;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        transform: rotate(5deg);
        transition: transform 0.4s ease;
    }
    .hero-visual:hover .hero-image {
        transform: rotate(0deg);
    }

    /* Category Navigation */
    .category-nav {
        background: #FFFFFF;
        padding: 20px 0;
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }
    .category-nav ul {
        list-style: none;
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
    }
    .category-nav a {
        color: #551A8A;
        font-size: 1.1rem;
        font-weight: 600;
        padding: 10px 25px;
        border-radius: 25px;
        transition: all 0.3s ease;
    }
    .category-nav a:hover,
    .category-nav a.active {
        background: #F26A00;
        color: #FFFFFF;
    }

    /* Products Section */
    .products-section {
        padding: 80px 0;
        background: #FFFFFF;
    }
    .products-header {
        text-align: center;
        margin-bottom: 60px;
    }
    .products-header h2 {
        color: #F26A00;
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        margin-bottom: 15px;
    }
    .products-header p {
        color: #551A8A;
        font-size: clamp(1rem, 2vw, 1.25rem);
        opacity: 0.9;
    }
    .product-category {
        display: none;
    }
    .product-category.active {
        display: block;
    }
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 30px;
    }
    .product-card {
        background: #F9FAFB;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
    }
    .product-image {
        width: 100%;
        max-width: 200px;
        height: 200px;
        object-fit: cover;
        border-radius: 15px;
        margin-bottom: 20px;
        border: 2px solid #F26A00;
    }
    .product-card h3 {
        color: #551A8A;
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 10px;
    }
    .product-card p {
        color: #4B5563;
        font-size: 1.1rem;
        margin-bottom: 20px;
    }
    .product-btn {
        background: #F26A00;
        color: #FFFFFF;
        padding: 10px 25px;
        border-radius: 25px;
        font-size: 1rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .product-btn:hover {
        background: #E55A00;
        transform: scale(1.05);
    }

    /* Earning Steps Section */
    .earning-section {
        padding: 80px 0;
        background: linear-gradient(135deg, #FEEBC8 0%, #FFF7ED 100%);
        text-align: center;
    }
    .earning-section h2 {
        color: #1F2937;
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        margin-bottom: 50px;
    }
    .steps-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        max-width: 1200px;
        margin: 0 auto;
    }
    .step-card {
        background: #FFFFFF;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
    }
    .step-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
    }
    .step-number {
        position: absolute;
        top: -20px;
        left: 50%;
        transform: translateX(-50%);
        width: 50px;
        height: 50px;
        background: #F26A00;
        color: #FFFFFF;
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 50px;
        border-radius: 50%;
        box-shadow: 0 4px 15px rgba(242, 106, 0, 0.4);
    }
    .step-card h3 {
        color: #551A8A;
        font-size: 1.4rem;
        font-weight: 600;
        margin: 20px 0 15px;
    }
    .step-card p {
        color: #4B5563;
        font-size: 1rem;
        line-height: 1.5;
    }

    /* Animations */
    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .hero, .products-section, .earning-section {
        animation: fadeIn 0.8s ease-out;
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .hero .container {
            flex-direction: column;
            text-align: center;
        }
        .hero-content, .hero-visual {
            max-width: 100%;
        }
        .hero-visual {
            margin-top: 40px;
        }
        .product-grid, .steps-grid {
            grid-template-columns: 1fr 1fr;
        }
    }
    @media (max-width: 768px) {
        .hero {
            padding: 80px 0 60px;
            min-height: 70vh;
        }
        .hero-content h1 {
            font-size: 2.5rem;
        }
        .hero-image {
            max-width: 350px;
        }
        .category-nav a {
            padding: 8px 20px;
            font-size: 1rem;
        }
        .products-header h2, .earning-section h2 {
            font-size: 2rem;
        }
        .product-grid, .steps-grid {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 576px) {
        .hero {
            padding: 60px 0 40px;
            min-height: 60vh;
        }
        .hero-content h1 {
            font-size: 2rem;
        }
        .hero-btn {
            padding: 12px 25px;
            font-size: 1rem;
        }
        .hero-image {
            max-width: 300px;
        }
        .category-nav a {
            padding: 6px 15px;
            font-size: 0.9rem;
        }
        .products-header h2, .earning-section h2 {
            font-size: 1.75rem;
        }
        .product-image {
            max-width: 150px;
            height: 150px;
        }
        .step-number {
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
            line-height: 40px;
        }
    }
</style>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content">
            <h1>Digital Online Products</h1>
            <p>From food to fashion, electronics to essentials—sell across all markets and earn daily with DOP!</p>
            <a href="/register" class="hero-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm5 11h-4v4h-2v-4H7v-2h4V7h2v4h4z"/>
                </svg>
                Join Now
            </a>
        </div>
        <div class="hero-visual">
            <img src="https://images.ctfassets.net/16nm6vz43ids/6VOypdbEEkUj2DFPYiTqZ2/23f9e68371a728d2a8f95a92f2822a9d/Game_console_choices.jpg?fm=webp&q=65" alt="DOP Products" class="hero-image" loading="lazy">
        </div>
    </div>
</section>

<!-- Category Navigation -->
<nav class="category-nav">
    <ul>
        <li><a href="#food" class="category-link active" data-category="food">Food</a></li>
        <li><a href="#clothes" class="category-link" data-category="clothes">Clothes</a></li>
        <li><a href="#electronics" class="category-link" data-category="electronics">Electronics</a></li>
        <li><a href="#others" class="category-link" data-category="others">Others</a></li>
    </ul>
</nav>

<!-- Products Section -->
<section class="products-section">
    <div class="container">
        <div class="products-header">
            <h2>Our Products</h2>
            <p>Explore our diverse range and start earning today</p>
        </div>

        <!-- Food Category -->
        <div class="product-category active" id="food-category">
            <div class="product-grid">
                <div class="product-card">
                    <img src="https://down-id.img.susercontent.com/file/5397eddf13cd2ad66b44dd8c47e87af9" alt="Organic Rice" class="product-image" loading="lazy">
                    <h3>Organic Rice</h3>
                    <p>Earn ₦500 per sale</p>
                    <a href="/login" class="product-btn">Start Selling</a>
                </div>
                <div class="product-card">
                    <img src="https://theplanetd.com/images/Nigerian-Food-Pounded-Yam.jpg" alt="Pounded Yam" class="product-image" loading="lazy">
                    <h3>Pounded Yam</h3>
                    <p>Earn ₦350 per sale</p>
                    <a href="/login" class="product-btn">Start Selling</a>
                </div>
                <div class="product-card">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/0/0a/Jollof_Rice_with_Stew.jpg" alt="Jollof Rice" class="product-image" loading="lazy">
                    <h3>Jollof Rice</h3>
                    <p>Earn ₦480 per sale</p>
                    <a href="/login" class="product-btn">Start Selling</a>
                </div>
                <div class="product-card">
                    <img src="https://cdn.britannica.com/36/123536-050-95CB0C6E/Variety-fruits-vegetables.jpg" alt="Fresh Vegetables" class="product-image" loading="lazy">
                    <h3>Fresh Vegetables</h3>
                    <p>Earn ₦400 per sale</p>
                    <a href="/login" class="product-btn">Start Selling</a>
                </div>
            </div>
        </div>

        <!-- Clothes Category -->
        <div class="product-category" id="clothes-category">
            <div class="product-grid">
                <div class="product-card">
                    <img src="https://assets.thenorthface.com/images/t_img/c_pad,b_white,f_auto,h_650,w_555,e_sharpen:70/NF0A3C8D4G3-HERO/Mens-1996-Retro-Nuptse-Jacket-in-Recycled-TNF-Black.png" alt="Winter Jacket" class="product-image" loading="lazy">
                    <h3>Winter Jacket</h3>
                    <p>Earn ₦600 per sale</p>
                    <a href="/login" class="product-btn">Start Selling</a>
                </div>
                <div class="product-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS8CuF3edmGkXexGnth2MlB-Z9VCiu-3qazoQ&s" alt="Cotton T-Shirt" class="product-image" loading="lazy">
                    <h3>Cotton T-Shirt</h3>
                    <p>Earn ₦300 per sale</p>
                    <a href="/login" class="product-btn">Start Selling</a>
                </div>
                <div class="product-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRcsiHMyi7pXfQT1ltWgK5J30-GthdD7S66aA&s" alt="Jeans" class="product-image" loading="lazy">
                    <h3>Denim Jeans</h3>
                    <p>Earn ₦450 per sale</p>
                    <a href="/login" class="product-btn">Start Selling</a>
                </div>
                <div class="product-card">
                    <img src="https://storage.googleapis.com/windsor-cms/media/2022/06/0f4668ce-24-summer-vacation-outfit-ideas-2022.jpg" alt="Summer Dress" class="product-image" loading="lazy">
                    <h3>Summer Dress</h3>
                    <p>Earn ₦500 per sale</p>
                    <a href="/login" class="product-btn">Start Selling</a>
                </div>
            </div>
        </div>

        <!-- Electronics Category -->
        <div class="product-category" id="electronics-category">
            <div class="product-grid">
                <div class="product-card">
                    <img src="https://www.tilyexpress.ug/wp-content/uploads/2023/08/1-2023-08-17T095013.748-1024x1024.jpg" alt="Smart TV" class="product-image" loading="lazy">
                    <h3>Smart TV</h3>
                    <p>Earn ₦700 per sale</p>
                    <a href="/login" class="product-btn">Start Selling</a>
                </div>
                <div class="product-card">
                    <img src="https://cdn.thewirecutter.com/wp-content/media/2024/07/laptopstopicpage-2048px-3685-2x1-1.jpg?width=2048&quality=75&crop=2:1&auto=webp" alt="Laptop" class="product-image" loading="lazy">
                    <h3>High-End Laptop</h3>
                    <p>Earn ₦800 per sale</p>
                    <a href="/login" class="product-btn">Start Selling</a>
                </div>
                <div class="product-card">
                    <img src="https://m.media-amazon.com/images/I/71gD8WdSlaL._AC_SL1500_.jpg" alt="Speaker" class="product-image" loading="lazy">
                    <h3>Bluetooth Speaker</h3>
                    <p>Earn ₦450 per sale</p>
                    <a href="/login" class="product-btn">Start Selling</a>
                </div>
                <div class="product-card">
                    <img src="https://m.media-amazon.com/images/I/61pUul1oDlL._AC_SL1500_.jpg" alt="Headphones" class="product-image" loading="lazy">
                    <h3>Wireless Headphones</h3>
                    <p>Earn ₦500 per sale</p>
                    <a href="/login" class="product-btn">Start Selling</a>
                </div>
            </div>
        </div>

        <!-- Others Category -->
        <div class="product-category" id="others-category">
            <div class="product-grid">
                <div class="product-card">
                    <img src="https://images-cdn.ubuy.co.in/633cb71d65924c52d54ac9e0-vaupan-business-travel-laptop-backpack.jpg" alt="Backpack" class="product-image" loading="lazy">
                    <h3>Travel Backpack</h3>
                    <p>Earn ₦400 per sale</p>
                    <a href="/login" class="product-btn">Start Selling</a>
                </div>
                <div class="product-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSjYlC9X7tm56oGbUspjBdJKHJ1MqrwY-h7Ng&s" alt="Watch" class="product-image" loading="lazy">
                    <h3>Smart Watch</h3>
                    <p>Earn ₦550 per sale</p>
                    <a href="/login" class="product-btn">Start Selling</a>
                </div>
                <div class="product-card">
                    <img src="https://i5.walmartimages.com/seo/Canon-EOS-5D-Mark-IV-DSLR-Camera-with-24-105mm-F-4L-II-Lens_761467b2-8369-4e43-bf35-7081f5fd4b87.5eb0e5b2f2866d05f02de5638f409d7b.jpeg" alt="Camera" class="product-image" loading="lazy">
                    <h3>DSLR Camera</h3>
                    <p>Earn ₦750 per sale</p>
                    <a href="/login" class="product-btn">Start Selling</a>
                </div>
                <div class="product-card">
                    <img src="https://images.ctfassets.net/16nm6vz43ids/6VOypdbEEkUj2DFPYiTqZ2/23f9e68371a728d2a8f95a92f2822a9d/Game_console_choices.jpg?fm=webp&q=65" alt="Gaming Console" class="product-image" loading="lazy">
                    <h3>Gaming Console</h3>
                    <p>Earn ₦800 per sale</p>
                    <a href="/login" class="product-btn">Start Selling</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Earning Steps Section -->
<section class="earning-section">
    <div class="container">
        <h2>How to Earn More</h2>
        <div class="steps-grid">
            <div class="step-card">
                <span class="step-number">1</span>
                <h3>Sign Up</h3>
                <p>Create your DOP account on our platform.</p>
            </div>
            <div class="step-card">
                <span class="step-number">2</span>
                <h3>Fund Your Store</h3>
                <p>Invest ₦2,000–₦5,000,000 for 30%-50% returns.</p>
            </div>
            <div class="step-card">
                <span class="step-number">3</span>
                <h3>Sell Products</h3>
                <p>Market our diverse products online daily.</p>
            </div>
            <div class="step-card">
                <span class="step-number">4</span>
                <h3>Earn Daily</h3>
                <p>Get paid daily as your sales grow!</p>
            </div>
        </div>
    </div>
</section>

<!-- JavaScript for Category Toggle -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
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
            });
        });
    });
</script>
@endsection