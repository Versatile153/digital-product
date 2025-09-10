@extends('layouts.app')

@section('content')


<style>
    /* FAQ Section */
    .faq-section {
        padding: 5rem 0;
        background: linear-gradient(135deg, #F9FAFB 0%, #E5E7EB 100%);
        margin-top:2rem;
    }
    .faq-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
    }
    .faq-section h1 {
        color: #F26A00;
        font-weight: 700;
        font-size: clamp(2.5rem, 5vw, 4rem);
        text-align: center;
        text-transform: uppercase;
        margin-bottom: 3rem;
    }
    .faq-column {
        margin-bottom: 3rem;
    }
    .faq-category h2 {
        color: #1F2937;
        font-weight: 600;
        font-size: clamp(1.75rem, 3vw, 2.5rem);
        margin-bottom: 1.5rem;
        border-bottom: 2px solid #FFD700;
        padding-bottom: 0.5rem;
    }
    .accordion-item {
        border: none;
        background: #fff;
        border-radius: 1rem;
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.1);
        margin-bottom: 1rem;
        overflow: hidden;
    }
    .accordion-button {
        background: #fff;
        color: #1F2937;
        font-weight: 500;
        font-size: clamp(1.25rem, 2vw, 1.5rem);
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        border: none;
        box-shadow: none;
        transition: background 0.3s ease;
    }
    .accordion-button:not(.collapsed) {
        background: #FFD700;
        color: #1F2937;
    }
    .accordion-button:focus {
        box-shadow: none;
        outline: none;
    }
    .faq-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        animation: pulse 2s infinite ease-in-out;
    }
    .accordion-body {
        padding: 1.5rem;
        color: #6B7280;
        font-size: clamp(0.875rem, 1.5vw, 1rem);
        line-height: 1.6;
    }
    /* Redesigned Visual Section */
    .faq-visual {
        margin: 4rem 0;
        padding: 3rem 2rem;
        background: linear-gradient(135deg, #fff 0%, #F9FAFB 100%);
        border-radius: 1.5rem;
        box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.1);
        position: relative;
        text-align: center;
        overflow: hidden;
    }
    .faq-visual h3 {
        color: #F26A00;
        font-weight: 700;
        font-size: clamp(1.75rem, 3vw, 2.5rem);
        margin-bottom: 2rem;
        position: relative;
        z-index: 1;
    }
    .faq-visual .faq-image {
        width: 100%;
        max-width: 550px;
        height: auto;
        border-radius: 1rem;
        border: 4px dashed #FFD700;
        transition: transform 0.5s ease, opacity 0.5s ease;
        position: relative;
        z-index: 1;
    }
    .faq-visual:hover .faq-image {
        transform: scale(1.08) rotate(1deg);
        opacity: 0.9;
    }
    .faq-visual::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('data:image/svg+xml,<svg viewBox="0 0 24 24" fill="none" stroke="#F26A00" stroke-width="1"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16zM12 6v6l4 2"/></svg>') repeat;
        opacity: 0.1;
        animation: drift 20s infinite linear;
    }
    /* Redesigned CTA Section */
    .faq-cta {
        padding: 3rem 2rem;
        background: #1F2937;
        border-radius: 1.5rem;
        box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.2);
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .faq-cta h2 {
        color: #FFD700;
        font-weight: 700;
        font-size: clamp(2rem, 4vw, 3.5rem);
        margin-bottom: 1.5rem;
        text-transform: uppercase;
        letter-spacing: 0.05rem;
        position: relative;
        z-index: 1;
    }
    .faq-cta p {
        color: #F9FAFB;
        font-size: clamp(1.125rem, 2vw, 1.5rem);
        margin-bottom: 2rem;
        font-weight: 500;
        position: relative;
        z-index: 1;
    }
    .faq-cta .cta-btn {
        background: #F26A00;
        color: #fff;
        padding: 1rem 2.5rem;
        border: 2px solid #FFD700;
        border-radius: 3rem;
        font-size: clamp(1.125rem, 2vw, 1.25rem);
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        position: relative;
        z-index: 1;
    }
    .faq-cta .cta-btn:hover {
        background: #FFD700;
        color: #1F2937;
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1.5rem rgba(242, 106, 0, 0.5);
    }
    .faq-cta::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(242, 106, 0, 0.2), transparent);
        animation: sweep 6s infinite linear;
    }

    /* Animations */
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }
    @keyframes drift {
        0% { background-position: 0 0; }
        100% { background-position: 100px 100px; }
    }
    @keyframes sweep {
        0% { transform: translateX(-100%) rotate(45deg); }
        100% { transform: translateX(100%) rotate(45deg); }
    }

    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .faq-column {
            margin-bottom: 2rem;
        }
    }
    @media (max-width: 768px) {
        .faq-section {
            padding: 3rem 0;
        }
        .faq-visual, .faq-cta {
            padding: 2rem;
        }
        .faq-visual .faq-image {
            max-width: 400px;
        }
    }
    @media (max-width: 576px) {
        .faq-category, .faq-cta {
            padding: 1.5rem;
        }
        .accordion-button {
            padding: 1rem;
        }
        .accordion-body {
            padding: 1rem;
        }
        .faq-icon {
            width: 30px;
            height: 30px;
        }
        .faq-visual .faq-image {
            max-width: 300px;
        }
        .faq-cta .cta-btn {
            padding: 0.75rem 2rem;
        }
    }
