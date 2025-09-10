@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS assumed in layouts.app; included here for reference -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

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

    /* Contact Us Section */
    .contact-us {
        padding: 100px 0;
        background: #FFFFFF;
        position: relative;
    }
    .contact-us h2 {
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        font-weight: 700;
        color: #F26A00;
        text-align: center;
        margin-bottom: 60px;
        text-transform: uppercase;
        letter-spacing: 1px;
        position: relative;
    }
    .contact-us h2::after {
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

    /* Contact Form and Info Cards */
    .contact-form-card, .contact-info-card {
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        padding: 30px;
        background: #F9FAFB;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .contact-form-card:hover, .contact-info-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
    }
    .contact-form-card h3, .contact-info-card h3 {
        font-size: clamp(1.75rem, 3vw, 2rem);
        font-weight: 600;
        color: #551A8A;
        margin-bottom: 20px;
    }
    .contact-form-card .form-label {
        font-weight: 500;
        color: #1F2937;
        margin-bottom: 5px;
    }
    .contact-form-card .form-control {
        border: 2px solid #E5E7EB;
        border-radius: 10px;
        padding: 10px 15px;
        font-size: 1rem;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }
    .contact-form-card .form-control:focus {
        border-color: #F26A00;
        box-shadow: 0 0 8px rgba(242, 106, 0, 0.3);
        outline: none;
    }
    .submit-btn {
        background: #F26A00;
        border: none;
        border-radius: 25px;
        padding: 12px 30px;
        font-weight: 600;
        font-size: 1.1rem;
        color: #FFFFFF;
        transition: all 0.3s ease;
        width: 100%;
    }
    .submit-btn:hover {
        background: #E55A00;
        transform: scale(1.03);
    }

    /* Contact Info Card */
    .contact-info-card p {
        font-size: clamp(0.95rem, 1.5vw, 1.1rem);
        color: #4B5563;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .contact-info-card svg {
        width: 20px;
        height: 20px;
        fill: #F26A00;
    }
    .contact-info-card a {
        color: #F26A00;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s ease;
    }
    .contact-info-card a:hover {
        color: #E55A00;
    }

    /* Social Links */
    .contact-social {
        text-align: center;
        margin: 60px 0;
    }
    .contact-social h3 {
        font-size: clamp(1.75rem, 3vw, 2rem);
        font-weight: 600;
        color: #551A8A;
        margin-bottom: 30px;
    }
    .social-links {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
    }
    .social-links a {
        background: #F26A00;
        color: #FFFFFF;
        padding: 10px 25px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 1rem;
        text-decoration: none;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .social-links a:hover {
        background: #E55A00;
        transform: scale(1.05);
    }
    .social-links svg {
        width: 18px;
        height: 18px;
        fill: #FFFFFF;
    }

    /* CTA Section */
    .contact-cta {
        background: linear-gradient(135deg, #551A8A 0%, #7C3AED 100%);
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
    .contact-cta h3 {
        font-size: clamp(2rem, 4vw, 2.5rem);
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }
    .contact-cta p {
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
    .contact-form-card { animation-delay: 0.2s; }
    .contact-info-card { animation-delay: 0.4s; }
    .contact-social { animation-delay: 0.6s; }
    .contact-cta { animation-delay: 0.8s; }

    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .contact-form-card, .contact-info-card {
            margin-bottom: 30px;
        }
    }
    @media (max-width: 768px) {
        .contact-us {
            padding: 60px 0;
        }
        .contact-us h2 {
            font-size: 2.5rem;
        }
        .contact-form-card, .contact-info-card, .contact-cta {
            padding: 25px;
        }
        .contact-form-card h3, .contact-info-card h3 {
            font-size: 1.75rem;
        }
        .contact-cta {
            padding: 40px 20px;
        }
        .social-links {
            gap: 15px;
        }
    }
    @media (max-width: 576px) {
        .contact-us h2 {
            font-size: 2rem;
        }
        .contact-us h2::after {
            width: 80px;
        }
        .contact-form-card h3, .contact-info-card h3 {
            font-size: 1.5rem;
        }
        .contact-cta h3 {
            font-size: 1.75rem;
        }
        .contact-cta p {
            font-size: 1rem;
        }
        .submit-btn {
            padding: 10px 20px;
            font-size: 1rem;
        }
        .cta-btn {
            padding: 12px 25px;
            font-size: 1rem;
        }
        .social-links a {
            padding: 8px 20px;
            font-size: 0.9rem;
        }
        .contact-info-card p {
            font-size: 0.95rem;
        }
    }
</style>

<!-- Contact Us Section -->
<section id="contact" class="contact-us">
    <div class="container">
        <h2 class="fade-in">Contact DOP</h2>
        <div class="row g-4">
            <!-- Contact Form -->
            <div class="col-lg-6 col-md-12">
                <div class="contact-form-card fade-in">
                    <h3>Get in Touch</h3>
                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="submit-btn btn">Send Message</button>
                    </form>
                </div>
            </div>
            <!-- Contact Info -->
            <div class="col-lg-6 col-md-12">
                <div class="contact-info-card fade-in">
                    <h3>Contact Details</h3>
                    <p>
                        <svg viewBox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm-2 12H6v-2h12v2zm0-4H6v-2h12v2zm0-4H6V6h12v2z"/></svg>
                        <strong>Phone:</strong> <a href="tel: +44792066194"> +44792066194</a>
                    </p>
                    <p>
                        <svg viewBox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm-8 11-8-5V8l8 5 8-5v2l-8 5z"/></svg>
                        <strong>WhatsApp:</strong> <a href="https://wa.me/ +44792066194" target="_blank"> +44792066194</a>
                    </p>
                    <p>
                        <svg viewBox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm-8 11-8-5V8l8 5 8-5v2l-8 5z"/></svg>
                        <strong>Email:</strong> <a href="mailto:support@digitalonlineproducts.com">support@digitalonlineproducts.com</a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Social Links -->
        <div class="contact-social fade-in">
            <h3>Connect with Us</h3>
            <div class="social-links">
                <a href="https://facebook.com/digitalonlineproducts" target="_blank">
                    <svg viewBox="0 0 24 24"><path d="M22 12a10 10 0 1 0-11 10V14h-3v-3h3V9a3 3 0 0 1 3-3h3v3h-3a1 1 0 0 0-1 1v2h4l-1 3h-3v8a10 10 0 0 0 6-18z"/></svg>
                    Facebook
                </a>
                <a href="https://twitter.com/digitalonlineproducts" target="_blank">
                    <svg viewBox="0 0 24 24"><path d="M22 4a18 18 0 0 1-5 1 9 9 0 0 0 4-5 18 18 0 0 1-6 2 9 9 0 0 0-10 9 18 18 0 0 1-13-5 9 9 0 0 0 3 12 18 18 0 0 1-5-1 9 9 0 0 0 7 4 18 18 0 0 1-11 4 18 18 0 0 0 10-3 18 18 0 0 0 6-15v-1A18 18 0 0 0 22 4z"/></svg>
                    Twitter
                </a>
                <a href="https://instagram.com/digitalonlineproducts" target="_blank">
                    <svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-10 10 10 10 0 0 0 10 10 10 10 0 0 0 10-10A10 10 0 0 0 12 2zm0 18a8 8 0 0 1-8-8 8 8 0 0 1 8-8 8 8 0 0 1 8 8 8 8 0 0 1-8 8zm5-13h-2a1 1 0 0 0-1 1v2h-2a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h2v2a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-2h2a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1h-2V8a1 1 0 0 0-1-1z"/></svg>
                    Instagram
                </a>
                <a href="https://wa.me/1234567890" target="_blank">
                    <svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-10 10 10 10 0 0 0 10 10 10 10 0 0 0 10-10A10 10 0 0 0 12 2zm4 15-2-1-2 1-1-2-1-2 1-2 2-1 2 1 1 2 1 2-1 2z"/></svg>
                    WhatsApp
                </a>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="contact-cta fade-in">
            <div class="cta-overlay"></div>
            <div class="cta-content">
                <h3>Ready to Reach Out?</h3>
                <p>Have questions, partnership ideas, or ready to join our platform? Contact us today and let’s start something great together!</p>
                <a href="{{ route('register') }}" class="cta-btn">Sign Up Now</a>
            </div>
        </div>
    </div>
</section>
@endsection