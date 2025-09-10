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

    /* Privacy Section */
    .privacy-section {
        padding: 100px 0;
        background: #FFFFFF;
        min-height: 100vh;
    }
    .privacy-section h1 {
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        font-weight: 700;
        color: #F26A00;
        text-align: center;
        margin-bottom: 60px;
        text-transform: uppercase;
        position: relative;
    }
    .privacy-section h1::after {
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
    .privacy-content {
        background: #F9FAFB;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        padding: 40px;
    }
    .privacy-content h2 {
        font-size: clamp(1.75rem, 3vw, 2.25rem);
        font-weight: 600;
        color: #551A8A;
        margin-bottom: 20px;
    }
    .privacy-content p {
        font-size: 1rem;
        color: #4B5563;
        margin-bottom: 20px;
    }
    .privacy-content ul {
        list-style-type: disc;
        margin-left: 20px;
        margin-bottom: 20px;
    }
    .privacy-content ul li {
        font-size: 1rem;
        color: #4B5563;
        margin-bottom: 10px;
    }
    .privacy-content a {
        color: #F26A00;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .privacy-content a:hover {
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
    .privacy-content { animation-delay: 0.2s; }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .privacy-section {
            padding: 60px 0;
        }
        .privacy-section h1 {
            font-size: 2.5rem;
        }
        .privacy-content {
            padding: 30px;
        }
        .privacy-content h2 {
            font-size: 1.75rem;
        }
        .privacy-content p, .privacy-content ul li {
            font-size: 0.95rem;
        }
    }
    @media (max-width: 576px) {
        .privacy-section h1 {
            font-size: 2rem;
        }
        .privacy-section h1::after {
            width: 80px;
        }
        .privacy-content {
            padding: 20px;
        }
        .privacy-content h2 {
            font-size: 1.5rem;
        }
        .privacy-content p, .privacy-content ul li {
            font-size: 0.9rem;
        }
    }
</style>

<!-- Privacy Section -->
<section class="privacy-section">
    <div class="container">
        <h1 class="fade-in">Privacy Policy</h1>
        <div class="privacy-content fade-in">
            <p>Last Updated: March 27, 2025</p>

            <p>Welcome to DigitalOnlineProducts ("DOP," "we," "us," or "our"). We are committed to protecting your privacy and ensuring that your personal information is handled responsibly. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our website and services, which connect buyers and sellers with premium goods such as cassava, stock fish, plantain, and more.</p>

            <h2>1. Information We Collect</h2>
            <p>We may collect the following types of information:</p>
            <ul>
                <li><strong>Personal Information:</strong> Name, email address, phone number, and payment details when you register, invest, or transact on our platform.</li>
                <li><strong>Investment Data:</strong> Details about your investments, including package, amount, earnings, and duration.</li>
                <li><strong>Usage Data:</strong> Information about how you interact with our website, such as IP address, browser type, pages visited, and timestamps.</li>
                <li><strong>Cookies:</strong> We use cookies and similar technologies to enhance your experience and track usage patterns.</li>
            </ul>

            <h2>2. How We Use Your Information</h2>
            <p>Your information is used to:</p>
            <ul>
                <li>Provide and improve our services, including processing transactions and managing investments.</li>
                <li>Communicate with you about your account, updates, or promotions.</li>
                <li>Ensure the security of our platform and prevent fraud.</li>
                <li>Analyze usage trends to enhance user experience.</li>
            </ul>

            <h2>3. How We Share Your Information</h2>
            <p>We do not sell your personal information. We may share it with:</p>
            <ul>
                <li><strong>Service Providers:</strong> Third parties who assist with payment processing, hosting, or analytics (e.g., Google Analytics).</li>
                <li><strong>Legal Authorities:</strong> If required by law or to protect our rights and users.</li>
                <li><strong>Business Transfers:</strong> In the event of a merger, acquisition, or sale of assets.</li>
            </ul>

            <h2>4. Your Choices</h2>
            <p>You can:</p>
            <ul>
                <li>Update your account information via your profile settings.</li>
                <li>Opt out of promotional emails by clicking "unsubscribe" in our messages.</li>
                <li>Disable cookies through your browser settings, though this may affect functionality.</li>
            </ul>

            <h2>5. Data Security</h2>
            <p>We implement reasonable security measures to protect your information, such as encryption and secure servers. However, no system is completely secure, and we cannot guarantee absolute protection.</p>

            <h2>6. Data Retention</h2>
            <p>We retain your information as long as necessary to provide our services or comply with legal obligations. Inactive accounts may be deleted after a period of inactivity, subject to applicable laws.</p>

            <h2>7. Third-Party Links</h2>
            <p>Our website may contain links to third-party sites. We are not responsible for their privacy practices and encourage you to review their policies.</p>

            <h2>8. Children’s Privacy</h2>
            <p>Our services are not intended for individuals under 18. We do not knowingly collect data from children.</p>

            <h2>9. Changes to This Policy</h2>
            <p>We may update this Privacy Policy periodically. Changes will be posted here with an updated "Last Updated" date. Your continued use of our services constitutes acceptance of the revised policy.</p>

            <h2>10. Contact Us</h2>
            <p>If you have questions or concerns about this Privacy Policy, please contact us at:</p>
            <ul>
                <li>Email: <a href="mailto:support@digitalonlineproducts.com">support@digitalonlineproducts.com</a></li>
                <li>Address: DigitalOnlineProducts, [Your Address], [City, State, ZIP]</li>
            </ul>
        </div>
    </div>
</section>
@endsection