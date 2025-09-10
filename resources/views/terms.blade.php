@extends('layouts.app3')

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
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Terms Section */
    .terms-section {
        padding: 100px 0;
        background: #FFFFFF;
        min-height: 100vh;
    }
    .terms-section h1 {
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        font-weight: 700;
        color: #F26A00;
        text-align: center;
        margin-bottom: 60px;
        text-transform: uppercase;
        position: relative;
    }
    .terms-section h1::after {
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
    .terms-content {
        background: #F9FAFB;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        padding: 40px;
    }
    .terms-content h2 {
        font-size: clamp(1.75rem, 3vw, 2.25rem);
        font-weight: 600;
        color: #551A8A;
        margin-bottom: 20px;
    }
    .terms-content p {
        font-size: 1rem;
        color: #4B5563;
        margin-bottom: 20px;
    }
    .terms-content ul {
        list-style-type: disc;
        margin-left: 20px;
        margin-bottom: 20px;
    }
    .terms-content ul li {
        font-size: 1rem;
        color: #4B5563;
        margin-bottom: 10px;
    }
    .terms-content a {
        color: #F26A00;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .terms-content a:hover {
        color: #E55A00;
        text-decoration: underline;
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
    .terms-content { animation-delay: 0.2s; }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .terms-section {
            padding: 60px 0;
        }
        .terms-section h1 {
            font-size: 2.5rem;
        }
        .terms-content {
            padding: 30px;
        }
        .terms-content h2 {
            font-size: 1.75rem;
        }
        .terms-content p, .terms-content ul li {
            font-size: 0.95rem;
        }
    }
    @media (max-width: 576px) {
        .terms-section h1 {
            font-size: 2rem;
        }
        .terms-section h1::after {
            width: 80px;
        }
        .terms-content {
            padding: 20px;
        }
        .terms-content h2 {
            font-size: 1.5rem;
        }
        .terms-content p, .terms-content ul li {
            font-size: 0.9rem;
        }
    }
</style>

<!-- Terms Section -->
<section class="terms-section">
    <div class="container">
        <h1 class="fade-in">Terms of Service</h1>
        <div class="terms-content fade-in">
            <p>Last Updated: March 27, 2025</p>

            <p>Welcome to DigitalOnlineProducts ("DOP," "we," "us," or "our"). These Terms of Service ("Terms") govern your use of our website and services, which connect buyers and sellers with premium goods such as cassava, stock fish, plantain, and more, and offer investment opportunities. By accessing or using our platform, you agree to be bound by these Terms. If you do not agree, please do not use our services.</p>

            <h2>1. Eligibility</h2>
            <p>You must be at least 18 years old and capable of entering into a legally binding agreement to use our services. By using DOP, you represent that you meet these requirements.</p>

            <h2>2. Account Registration</h2>
            <p>To access certain features, you must create an account. You agree to:</p>
            <ul>
                <li>Provide accurate, current, and complete information during registration.</li>
                <li>Maintain the security of your password and account.</li>
                <li>Accept responsibility for all activities under your account.</li>
            </ul>

            <h2>3. Use of Services</h2>
            <p>You may use our platform to buy, sell, or invest in products. You agree not to:</p>
            <ul>
                <li>Use the platform for any illegal or unauthorized purpose.</li>
                <li>Post false, misleading, or harmful content.</li>
                <li>Interfere with the platform’s functionality or security.</li>
            </ul>

            <h2>4. Investments</h2>
            <p>DOP offers investment opportunities with specified packages and returns. Key terms include:</p>
            <ul>
                <li>Investments are subject to risk, and returns are not guaranteed.</li>
                <li>Withdrawals are available only after a minimum of 5 days from the investment start date, unless otherwise stated.</li>
                <li>We reserve the right to adjust investment terms or suspend services at our discretion.</li>
            </ul>

            <h2>5. Transactions</h2>
            <p>Buyers and sellers are responsible for fulfilling their transaction obligations. DOP:</p>
            <ul>
                <li>Acts as a facilitator and is not a party to the transaction.</li>
                <li>Does not guarantee the quality, safety, or legality of goods sold.</li>
                <li>May charge fees for transactions or investments, disclosed at the point of service.</li>
            </ul>

            <h2>6. Intellectual Property</h2>
            <p>All content on DOP (e.g., text, images, logos) is owned by us or our licensors. You may not reproduce, distribute, or modify it without permission.</p>

            <h2>7. Termination</h2>
            <p>We may suspend or terminate your account if you violate these Terms or for any reason at our sole discretion. Upon termination, your right to use our services ends immediately.</p>

            <h2>8. Limitation of Liability</h2>
            <p>DOP is provided "as is." We are not liable for:</p>
            <ul>
                <li>Losses arising from your use of the platform.</li>
                <li>Interruptions, errors, or delays in service.</li>
                <li>Indirect, incidental, or consequential damages.</li>
            </ul>

            <h2>9. Governing Law</h2>
            <p>These Terms are governed by the laws of [Your Jurisdiction, e.g., Nigeria]. Disputes will be resolved in the courts of [Your City/State].</p>

            <h2>10. Changes to Terms</h2>
            <p>We may update these Terms periodically. Changes will be posted here with an updated "Last Updated" date. Your continued use constitutes acceptance of the revised Terms.</p>

            <h2>11. Contact Us</h2>
            <p>For questions about these Terms, contact us at:</p>
            <ul>
                <li>Email: <a href="mailto:support@digitalonlineproducts.com">support@digitalonlineproducts.com</a></li>
                <li>Address: DigitalOnlineProducts, [Your Address], [City, State, ZIP]</li>
            </ul>
        </div>
    </div>
</section>
@endsection