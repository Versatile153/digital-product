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
  
    .register-section {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 20px;
        background: #FFFFFF;
    }
    .register-container {
        width: 100%;
        background: #F9FAFB;
        border-radius: 25px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        display: flex;
        flex-direction: row;
        overflow: hidden;
    }
    .left-section {
        flex: 1;
        background: linear-gradient(135deg, #F26A00 0%, #551A8A 100%);
        color: #FFFFFF;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        position: relative;
        clip-path: polygon(0 0, 85% 0, 100% 100%, 0 100%);
    }
    .left-overlay {
        position: absolute;
        inset: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23FFFFFF" fill-opacity="0.2" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,208C672,213,768,203,864,192C960,181,1056,171,1152,181.3C1248,192,1344,224,1392,240L1440,256L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path></svg>') no-repeat bottom;
        background-size: cover;
        z-index: 1;
    }
    .left-content {
        position: relative;
        z-index: 2;
    }
    .left-section h2 {
        font-size: clamp(2rem, 4vw, 2.75rem);
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }
    .left-section p {
        font-size: clamp(0.95rem, 1.5vw, 1.1rem);
        opacity: 0.9;
        line-height: 1.7;
    }
    .right-section {
        flex: 1;
        padding: 40px;
        background: #F9FAFB;
    }
    .right-section h3 {
        font-size: clamp(1.75rem, 3vw, 2.25rem);
        font-weight: 700;
        color: #551A8A;
        margin-bottom: 30px;
        text-align: center;
    }
    .social-buttons {
        margin-bottom: 25px;
    }
    .social-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 12px;
        border: 2px solid #E5E7EB;
        border-radius: 25px;
        text-decoration: none;
        color: #1F2937;
        background: #FFFFFF;
        margin-bottom: 15px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    .social-btn:hover {
        background: #F26A00;
        color: #FFFFFF;
        border-color: #F26A00;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(242, 106, 0, 0.3);
    }
    .social-btn img {
        width: 24px;
        height: 24px;
        margin-right: 10px;
    }
    .divider {
        text-align: center;
        margin: 25px 0;
        color: #4B5563;
        font-weight: 500;
        position: relative;
        font-size: 1rem;
    }
    .divider::before, .divider::after {
        content: '';
        position: absolute;
        top: 50%;
        width: 40%;
        height: 2px;
        background: #E5E7EB;
    }
    .divider::before { left: 0; }
    .divider::after { right: 0; }
    .form-control {
        border-radius: 25px;
        border: 2px solid #E5E7EB;
        padding: 12px 20px;
        font-size: 1rem;
        transition: all 0.3s ease;
        margin-bottom: 20px;
    }
    .form-control:focus {
        border-color: #F26A00;
        box-shadow: 0 0 8px rgba(242, 106, 0, 0.3);
        outline: none;
    }
    .form-control.is-invalid:focus {
        box-shadow: 0 0 8px rgba(220, 53, 69, 0.3);
    }
    .alert-info {
        background: #EDE9FE;
        border-color: #551A8A;
        color: #551A8A;
        border-radius: 15px;
        padding: 10px 15px;
        font-size: 0.95rem;
    }
    .alert-info .btn-close {
        filter: invert(30%) sepia(50%) saturate(2000%) hue-rotate(250deg);
    }
    .register-btn {
        width: 100%;
        padding: 14px;
        background: #F26A00;
        color: #FFFFFF;
        border: none;
        border-radius: 25px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
    }
    .register-btn:hover {
        background: #E55A00;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(242, 106, 0, 0.4);
    }
    .form-check-input {
        border-radius: 50%;
        width: 18px;
        height: 18px;
    }
    .form-check-input:checked {
        background-color: #F26A00;
        border-color: #F26A00;
    }
    .form-check-label {
        color: #4B5563;
        font-size: 0.95rem;
    }
    .form-check-label a {
        color: #F26A00;
        text-decoration: underline;
        transition: color 0.3s ease;
    }
    .form-check-label a:hover {
        color: #E55A00;
    }
    .login-link {
        text-align: center;
        margin-top: 25px;
        color: #4B5563;
        font-size: 0.95rem;
    }
    .login-link a {
        color: #F26A00;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .login-link a:hover {
        color: #E55A00;
        text-decoration: underline;
    }
    .recaptcha-container {
        margin-bottom: 20px;
        display: flex;
        justify-content: center;
    }
    .g-recaptcha iframe {
        border-radius: 10px;
    }
    .invalid-feedback-recaptcha {
        color: #DC3545;
        font-size: 0.875rem;
        text-align: center;
        margin-top: -10px;
        margin-bottom: 20px;
    }
    .fab-container {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 1000;
    }
    .fab-btn {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #551A8A;
        color: #FFFFFF;
        font-size: 1.5rem;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }
    .fab-btn:hover {
        transform: rotate(90deg);
        background: #7C3AED;
    }
    .fab-actions {
        position: absolute;
        bottom: 80px;
        right: 0;
        display: flex;
        flex-direction: column;
        gap: 15px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(20px);
        transition: all 0.3s ease;
    }
    .fab-actions.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    .fab-action-btn {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #F26A00;
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .fab-action-btn:hover {
        background: #E55A00;
        transform: scale(1.1);
        box-shadow: 0 4px 15px rgba(242, 106, 0, 0.3);
    }
    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .fade-in {
        opacity: 0;
        animation: fadeIn 0.8s ease-out forwards;
    }
    @media (max-width: 992px) {
        .register-container {
            flex-direction: column;
            max-width: 600px;
        }
        .left-section {
            clip-path: none;
            padding: 30px;
        }
    }
    @media (max-width: 768px) {
        .register-section {
            padding: 20px;
        }
        .register-container {
            border-radius: 15px;
        }
        .left-section, .right-section {
            padding: 25px;
        }
        .left-section h2 {
            font-size: 2rem;
        }
        .left-section p {
            font-size: 0.95rem;
        }
        .right-section h3 {
            font-size: 1.75rem;
        }
    }
    @media (max-width: 576px) {
        .left-section h2 {
            font-size: 1.75rem;
        }
        .left-section p {
            font-size: 0.9rem;
        }
        .right-section h3 {
            font-size: 1.5rem;
        }
        .social-btn {
            padding: 10px;
            font-size: 0.9rem;
        }
        .register-btn {
            padding: 12px;
            font-size: 1rem;
        }
        .fab-btn {
            width: 50px;
            height: 50px;
            font-size: 1.25rem;
        }
        .fab-action-btn {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
    }
</style>

<!-- reCAPTCHA Script -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<!-- Register Section -->
<section class="register-section">
    <div class="register-container fade-in">
        <!-- Left Section -->
        <div class="left-section">
            <div class="left-overlay"></div>
            <div class="left-content">
                <h2>Welcome Aboard!</h2>
                <p>Join DigitalOnlineProducts to connect buyers and sellers with premium products like cassava, stock fish, and plantain. Start your journey today!</p>
            </div>
        </div>

        <!-- Right Section -->
        <div class="right-section">
            <h3>Sign Up Now</h3>

            <!-- Social Buttons -->
            <div class="social-buttons">
                <a href="" class="social-btn">
                    <img src="https://img.icons8.com/color/48/000000/google-logo.png" alt="Google">
                    Sign up with Google
                </a>
                <a href="#" class="social-btn">
                    <img src="https://img.icons8.com/color/48/000000/facebook-new.png" alt="Facebook">
                    Sign up with Facebook
                </a>
            </div>

            <!-- Divider -->
            <div class="divider">OR</div>

            <!-- Registration Form -->
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Referral Info -->
                @if(request('ref'))
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <strong>Referral Code:</strong> {{ request('ref') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Referral Code Input -->
                <div class="mb-3">
                    <input type="text" class="form-control @error('referral_code') is-invalid @enderror"
                           name="referral_code" value="{{ old('referral_code', request('ref')) }}" placeholder="Referral Code (Optional)">
                    @error('referral_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Name -->
                <div class="mb-3">
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                           name="name" value="{{ old('name') }}" placeholder="Full Name" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email/Phone -->
                <div class="mb-3">
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email') }}" placeholder="Email or Phone Number" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password with eye toggle -->
                <div class="mb-3 position-relative">
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                           name="password" id="password" placeholder="Password" required>
                    <span class="position-absolute top-50 end-0 translate-middle-y pe-3" style="cursor: pointer;" onclick="toggleVisibility('password', 'toggleEye1')">
                        <i class="fa fa-eye" id="toggleEye1"></i>
                    </span>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Confirm Password with eye toggle -->
                <div class="mb-3 position-relative">
                    <input type="password" class="form-control"
                           name="password_confirmation" id="password_confirmation" placeholder="Confirm Password" required>
                    <span class="position-absolute top-50 end-0 translate-middle-y pe-3" style="cursor: pointer;" onclick="toggleVisibility('password_confirmation', 'toggleEye2')">
                        <i class="fa fa-eye" id="toggleEye2"></i>
                    </span>
                </div>

                <!-- Terms Checkbox -->
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="termsCheckbox" required>
                    <label class="form-check-label" for="termsCheckbox">
                        I agree to the <a href="#">Terms & Privacy</a>
                    </label>
                </div>

                <!-- Register Button -->
                <button type="submit" class="register-btn">Create Account</button>
            </form>

            <!-- JavaScript for toggling password visibility -->
            <script>
                function toggleVisibility(inputId, iconId) {
                    const input = document.getElementById(inputId);
                    const icon = document.getElementById(iconId);

                    if (input.type === "password") {
                        input.type = "text";
                        icon.classList.remove("fa-eye");
                        icon.classList.add("fa-eye-slash");
                    } else {
                        input.type = "password";
                        icon.classList.remove("fa-eye-slash");
                        icon.classList.add("fa-eye");
                    }
                }
            </script>

            <!-- Login Link -->
            <div class="login-link">
                Already a member? <a href="{{ route('login') }}">Log In</a>
            </div>
        </div>
    </div>

    <!-- FAB Container -->
    <div class="fab-container">
        <button class="fab-btn" id="fabBtn">
            <i class="fas fa-plus"></i>
        </button>
        <div class="fab-actions" id="fabActions">
            <a href="{{ route('home') }}" class="fab-action-btn" title="Home">
                <i class="fas fa-home"></i>
            </a>
            <a href="/about/digital" class="fab-action-btn" title="About">
                <i class="fas fa-info-circle"></i>
            </a>
            <a href="{{ route('login') }}" class="fab-action-btn" title="Login">
                <i class="fas fa-sign-in-alt"></i>
            </a>
        </div>
    </div>
</section>

<script>
    const fabBtn = document.getElementById('fabBtn');
    const fabActions = document.getElementById('fabActions');

    fabBtn.addEventListener('click', () => {
        fabActions.classList.toggle('show');
    });

    document.addEventListener('click', (e) => {
        if (!fabBtn.contains(e.target) && !fabActions.contains(e.target)) {
            fabActions.classList.remove('show');
        }
    });
</script>
@endsection