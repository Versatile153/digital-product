@extends('layouts.app')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<style>
    /* Calculator Section */
    .calculator-section {
        padding: 4rem 0;
        background: #F9FAFB;
    }
    .calculator-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .section-title {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        color: #1F2937;
        text-align: center;
        margin-bottom: 2.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
    }
    .section-title i {
        color: #F26A00;
        font-size: clamp(1.8rem, 3vw, 2.2rem);
        margin-right: 0.5rem;
    }
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: #F26A00;
        border-radius: 2px;
    }

    /* Calculator Card */
    .calculator-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        padding: 2rem;
        max-width: 550px;
        margin: 0 auto 3rem;
        transition: all 0.3s ease;
    }
    .calculator-card:hover {
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }
    .form-group {
        margin-bottom: 1.25rem;
    }
    .form-group label {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1F2937;
        margin-bottom: 0.5rem;
        display: block;
    }
    .form-group input, .form-group select {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        font-size: 1rem;
        color: #1F2937;
        transition: border-color 0.3s ease;
    }
    .form-group input:focus, .form-group select:focus {
        border-color: #F26A00;
        box-shadow: 0 0 5px rgba(242, 106, 0, 0.3);
        outline: none;
    }
    .currency-toggle {
        display: flex;
        justify-content: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }
    .currency-btn {
        padding: 0.5rem 1rem;
        background: #E5E7EB;
        color: #1F2937;
        border: none;
        border-radius: 8px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .currency-btn.active {
        background: #F26A00;
        color: #fff;
    }
    .calculate-btn {
        display: block;
        width: 100%;
        padding: 0.9rem;
        background: #F26A00;
        color: #fff;
        border: none;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .calculate-btn:hover {
        background: #E55A00;
        transform: scale(1.03);
    }

    /* Result Section */
    .result-section {
        background: linear-gradient(135deg, #FFD700 0%, #F26A00 100%);
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        text-align: center;
        color: #fff;
        margin-bottom: 3rem;
        display: none;
    }
    .result-section.active {
        display: block;
        animation: fadeIn 0.8s ease-out;
    }
    .result-section h3 {
        font-size: clamp(1.5rem, 2.5vw, 2rem);
        font-weight: 700;
        margin-bottom: 1rem;
    }
    .result-amount {
        font-size: clamp(1.8rem, 3vw, 2.5rem);
        font-weight: 700;
        color: #1F2937;
        margin-bottom: 1.25rem;
    }
    .result-cta {
        padding: 0.75rem 1.5rem;
        background: #1F2937;
        color: #FFD700;
        border-radius: 25px;
        font-weight: 600;
        font-size: 1rem;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .result-cta:hover {
        background: #FFD700;
        color: #1F2937;
        transform: scale(1.03);
    }

    /* Animations */
    .fade-in {
        opacity: 0;
        transform: translateY(20px);
        animation: fadeIn 0.8s ease-out forwards;
    }
    @keyframes fadeIn {
        to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .calculator-section {
            padding: 3rem 0;
        }
        .calculator-card {
            padding: 1.5rem;
            max-width: 100%;
        }
        .result-section {
            padding: 1.5rem;
        }
        .form-group label {
            font-size: 1rem;
        }
        .form-group input, .form-group select {
            font-size: 0.95rem;
        }
    }
    @media (max-width: 576px) {
        .section-title {
            font-size: 1.8rem;
        }
        .section-title i {
            font-size: 1.5rem;
        }
        .form-group label {
            font-size: 0.9rem;
        }
        .form-group input, .form-group select {
            font-size: 0.9rem;
            padding: 0.6rem;
        }
        .calculate-btn {
            font-size: 1rem;
            padding: 0.75rem;
        }
        .currency-toggle {
            gap: 0.5rem;
        }
        .currency-btn {
            padding: 0.4rem 0.8rem;
            font-size: 0.9rem;
        }
        .result-section h3 {
            font-size: 1.4rem;
        }
        .result-amount {
            font-size: 1.8rem;
        }
        .result-cta {
            padding: 0.6rem 1.2rem;
            font-size: 0.9rem;
        }
    }
</style>

<!-- Calculator Section -->
<section class="calculator-section">
    <div class="calculator-container">
        <!-- Main Title -->
        <h1 class="section-title fade-in">
            <i class="fas fa-calculator"></i> Earnings Calculator
        </h1>

        <!-- Calculator Card -->
        <div class="calculator-card fade-in">
            <div class="currency-toggle">
                <button class="currency-btn" data-currency="NGN" onclick="toggleCurrency('NGN')">NGN (₦)</button>
                <button class="currency-btn active" data-currency="USD" onclick="toggleCurrency('USD')">USD ($)</button>
            </div>
            <div class="form-group">
                <label for="adverts">Number of Adverts Placed</label>
                <input type="number" id="adverts" min="1" value="1" placeholder="e.g., 10">
            </div>
            <div class="form-group">
                <label for="sales">Sales per Advert (<span id="currencySymbol">₦</span>)</label>
                <input type="number" id="sales" min="0" step="0.01" value="8000.00" placeholder="e.g., 8000.00">
            </div>
            <div class="form-group">
                <label for="referrals">Number of Referrals</label>
                <input type="number" id="referrals" min="0" value="0" placeholder="e.g., 5">
            </div>
            <div class="form-group">
                <label for="frequency">Earnings Frequency</label>
                <select id="frequency">
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly">Monthly</option>
                </select>
            </div>
            <button class="calculate-btn" onclick="calculateEarnings()">Calculate Earnings</button>
        </div>

        <!-- Result Section -->
        <div class="result-section" id="resultSection">
            <h3>Your Estimated Earnings</h3>
            <div class="result-amount" id="resultAmount">₦0.00</div>
            <a href="#" class="result-cta">Start Earning Now</a>
        </div>
    </div>
</section>

<!-- Calculator Logic -->
<script>
    let currentCurrency = 'NGN'; // Default to Naira
    const conversionRate = 1600; // 1 USD = 1600 NGN (update as needed)

    function toggleCurrency(currency) {
        currentCurrency = currency;
        const buttons = document.querySelectorAll('.currency-btn');
        buttons.forEach(btn => {
            btn.classList.toggle('active', btn.dataset.currency === currency);
        });

        const symbol = currency === 'NGN' ? '₦' : '$';
        document.getElementById('currencySymbol').textContent = symbol;

        // Reset sales input based on currency
        const salesInput = document.getElementById('sales');
        if (currency === 'NGN') {
            salesInput.value = '8000.00'; // Default Naira value
        } else {
            salesInput.value = '5.00'; // Default USD value
        }
    }

    function calculateEarnings() {
        const adverts = parseInt(document.getElementById('adverts').value) || 0;
        const sales = parseFloat(document.getElementById('sales').value) || 0;
        const referrals = parseInt(document.getElementById('referrals').value) || 0;
        const frequency = document.getElementById('frequency').value;

        let advertEarnings, salesEarnings, referralEarnings;

        if (currentCurrency === 'NGN') {
            // Naira calculations
            advertEarnings = adverts * 800; // ₦800 per advert
            salesEarnings = adverts * sales;
            referralEarnings = referrals * 16000; // ₦16,000 per referral
        } else {
            // USD calculations
            advertEarnings = adverts * 0.50; // $0.50 per advert
            salesEarnings = adverts * sales;
            referralEarnings = referrals * 10; // $10 per referral
        }

        let totalEarnings = advertEarnings + salesEarnings + referralEarnings;

        // Adjust based on frequency
        if (frequency === 'weekly') {
            totalEarnings *= 7;
        } else if (frequency === 'monthly') {
            totalEarnings *= 30;
        }

        // Display result with appropriate currency symbol
        const symbol = currentCurrency === 'NGN' ? '₦' : '$';
        document.getElementById('resultAmount').textContent = `${symbol}${totalEarnings.toFixed(2)}`;
        const resultSection = document.getElementById('resultSection');
        resultSection.classList.add('active');
    }

    // Initialize with Naira as default
    toggleCurrency('NGN');
</script>
@endsection