</style>

<!-- FAQ Section -->
<section id="faq" class="faq-section">
    <div class="faq-container">
        <h1>Frequently Asked Questions</h1>
        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-6 col-md-12 faq-column">
                <!-- General Questions -->
                <div class="faq-category">
                    <h2>General</h2>
                    <div class="accordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#general1" aria-expanded="false" aria-controls="general1">
                                    <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="#F26A00" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/>
                                        <path d="M12 16v-4m0-4h.01"/>
                                    </svg>
                                    What is DigitalOnlineProducts?
                                </button>
                            </h3>
                            <div id="general1" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    DigitalOnlineProducts is a multinational e-commerce platform connecting buyers and sellers of unprocessed food products, delivered electronically. We empower users to create online stores and earn profits.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#general2" aria-expanded="false" aria-controls="general2">
                                    <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="#F26A00" stroke-width="2">
                                        <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16z"/>
                                        <path d="M12 6v6l4 2"/>
                                    </svg>
                                    How does it work?
                                </button>
                            </h3>
                            <div id="general2" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    Sign up, fund your store with an investment (₦2,000 - ₦5,000,000), market our products online, and earn returns (30%-50%) within 3-5 days based on your tier.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#general3" aria-expanded="false" aria-controls="general3">
                                    <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="#F26A00" stroke-width="2">
                                        <path d="M12 2v20M2 12h20"/>
                                    </svg>
                                    Who can join?
                                </button>
                            </h3>
                            <div id="general3" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    Anyone 18+ with internet access and a bank account can join, regardless of location. No prior experience needed!
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#general4" aria-expanded="false" aria-controls="general4">
                                    <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="#F26A00" stroke-width="2">
                                        <path d="M2 12h20M12 2v20"/>
                                    </svg>
                                    Is it safe to use?
                                </button>
                            </h3>
                            <div id="general4" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    Yes, we use secure payment gateways and encryption to protect your data and transactions.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Earning Questions -->
                <div class="faq-category">
                    <h2>Earning with Us</h2>
                    <div class="accordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#earning1" aria-expanded="false" aria-controls="earning1">
                                    <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="#F26A00" stroke-width="2">
                                        <path d="M12 2v20M2 12h20M5 5l14 14M5 19L19 5"/>
                                    </svg>
                                    How much can I earn?
                                </button>
                            </h3>
                            <div id="earning1" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    Earnings depend on your investment: ₦2,000 yields 30% in 3 days, up to ₦5,000,000 yielding 50% in 5 days. Referrals add 5%-10%.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#earning2" aria-expanded="false" aria-controls="earning2">
                                    <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="#F26A00" stroke-width="2">
                                        <path d="M20 7H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/>
                                        <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    </svg>
                                    How do I withdraw my earnings?
                                </button>
                            </h3>
                            <div id="earning2" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    Profits are credited daily. Request withdrawals via your dashboard; funds reach your bank in 24-48 hours.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#earning3" aria-expanded="false" aria-controls="earning3">
                                    <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="#F26A00" stroke-width="2">
                                        <path d="M12 2v20M5 5h14M5 19h14"/>
                                    </svg>
                                    Are there withdrawal fees?
                                </button>
                            </h3>
                            <div id="earning3" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    No fees for withdrawals above ₦10,000. A small ₦500 fee applies to smaller amounts.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#earning4" aria-expanded="false" aria-controls="earning4">
                                    <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="#F26A00" stroke-width="2">
                                        <path d="M3 3h18v18H3z"/>
                                        <path d="M7 7h10v10H7z"/>
                                    </svg>
                                    What’s the minimum investment?
                                </button>
                            </h3>
                            <div id="earning4" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    The minimum investment is ₦2,000, offering a 30% return in 3 days.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-6 col-md-12 faq-column">
                <!-- Referral Questions -->
                <div class="faq-category">
                    <h2>Referrals</h2>
                    <div class="accordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#referral1" aria-expanded="false" aria-controls="referral1">
                                    <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="#F26A00" stroke-width="2">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                        <circle cx="9" cy="7" r="4"/>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                        <circle cx="19" cy="7" r="4"/>
                                    </svg>
                                    How does the referral program work?
                                </button>
                            </h3>
                            <div id="referral1" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    Invite friends with your unique link. Earn 5%-10% of their investment when they join and fund their store.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#referral2" aria-expanded="false" aria-controls="referral2">
                                    <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="#F26A00" stroke-width="2">
                                        <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm1 15h-2v-2h2zm0-4h-2V7h2z"/>
                                    </svg>
                                    Is there a referral limit?
                                </button>
                            </h3>
                            <div id="referral2" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    No limit! Refer as many people as you like to maximize your earnings.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#referral3" aria-expanded="false" aria-controls="referral3">
                                    <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="#F26A00" stroke-width="2">
                                        <path d="M5 12h14M12 5v14"/>
                                    </svg>
                                    When do I get referral bonuses?
                                </button>
                            </h3>
                            <div id="referral3" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    Bonuses are credited instantly once your referral’s investment is confirmed.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#referral4" aria-expanded="false" aria-controls="referral4">
                                    <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="#F26A00" stroke-width="2">
                                        <path d="M12 2v20M5 5l14 14"/>
                                    </svg>
                                    Can I refer internationally?
                                </button>
                            </h3>
                            <div id="referral4" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    Yes, our platform is global—refer anyone, anywhere!
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Technical Support Questions -->
                <div class="faq-category">
                    <h2>Technical Support</h2>
                    <div class="accordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#support1" aria-expanded="false" aria-controls="support1">
                                    <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="#F26A00" stroke-width="2">
                                        <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                                    </svg>
                                    What if I face technical issues?
                                </button>
                            </h3>
                            <div id="support1" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    Contact support via email (support@digitalonlineproducts.com) or WhatsApp (+1 (234) 567-890). We respond within 24 hours.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#support2" aria-expanded="false" aria-controls="support2">
                                    <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="#F26A00" stroke-width="2">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/>
                                        <path d="M12 6v6l3 3"/>
                                    </svg>
                                    How long does it take to resolve issues?
                                </button>
                            </h3>
                            <div id="support2" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    Most issues are resolved within 24-48 hours; urgent cases are prioritized.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#support3" aria-expanded="false" aria-controls="support3">
                                    <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="#F26A00" stroke-width="2">
                                        <path d="M12 2v20M5 5l14 14M5 19L19 5"/>
                                    </svg>
                                    What if I forget my password?
                                </button>
                            </h3>
                            <div id="support3" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    Use the “Forgot Password” link on the login page to reset it via email.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#support4" aria-expanded="false" aria-controls="support4">
                                    <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="#F26A00" stroke-width="2">
                                        <path d="M2 12h20M5 5l14 14"/>
                                    </svg>
                                    Is support available 24/7?
                                </button>
                            </h3>
                            <div id="support4" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    Support operates 24/7 for urgent issues; regular inquiries are handled during business hours.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Redesigned Visual Section -->
        <div class="faq-visual">
            <h3>Dive Into Our FAQs</h3>
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRbSWn0CqOnkR9Bz-xfl9aMRBcTnsO0gBE0iQ&s" alt="FAQ Illustration" class="faq-image">
        </div>

        <!-- Redesigned CTA Section -->
        <div class="faq-cta">
            <h2>Need More Clarity?</h2>
            <p>Unlock all the answers you need—connect with us today and start your journey!</p>
            <a href="/contact/digital" class="cta-btn">Reach Out Now</a>
        </div>
    </div>
</section>
@endsection