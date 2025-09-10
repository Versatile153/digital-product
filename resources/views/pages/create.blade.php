@extends('layouts.app3')

@section('content')
<style>
    /* Base Styles */
    body {
        background: linear-gradient(135deg, #F9FAFB 0%, #EDE9FE 100%);
        font-family: 'Poppins', sans-serif;
        color: #1F2937;
        line-height: 1.6;
        margin: 0;
        padding: 0;
        overflow-x: hidden;
    }

    /* Profile Section */
    .profile-section {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 15px;
    }
    .profile-container {
        width: 100%;
        max-width: 720px;
        background: #FFFFFF;
        border-radius: 25px;
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
        padding: 40px;
        position: relative;
        z-index: 1;
    }
    .form-title {
        font-size: clamp(1.75rem, 3vw, 2.25rem);
        font-weight: 700;
        color: #551A8A;
        text-align: center;
        margin-bottom: 35px;
        text-transform: uppercase;
    }
    .form-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 3px;
        background: #F26A00;
        margin: 8px auto 0;
        border-radius: 2px;
    }

    /* Form Styles */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        align-items: start;
    }
    .form-group {
        display: flex;
        flex-direction: column;
    }
    .form-control {
        border-radius: 20px;
        border: 2px solid #E5E7EB;
        padding: 12px 18px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #F9FAFB;
        color: #1F2937;
        width: 100%;
        box-sizing: border-box;
    }
    .form-control:focus {
        border-color: #F26A00;
        box-shadow: 0 0 8px rgba(242, 106, 0, 0.2);
        outline: none;
    }
    .form-control.is-invalid {
        border-color: #DC3545;
    }
    .form-control::placeholder {
        color: #9CA3AF;
        opacity: 0.9;
    }
    textarea.form-control {
        resize: vertical;
        min-height: 90px;
        border-radius: 15px;
    }
    .text-danger {
        color: #DC3545;
        font-size: 0.85rem;
        margin-top: 5px;
    }
    .btn-submit {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #F26A00 0%, #E55A00 100%);
        color: #FFFFFF;
        border: none;
        border-radius: 25px;
        font-weight: 600;
        font-size: 1.1rem;
        text-transform: uppercase;
        transition: all 0.3s ease;
        margin-top: 20px;
    }
    .btn-submit:hover {
        background: linear-gradient(135deg, #E55A00 0%, #D04A00 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(242, 106, 0, 0.3);
    }

    /* reCAPTCHA Styling */
    .recaptcha-container {
        margin: 20px 0;
        display: flex;
        justify-content: center;
    }
    .g-recaptcha iframe {
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    /* Animations */
    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .fade-in {
        opacity: 0;
        animation: fadeIn 0.6s ease-out forwards;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .profile-container {
            padding: 30px;
            max-width: 600px;
        }
        .form-title {
            font-size: 1.75rem;
        }
        .form-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        .form-control {
            padding: 11px 16px;
            font-size: 0.95rem;
        }
        .btn-submit {
            padding: 13px;
            font-size: 1rem;
        }
    }
    @media (max-width: 576px) {
        .profile-section {
            padding: 30px 10px;
        }
        .profile-container {
            padding: 20px;
            border-radius: 20px;
            max-width: 100%;
        }
        .form-title {
            font-size: 1.5rem;
        }
        .form-title::after {
            width: 50px;
        }
        .form-control {
            padding: 10px 14px;
            font-size: 0.9rem;
        }
        .btn-submit {
            padding: 12px;
            font-size: 0.95rem;
        }
        .recaptcha-container {
            margin: 15px 0;
        }
    }
</style>

<!-- reCAPTCHA Script -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<!-- Profile Section -->
<section class="profile-section">
    <div class="profile-container fade-in">
        <h2 class="form-title">Create Your DOP Profile</h2>

        <form action="/profile" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" placeholder="Full Name" value="{{ old('name', Auth::user()->name) }}" required>
                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="Email" value="{{ old('email', Auth::user()->email) }}" required>
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <input type="text" class="form-control @error('phone_number') is-invalid @enderror" name="phone_number" placeholder="Phone Number" value="{{ old('phone_number') }}" required>
                    @error('phone_number')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" accept="image/*">
                    @error('image')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <input type="text" class="form-control @error('bank_name') is-invalid @enderror" name="bank_name" placeholder="Bank Name" value="{{ old('bank_name') }}" required>
                    @error('bank_name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <input type="text" class="form-control @error('account_number') is-invalid @enderror" name="account_number" placeholder="Account Number" value="{{ old('account_number') }}" required>
                    @error('account_number')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <input type="text" class="form-control @error('account_name') is-invalid @enderror" name="account_name" placeholder="Account Name" value="{{ old('account_name') }}" required>
                    @error('account_name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <textarea class="form-control @error('address') is-invalid @enderror" name="address" rows="2" placeholder="Address" required>{{ old('address') }}</textarea>
                    @error('address')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

           

            <!-- Submit Button -->
            <button type="submit" class="btn-submit">Submit Profile</button>
        </form>
    </div>
</section>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 3000,
            background: '#EDE9FE',
            color: '#551A8A',
            iconColor: '#F26A00'
        });
    </script>
@endif

@endsection