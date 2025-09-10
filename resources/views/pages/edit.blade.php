@extends('layouts.app3')

@section('content')
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #F26A00, #FF8C00);
            --shadow-light: 0 6px 20px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(150deg, #f1f5f9, #e2e8f0);
            min-height: 100vh;
            overflow-x: hidden;
            color: #1e293b;
        }
    </style>
</head>

<!-- SweetAlert2 Notifications -->
@if(session('success'))
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session("success") }}',
                confirmButtonColor: '#F26A00',
                customClass: { popup: 'swal2-popup' }
            });
        });
    </script>
@endif
@if(session('error'))
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session("error") }}',
                confirmButtonColor: '#F26A00',
                customClass: { popup: 'swal2-popup' }
            });
        });
    </script>
@endif

<div class="profile-section">
    <style>
        .profile-section {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            margin-top: 5rem;
            max-width: 1300px;
            margin-left: auto;
            margin-right: auto;
        }
        .form-container {
            max-width: 650px;
            width: 100%;
        }
        .card {
            background: linear-gradient(145deg, #ffffff, #f8fafc);
            border-radius: 20px;
            box-shadow: var(--shadow-light);
            padding: 35px;
            transition: all 0.4s ease;
            animation: fadeInUp 0.8s ease-out;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }
        .card h2 {
            font-size: 2rem;
            font-weight: 700;
            color: #F26A00;
            margin-bottom: 30px;
            text-align: center;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
        }
        .profile-img-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 20px;
            display: block;
            border: 3px solid #F26A00;
            transition: all 0.3s ease;
        }
        .profile-img-preview:hover {
            transform: scale(1.05);
            box-shadow: 0 0 15px rgba(242, 106, 0, 0.3);
        }
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        .form-label {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
            display: block;
            transition: color 0.3s ease;
        }
        .form-control {
            width: 100%;
            padding: 12px 16px;
            font-size: 1rem;
            border: 2px solid #d1d5db;
            border-radius: 10px;
            transition: all 0.3s ease;
            background: #fff;
        }
        .form-control:focus {
            border-color: #F26A00;
            box-shadow: 0 0 8px rgba(242, 106, 0, 0.3);
            outline: none;
        }
        .form-control:invalid:not(:placeholder-shown) { border-color: #ef4444; }
        .form-control:valid:not(:placeholder-shown) { border-color: #22c55e; }
        .form-control[type="file"] {
            padding: 10px;
        }
        .form-control[rows] {
            min-height: 120px;
            resize: vertical;
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--primary-gradient);
            color: #fff;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(242, 106, 0, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-submit:hover:not(:disabled) {
            background: linear-gradient(135deg, #e65c00, #F26A00);
            transform: scale(1.05);
        }
        .btn-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        .btn-submit::after {
            content: 'Updating...';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .btn-submit.loading::after { opacity: 1; }
        .btn-submit.loading span { opacity: 0; }
        @media (max-width: 768px) {
            .card { padding: 25px; }
            .card h2 { font-size: 1.8rem; }
            .profile-img-preview { width: 100px; height: 100px; }
            .form-label, .form-control, .btn-submit { font-size: 0.95rem; }
            .form-control[rows] { min-height: 100px; }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    <div class="form-container">
        <div class="card">
            <h2>Edit Profile</h2>
            <form action="/profile" method="POST" enctype="multipart/form-data" id="profile-form">
                @csrf
                @method('PUT')

                <div class="text-center">
                    <img id="imagePreview" class="profile-img-preview" 
                         src="{{ $profile->image ?? Auth::user()->image ?? 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQycpUJ3ZthUXax2SBqN96C4xh1C4tyA7XbPA&s' }}" 
                         alt="Profile Image">
                </div>

                <div class="form-group">
                    <label for="image" class="form-label">Profile Image</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage(event)">
                </div>

                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="e.g., John Doe" 
                           value="{{ old('name', $profile->name ?? Auth::user()->name ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="e.g., john.doe@example.com" 
                           value="{{ old('email', $profile->email ?? Auth::user()->email ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="phone_number" class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" id="phone_number" name="phone_number" placeholder="e.g., +1234567890" 
                           value="{{ old('phone_number', $profile->phone_number ?? '') }}" pattern="^\+?[1-9]\d{1,14}$">
                </div>

                <div class="form-group">
                    <label for="bank_name" class="form-label">Bank Name</label>
                    <input type="text" class="form-control" id="bank_name" name="bank_name" placeholder="e.g., Chase Bank" 
                           value="{{ old('bank_name', $profile->bank_name ?? Auth::user()->bank_name ?? '') }}">
                </div>

                <div class="form-group">
                    <label for="account_number" class="form-label">Account Number</label>
                    <input type="text" class="form-control" id="account_number" name="account_number" placeholder="e.g., 1234567890" 
                           value="{{ old('account_number', $profile->account_number ?? Auth::user()->account_number ?? '') }}">
                </div>

                <div class="form-group">
                    <label for="account_name" class="form-label">Account Name</label>
                    <input type="text" class="form-control" id="account_name" name="account_name" placeholder="e.g., John Doe" 
                           value="{{ old('account_name', $profile->account_name ?? Auth::user()->account_name ?? '') }}">
                </div>

                <div class="form-group">
                    <label for="address" class="form-label">Address</label>
                    <textarea class="form-control" id="address" name="address" placeholder="e.g., 123 Main St, City, Country" rows="4">{{ old('address', $profile->address ?? Auth::user()->address ?? '') }}</textarea>
                </div>

                <button type="submit" class="btn-submit" id="submit-btn"><span>Update Profile</span></button>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            document.getElementById('imagePreview').src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    document.getElementById('profile-form')?.addEventListener('submit', function (e) {
        e.preventDefault();
        const form = this;
        const name = form.name.value;
        const email = form.email.value;
        const phoneNumber = form.phone_number.value;
        const bankName = form.bank_name.value;
        const accountNumber = form.account_number.value;
        const accountName = form.account_name.value;
        const address = form.address.value;
        const image = form.image.files[0];
        const submitBtn = document.getElementById('submit-btn');

        if (phoneNumber && !/^\+?[1-9]\d{1,14}$/.test(phoneNumber)) {
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Phone Number',
                text: 'Please enter a valid phone number (e.g., +11234567890).',
                confirmButtonColor: '#F26A00',
                customClass: { popup: 'swal2-popup' }
            });
            return;
        }

        Swal.fire({
            title: 'Confirm Profile Update',
            html: `<p><strong>Name:</strong> ${name}</p>
                   <p><strong>Email:</strong> ${email}</p>
                   <p><strong>Phone:</strong> ${phoneNumber || 'Not provided'}</p>
                   <p><strong>Bank Name:</strong> ${bankName || 'Not provided'}</p>
                   <p><strong>Account Number:</strong> ${accountNumber || 'Not provided'}</p>
                   <p><strong>Account Name:</strong> ${accountName || 'Not provided'}</p>
                   <p><strong>Address:</strong> ${address || 'Not provided'}</p>
                   <p><strong>Image:</strong> ${image ? image.name : 'No change'}</p>
                   <p>Are you sure you want to update your profile?</p>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Update',
            cancelButtonText: 'No, Cancel',
            confirmButtonColor: '#F26A00',
            cancelButtonColor: '#6b7280',
            customClass: { popup: 'swal2-popup' }
        }).then((result) => {
            if (result.isConfirmed) {
                submitBtn.disabled = true;
                submitBtn.classList.add('loading');
                setTimeout(() => form.submit(), 500); // Simulate loading
            }
        });
    });
</script>

<style>
    .swal2-popup {
        font-size: 1rem !important;
        border-radius: 15px;
        padding: 20px;
        box-shadow: var(--shadow-light);
    }
    .swal2-title { font-size: 1.5rem !important; }
    .swal2-html-container { font-size: 1rem !important; }
</style>

@endsection