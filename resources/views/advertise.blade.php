
@extends('layouts.app3')

@section('content')
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #F26A00, #FF8C00);
            --shadow-light: 0 4px 15px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 6px 20px rgba(0, 0, 0, 0.12);
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-light: #f1f5f9;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-light);
            min-height: 100vh;
            overflow-x: hidden;
            color: var(--text-dark);
            margin: 0;
            padding: 0;
        }
    </style>
</head>

<div class="advertise-section">
    <style>
        .advertise-section {
            padding: 15px;
            margin-top: 2rem;
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
        }
        .advertise-header {
            text-align: center;
            margin-bottom: 25px;
        }
        .advertise-header h3 {
            font-size: 1.5rem;
            font-weight: 700;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }
        .advertise-header p {
            font-size: 0.9rem;
            color: var(--text-muted);
            max-width: 600px;
        }
        .guidelines-container {
            background: #fff;
            border-radius: 12px;
            box-shadow: var(--shadow-light);
            padding: 20px;
            width: 100%;
            margin-bottom: 25px;
            text-align: left;
            box-sizing: border-box;
        }
        .guidelines-container h4 {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 15px;
        }
        .guidelines-container ol {
            padding-left: 20px;
            margin-bottom: 15px;
        }
        .guidelines-container li {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin-bottom: 10px;
            line-height: 1.5;
        }
        .package-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin-bottom: 30px;
        }
        .package-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: var(--shadow-light);
            padding: 15px;
            width: 100%;
            max-width: 320px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            border-top: 4px solid #F26A00;
        }
        .package-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }
        .package-card.active {
            border: 2px solid #F26A00;
        }
        .package-card h4 {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
        }
        .package-card .amount {
            font-size: 1.6rem;
            font-weight: 700;
            color: #F26A00;
            margin-bottom: 10px;
        }
        .package-card .description {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 15px;
        }
        .product-gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            margin-bottom: 15px;
        }
        .product-item {
            width: 80px;
            text-align: center;
        }
        .product-item img {
            width: 100%;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .product-item p {
            font-size: 0.75rem;
            color: var(--text-dark);
            margin-top: 5px;
        }
        .package-card .select-btn {
            padding: 8px 15px;
            background: var(--primary-gradient);
            color: #fff;
            border: none;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .package-card .select-btn:hover {
            background: linear-gradient(135deg, #e65c00, #FF8C00);
        }
        .form-container {
            background: #fff;
            border-radius: 12px;
            box-shadow: var(--shadow-light);
            padding: 20px;
            width: 100%;
            max-width: 600px;
            margin-bottom: 20px;
        }
        .form-container h5 {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 15px;
        }
        .form-tip {
            font-size: 0.85rem;
            color: var(--text-muted);
            background: #fef3e8;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 5px;
            display: block;
        }
        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 10px 12px;
            font-size: 0.85rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background: #fafafa;
            transition: all 0.3s ease;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: #F26A00;
            box-shadow: 0 0 5px rgba(242, 106, 0, 0.2);
            outline: none;
        }
        .form-textarea {
            min-height: 100px;
            resize: vertical;
        }
        .submit-btn {
            width: 100%;
            padding: 10px;
            background: var(--primary-gradient);
            color: #fff;
            font-size: 0.9rem;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }
        .submit-btn:hover:not(:disabled) {
            background: linear-gradient(135deg, #e65c00, #FF8C00);
            transform: translateY(-2px);
        }
        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .spinner {
            display: none;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            border: 3px solid #fff;
            border-top: 3px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        .submit-btn.loading .spinner { display: block; }
        .submit-btn.loading span { opacity: 0; }

        @media (min-width: 768px) {
            .advertise-header h3 { font-size: 2rem; }
            .advertise-header p { font-size: 1rem; }
            .guidelines-container { padding: 25px; }
            .guidelines-container h4 { font-size: 1.4rem; }
            .guidelines-container li { font-size: 0.95rem; }
            .package-card { max-width: 340px; }
            .package-card h4 { font-size: 1.4rem; }
            .package-card .amount { font-size: 1.8rem; }
            .package-card .description { font-size: 0.9rem; }
            .package-card .select-btn { padding: 10px 20px; font-size: 1rem; }
            .product-item { width: 100px; }
            .product-item img { height: 100px; }
            .product-item p { font-size: 0.85rem; }
            .form-container { padding: 25px; }
            .form-container h5 { font-size: 1.3rem; }
            .form-tip { font-size: 0.9rem; }
            .form-label { font-size: 1rem; }
            .form-input, .form-select, .form-textarea { padding: 12px 15px; font-size: 0.9rem; }
            .submit-btn { padding: 12px; font-size: 1rem; }
        }

        @media (max-width: 480px) {
            .advertise-header h3 { font-size: 1.3rem; }
            .advertise-header p { font-size: 0.85rem; }
            .guidelines-container { padding: 15px; }
            .guidelines-container h4 { font-size: 1.2rem; }
            .guidelines-container li { font-size: 0.85rem; }
            .package-card { padding: 12px; max-width: 280px; }
            .package-card h4 { font-size: 1.1rem; }
            .package-card .amount { font-size: 1.3rem; }
            .package-card .description { font-size: 0.8rem; }
            .package-card .select-btn { padding: 6px 12px; font-size: 0.85rem; }
            .product-item { width: 70px; }
            .product-item img { height: 70px; }
            .product-item p { font-size: 0.7rem; }
            .form-container { padding: 15px; }
            .form-container h5 { font-size: 1.1rem; }
            .form-tip { font-size: 0.8rem; }
            .form-label { font-size: 0.85rem; }
            .form-input, .form-select, .form-textarea { padding: 8px 10px; font-size: 0.8rem; }
            .submit-btn { padding: 8px; font-size: 0.85rem; }
            .form-textarea { min-height: 80px; }
        }

        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
    </style>

    <div class="advertise-header">
        <h3>Advertise Our Products & Earn Big!</h3>
        <p>Join our marketplace and showcase your products to thousands of buyers. Choose a package and start earning today!</p>
    </div>

    <div class="guidelines-container">
        <h4>How to Invest and Advertise</h4>
        <ol>
            <li><strong>Navigate to Product Sale:</strong> Click on the "Product Sale" option in the menu to access this page.</li>
            <li><strong>Choose a Package:</strong> Select a package below that suits your needs by clicking on it.</li>
            <li><strong>Fill the Form:</strong> Complete the advertisement form with your product details, including category, name, and description.</li>
            <li><strong>Submit Your Ad:</strong> Review your details and submit the form to place your advertisement and start earning!</li>
        </ol>
    </div>

    <div class="package-container">
        <div class="package-card" data-package="basic" data-amount="2000">
            <h4>Basic</h4>
            <div class="amount">₦2,000</div>
            <div class="description">Great for beginners. Basic ad placement for 5 days with 10% daily earnings.</div>
            <div class="product-gallery">
                <div class="product-item">
                    <img src="https://m.media-amazon.com/images/I/51ebZJ+DR4L._AC_UF1000,1000_QL80_.jpg" alt="Banana">
                    <p>Fresh Bananas</p>
                </div>
                <div class="product-item">
                    <img src="https://static01.nyt.com/images/2025/01/23/magazine/23mag-Eat/23mag-Eat-articleLarge.jpg?quality=75&auto=webp&disable=upscale" alt="Rice">
                    <p>White Rice</p>
                </div>
                <div class="product-item">
                    <img src="https://m.media-amazon.com/images/I/61Q+8aMhPIL.jpg" alt="Bulb">
                    <p>LED Bulb</p>
                </div>
            </div>
            <button class="select-btn">Select Package</button>
        </div>

        <div class="package-card" data-package="starter" data-amount="5000">
            <h4>Starter</h4>
            <div class="amount">₦5,000</div>
            <div class="description">Perfect for small businesses. Get basic ad placement for 5 days and earn 10% daily.</div>
            <div class="product-gallery">
                <div class="product-item">
                    <img src="https://media.assettype.com/english-sentinelassam/import/wp-content/uploads/2020/04/ricee.jpg?w=1200&h=675&auto=format%2Ccompress&fit=max&enlarge=true" alt="Rice">
                    <p>Premium Rice</p>
                </div>
                <div class="product-item">
                    <img src="https://m.media-amazon.com/images/I/51Nnp56PlbL._AC_SL1001_.jpg" alt="Phone">
                    <p>Smartphone</p>
                </div>
                <div class="product-item">
                    <img src="https://m.media-amazon.com/images/I/61Q+8aMhPIL.jpg" alt="Bulb">
                    <p>LED Bulb</p>
                </div>
            </div>
            <button class="select-btn">Select Package</button>
        </div>

        <div class="package-card" data-package="standard" data-amount="10000">
            <h4>Standard</h4>
            <div class="amount">₦10,000</div>
            <div class="description">Good for small sellers. Enhanced ad placement for 5 days with 10% daily earnings.</div>
            <div class="product-gallery">
                <div class="product-item">
                    <img src="https://cdn.thewirecutter.com/wp-content/media/2024/07/laptopstopicpage-2048px-3685-2x1-1.jpg?width=2048&quality=75&crop=2:1&auto=webp" alt="Laptop">
                    <p>Laptop</p>
                </div>
                <div class="product-item">
                    <img src="https://www-konga-com-res.cloudinary.com/f_auto,fl_lossy,dpr_3.0,q_auto/media/catalog/product/M/Y/197817_1708202489.jpg" alt="Fan">
                    <p>Ceiling Fan</p>
                </div>
                <div class="product-item">
                    <img src="https://as1.ftcdn.net/v2/jpg/07/12/37/32/1000_F_712373271_hne4oSEqoH9q6MHJxtomPEVMWUWssbX8.jpg" alt="Chicken">
                    <p>Fresh Chicken</p>
                </div>
            </div>
            <button class="select-btn">Select Package</button>
        </div>

        <div class="package-card" data-package="advanced" data-amount="15000">
            <h4>Advanced</h4>
            <div class="amount">₦15,000</div>
            <div class="description">For growing sellers. Better ad placement and visibility for 5 days with 10% daily earnings.</div>
            <div class="product-gallery">
                <div class="product-item">
                    <img src="https://www.tilyexpress.ug/wp-content/uploads/2023/08/1-2023-08-17T095013.748-1024x1024.jpg" alt="TV">
                    <p>Smart TV</p>
                </div>
                <div class="product-item">
                    <img src="https://www.allrecipes.com/thmb/c25-FIlzQSsGZ7mNmvWpnnHJAwI=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/0048_e24eeee54d55e394711_fresh-fish-fillets-and-lemon-on-ice_meredith-2000-fbc77b256fc646b0b011baff7b6cf0dc.jpg" alt="Fish">
                    <p>Fresh Fish</p>
                </div>
                <div class="product-item">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSordIcrWYBzpwZq0CCtUp4B3tdUlV1cVp8sQ&s" alt="AC">
                    <p>Air Conditioner</p>
                </div>
            </div>
            <button class="select-btn">Select Package</button>
        </div>

        <div class="package-card" data-package="premium" data-amount="20000">
            <h4>Premium</h4>
            <div class="amount">₦20,000</div>
            <div class="description">For serious sellers. Premium ad slots for 5 days with 10% daily earnings.</div>
            <div class="product-gallery">
                <div class="product-item">
                    <img src="https://cdn.thewirecutter.com/wp-content/media/2024/07/laptopstopicpage-2048px-3685-2x1-1.jpg?width=2048&quality=75&crop=2:1&auto=webp" alt="Laptop">
                    <p>High-end Laptop</p>
                </div>
                <div class="product-item">
                    <img src="https://www.tilyexpress.ug/wp-content/uploads/2023/08/1-2023-08-17T095013.748-1024x1024.jpg" alt="TV">
                    <p>4K Smart TV</p>
                </div>
                <div class="product-item">
                    <img src="https://www-konga-com-res.cloudinary.com/f_auto,fl_lossy,dpr_3.0,q_auto/media/catalog/product/M/Y/197817_1708202489.jpg" alt="Fan">
                    <p>Ceiling Fan</p>
                </div>
            </div>
            <button class="select-btn">Select Package</button>
        </div>

        <div class="package-card" data-package="pro" data-amount="25000">
            <h4>Pro</h4>
            <div class="amount">₦25,000</div>
            <div class="description">Ideal for growing businesses. Premium ad placement, analytics, and 10% daily earnings for 5 days.</div>
            <div class="product-gallery">
                <div class="product-item">
                    <img src="https://cdn.thewirecutter.com/wp-content/media/2024/07/laptopstopicpage-2048px-3685-2x1-1.jpg?width=2048&quality=75&crop=2:1&auto=webp" alt="Laptop">
                    <p>Laptop</p>
                </div>
                <div class="product-item">
                    <img src="https://as1.ftcdn.net/v2/jpg/07/12/37/32/1000_F_712373271_hne4oSEqoH9q6MHJxtomPEVMWUWssbX8.jpg" alt="Chicken">
                    <p>Fresh Chicken</p>
                </div>
                <div class="product-item">
                    <img src="https://www-konga-com-res.cloudinary.com/f_auto,fl_lossy,dpr_3.0,q_auto/media/catalog/product/M/Y/197817_1708202489.jpg" alt="Fan">
                    <p>Ceiling Fan</p>
                </div>
            </div>
            <button class="select-btn">Select Package</button>
        </div>

        <div class="package-card" data-package="business" data-amount="30000">
            <h4>Business</h4>
            <div class="amount">₦30,000</div>
            <div class="description">For established sellers. High-visibility ads and analytics for 5 days with 10% daily earnings.</div>
            <div class="product-gallery">
                <div class="product-item">
                    <img src="https://www.tilyexpress.ug/wp-content/uploads/2023/08/1-2023-08-17T095013.748-1024x1024.jpg" alt="TV">
                    <p>Smart TV</p>
                </div>
                <div class="product-item">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSordIcrWYBzpwZq0CCtUp4B3tdUlV1cVp8sQ&s" alt="AC">
                    <p>Air Conditioner</p>
                </div>
                <div class="product-item">
                    <img src="https://m.media-amazon.com/images/I/51Nnp56PlbL._AC_SL1001_.jpg" alt="Phone">
                    <p>Smartphone</p>
                </div>
            </div>
            <button class="select-btn">Select Package</button>
        </div>

        <div class="package-card" data-package="elite" data-amount="50000">
            <h4>Elite</h4>
            <div class="amount">₦50,000</div>
            <div class="description">Best for top brands. Top-tier ad exposure, priority support, and 10% daily earnings for 5 days.</div>
            <div class="product-gallery">
                <div class="product-item">
                    <img src="https://www.tilyexpress.ug/wp-content/uploads/2023/08/1-2023-08-17T095013.748-1024x1024.jpg" alt="TV">
                    <p>Smart TV</p>
                </div>
                <div class="product-item">
                    <img src="https://www.allrecipes.com/thmb/c25-FIlzQSsGZ7mNmvWpnnHJAwI=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/0048_e24eeee54d55e394711_fresh-fish-fillets-and-lemon-on-ice_meredith-2000-fbc77b256fc646b0b011baff7b6cf0dc.jpg" alt="Fish">
                    <p>Fresh Fish</p>
                </div>
                <div class="product-item">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:and9GcSordIcrWYBzpwZq0CCtUp4B3tdUlV1cVp8sQ&s" alt="AC">
                    <p>Air Conditioner</p>
                </div>
            </div>
            <button class="select-btn">Select Package</button>
        </div>
    </div>

    <div class="form-container" id="advertise-form-container" style="display: none;">
        <h5>Create Your Advertisement</h5>
        <div class="form-tip">
            <strong>Tip:</strong> Make your ad stand out! Use clear descriptions and highlight benefits to attract buyers. Great content = more sales!
        </div>
        <form id="advertise-form" method="POST" action="{{ route('advertise.store') }}">
            @csrf
            <input type="hidden" name="package" id="package-input">
            <input type="hidden" name="investment_amount" id="investment-amount-input">

            <div class="form-group">
                <label class="form-label">Product Category *</label>
                <select name="product_category" class="form-select" required>
                    <option value="">Select a category</option>
                    <option value="food">Food</option>
                    <option value="electronics">Electronics</option>
                    <option value="electrical">Electrical</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Product Name *</label>
                <input type="text" name="product_name" class="form-input" required placeholder="e.g., Smart TV">
            </div>

            <div class="form-group">
                <label class="form-label">Description *</label>
                <textarea name="description" class="form-textarea" required placeholder="e.g., Brand new 55-inch Smart TV with 4K resolution and built-in apps. Perfect for entertainment!"></textarea>
            </div>

            <button type="submit" class="submit-btn" id="submit-btn"><span>Place Advert</span><div class="spinner"></div></button>
        </form>
    </div>
</div>

<script>
    const packageCards = document.querySelectorAll('.package-card');
    const formContainer = document.getElementById('advertise-form-container');
    const packageInput = document.getElementById('package-input');
    const investmentAmountInput = document.getElementById('investment-amount-input');
    const form = document.getElementById('advertise-form');
    const submitBtn = document.getElementById('submit-btn');

    packageCards.forEach(card => {
        card.addEventListener('click', function () {
            packageCards.forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            const packageName = this.getAttribute('data-package');
            const amount = this.getAttribute('data-amount');
            packageInput.value = packageName;
            investmentAmountInput.value = amount;
            formContainer.style.display = 'block';
            Swal.fire({
                title: `${packageName.charAt(0).toUpperCase() + packageName.slice(1)} Package`,
                html: `<p>${this.querySelector('.description').textContent}</p><p><strong>High-demand products like these can boost your earnings!</strong></p>`,
                icon: 'info',
                confirmButtonColor: '#F26A00'
            });
        });
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        submitBtn.disabled = true;
        submitBtn.classList.add('loading');
        setTimeout(() => {
            Swal.fire({
                title: 'Confirm Your Advertisement',
                html: `<p><strong>Package:</strong> ${packageInput.value}</p>
                       <p><strong>Amount:</strong> ₦${investmentAmountInput.value}</p>
                       <p><strong>Category:</strong> ${this.product_category.value}</p>
                       <p><strong>Product:</strong> ${this.product_name.value}</p>
                       <p><strong>Description:</strong> ${this.description.value}</p>
                       <p><strong>Note:</strong> Ensure your ad is compelling to attract buyers!</p>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'Edit',
                confirmButtonColor: '#F26A00',
                cancelButtonColor: '#d1d5db'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit(); // Submit the form if confirmed
                } else {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('loading');
                }
            });
        }, 2000); // Spinner spins for 2 seconds
    });

    // Check for session success message and display SweetAlert
    @if (session('success'))
        Swal.fire({
            title: 'Success!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonColor: '#F26A00',
            timer: 3000, // Auto-close after 3 seconds
            timerProgressBar: true
        });
    @endif
</script>

<style>
    .swal2-popup {
        font-size: 0.9rem;
        border-radius: 12px;
        padding: 20px;
        box-shadow: var(--shadow-light);
    }
    .swal2-title { font-size: 1.3rem; }
    .swal2-html-container { font-size: 0.9rem; }
    @media (max-width: 480px) {
        .swal2-popup { font-size: 0.8rem; padding: 15px; border-radius: 8px; }
        .swal2-title { font-size: 1.1rem; }
        .swal2-html-container { font-size: 0.8rem; }
    }
</style>

@endsection
