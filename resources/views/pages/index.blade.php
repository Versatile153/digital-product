@extends('layouts.app3')

@section('content')
<style>
    :root {
        --primary: #F26A00;
        --secondary: #551A8A;
        --light: #F9FAFB;
        --dark: #1F2937;
        --gray: #6B7280;
        --shadow: 0 6px 16px rgba(0, 0, 0, 0.06);
        --transition: all 0.3s ease;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, var(--light) 0%, #F3F4F6 100%);
        color: var(--dark);
        min-height: 100vh;
        transition: var(--transition);
    }

    body.night-mode {
        background: linear-gradient(135deg, #1E1B4B 0%, #2D2A5E 100%);
        color: #D1D5DB;
    }

    a {
        text-decoration: none !important;
    }

    /* Profile Section */
    .profile-section {
        padding: 2rem 1rem;
        margin-top: 3.5rem;
        display: flex;
        justify-content: center;
        min-height: calc(100vh - 60px);
    }

    .profile-container {
        max-width: 1100px;
        width: 100%;
        background: #fff;
        border-radius: 20px;
        box-shadow: var(--shadow);
        display: grid;
        grid-template-columns: 1fr 2fr;
        overflow: hidden;
        transition: var(--transition);
        animation: slideIn 0.5s ease-out;
    }

    body.night-mode .profile-container {
        background: #2D2A5E;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .profile-container:hover {
        transform: translateY(-4px);
    }

    /* Profile Image Area */
    .profile-image-area {
        background: #fff;
        padding: 2.5rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border-radius: 20px 0 0 20px;
        position: relative;
        overflow: hidden;
    }

    body.night-mode .profile-image-area {
        background: #3730A3;
    }

    .profile-image {
        width: 180px;
        height: 180px;
        object-fit: cover;
        border-radius: 50%;
        border: 6px solid var(--light);
        margin-bottom: 1rem;
        transition: var(--transition);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    body.night-mode .profile-image {
        border-color: #4B3F72;
    }

    .profile-image:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 16px rgba(242, 106, 0, 0.2);
    }

    .profile-name {
        font-size: 2rem;
        font-weight: 600;
        color: var(--dark);
        text-align: center;
        margin-bottom: 0.5rem;
    }

    body.night-mode .profile-name {
        color: #E5E7EB;
    }

    .profile-status {
        font-size: 0.95rem;
        color: var(--gray);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    body.night-mode .profile-status {
        color: #D1D5DB;
    }

    .profile-btn {
        padding: 0.8rem 2rem;
        background: var(--primary);
        color: #fff;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 30px;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 2px 8px rgba(242, 106, 0, 0.2);
        transition: var(--transition);
    }

    body.night-mode .profile-btn {
        background: #FCD34D;
        color: var(--dark);
    }

    .profile-btn:hover {
        background: #F59E0B;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(242, 106, 0, 0.3);
    }

    body.night-mode .profile-btn:hover {
        background: #FBBF24;
    }

    .profile-btn svg {
        width: 20px;
        height: 20px;
        fill: currentColor;
    }

    /* Profile Details Area */
    .profile-details-area {
        padding: 2.5rem;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .details-card {
        background: var(--light);
        border-radius: 15px;
        padding: 1.5rem;
        transition: var(--transition);
        border: 1px solid rgba(242, 106, 0, 0.1);
    }

    body.night-mode .details-card {
        background: #3730A3;
        border-color: rgba(252, 211, 77, 0.15);
    }

    .details-card.collapsed {
        padding: 1rem 1.5rem;
        max-height: 60px;
        overflow: hidden;
    }

    .details-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--primary);
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        margin-bottom: 1rem;
        transition: var(--transition);
    }

    body.night-mode .details-title {
        color: #FCD34D;
    }

    .details-title:hover {
        color: #F59E0B;
    }

    .details-title i {
        font-size: 1rem;
        transition: transform 0.3s ease;
    }

    .details-card.collapsed .details-title i {
        transform: rotate(180deg);
    }

    .details-list {
        list-style: none;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 1rem;
    }

    .details-item {
        background: #fff;
        border-radius: 10px;
        padding: 0.8rem;
        font-size: 0.95rem;
        color: var(--gray);
        display: flex;
        align-items: center;
        gap: 0.8rem;
        box-shadow: 0 1px 6px rgba(0, 0, 0, 0.05);
        transition: var(--transition);
    }

    body.night-mode .details-item {
        background: #4B3F72;
        color: #D1D5DB;
    }

    .details-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }

    .details-item svg {
        width: 20px;
        height: 20px;
        fill: var(--secondary);
        flex-shrink: 0;
        transition: var(--transition);
    }

    body.night-mode .details-item svg {
        fill: #FCD34D;
    }

    .details-item:hover svg {
        transform: scale(1.1);
    }

    .details-item strong {
        color: var(--dark);
        font-weight: 600;
        margin-right: 0.4rem;
    }

    body.night-mode .details-item strong {
        color: #E5E7EB;
    }

    /* Animations */
    @keyframes slideIn {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .profile-container {
            grid-template-columns: 1fr;
            margin-top: 3rem;
        }

        .profile-image-area {
            border-radius: 20px 20px 0 0;
            padding: 2rem;
        }

        .profile-details-area {
            padding: 2rem;
        }

        .profile-image {
            width: 160px;
            height: 160px;
        }

        .profile-name {
            font-size: 1.8rem;
        }
    }

    @media (max-width: 768px) {
        .profile-section {
            padding: 1.5rem 0.75rem;
            margin-top: 2.5rem;
        }

        .profile-container {
            border-radius: 15px;
        }

        .profile-image {
            width: 140px;
            height: 140px;
        }

        .profile-name {
            font-size: 1.6rem;
        }

        .profile-status {
            font-size: 0.9rem;
        }

        .profile-btn {
            padding: 0.7rem 1.8rem;
            font-size: 0.95rem;
        }

        .details-title {
            font-size: 1.3rem;
        }

        .details-list {
            gap: 0.8rem;
        }

        .details-item {
            font-size: 0.9rem;
            padding: 0.7rem;
        }
    }

    @media (max-width: 576px) {
        .profile-section {
            padding: 1rem 0.5rem;
            margin-top: 2rem;
        }

        .profile-container {
            border-radius: 12px;
        }

        .profile-image-area {
            padding: 1.5rem;
        }

        .profile-details-area {
            padding: 1.5rem;
        }

        .profile-image {
            width: 120px;
            height: 120px;
        }

        .profile-name {
            font-size: 1.4rem;
        }

        .profile-btn {
            padding: 0.6rem 1.5rem;
            font-size: 0.9rem;
        }

        .details-title {
            font-size: 1.2rem;
        }

        .details-item {
            font-size: 0.85rem;
        }

        .details-item svg {
            width: 18px;
            height: 18px;
        }
    }

    @media (max-width: 400px) {
        .profile-image {
            width: 100px;
            height: 100px;
        }

        .profile-name {
            font-size: 1.2rem;
        }

        .profile-btn {
            padding: 0.5rem 1.2rem;
            font-size: 0.85rem;
        }

        .details-title {
            font-size: 1.1rem;
        }
    }
</style>

<div class="profile-section">
    <div class="profile-container">
        <!-- Profile Image Area -->
        <div class="profile-image-area">
            @php
                $imagePath = $profile && $profile->image ? storage_path('app/public/' . $profile->image) : null;
                $imageExists = $imagePath && file_exists($imagePath);
            @endphp
            <img src="{{ $imageExists ? asset('storage/' . $profile->image) : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}" 
                 alt="Profile Image" class="profile-image">
            <h4 class="profile-name">{{ Auth::user()->name }}</h4>
            <div class="profile-status">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="4" fill="currentColor"/>
                </svg>
                Active
            </div>
            @if($profile)
                <a href="{{ route('profile.edit') }}" class="profile-btn">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" fill="currentColor"/>
                    </svg>
                    Edit Profile
                </a>
            @else
                <a href="{{ route('profile.create') }}" class="profile-btn">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm5 11h-4v4h-2v-4H7v-2h4V7h2v4h4z" fill="currentColor"/>
                    </svg>
                    Create Profile
                </a>
            @endif
        </div>

        <!-- Profile Details Area -->
        <div class="profile-details-area">
            <div class="profile-details">
                <div class="details-card" id="profileDetails">
                    <h5 class="details-title" onclick="toggleDetails('profileDetails')">
                        Profile Information <i class="fas fa-chevron-down"></i>
                    </h5>
                    <ul class="details-list">
                        <li class="details-item">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm-2 10H6v-2h12v2z" fill="currentColor"/>
                            </svg>
                            <span><strong>Email:</strong> {{ Auth::user()->email }}</span>
                        </li>
                        <li class="details-item">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6.62 10.79a15.9 15.9 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.09-.21 11.67 11.67 0 0 0 3.92-.81 1 1 0 0 1 1.1.33l3.93 3.93a1 1 0 0 1 .33 1.1 11.67 11.67 0 0 1-.81 3.92 1 1 0 0 1-1.43.47 15.9 15.9 0 0 1-9.41-9.41 1 1 0 0 1 .47-1.43zM4 4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2H6v4H4V4z" fill="currentColor"/>
                            </svg>
                            <span><strong>Phone:</strong> {{ $profile->phone_number ?? 'Not Set' }}</span>
                        </li>
                        <li class="details-item">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21 5H3a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h18a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2zm-8 6h-2v2H9v-2H7V9h2V7h2v2h2v2z" fill="currentColor"/>
                            </svg>
                            <span><strong>Bank:</strong> {{ $profile->bank_name ?? 'Not Set' }}</span>
                        </li>
                        <li class="details-item">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" fill="currentColor"/>
                            </svg>
                            <span><strong>Account Name:</strong> {{ $profile->account_name ?? 'Not Set' }}</span>
                        </li>
                        <li class="details-item">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm-5 14H9v-2h6v2zm2-4H7v-2h10v2z" fill="currentColor"/>
                            </svg>
                            <span><strong>Account No:</strong> {{ $profile->account_number ?? 'Not Set' }}</span>
                        </li>
                        <li class="details-item">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z" fill="currentColor"/>
                            </svg>
                            <span><strong>Address:</strong> {{ $profile->address ?? 'Not Set' }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function toggleDetails(id) {
        const details = document.getElementById(id);
        details.classList.toggle('collapsed');
    }

    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 3000,
            background: document.body.classList.contains('night-mode') ? '#2D2A5E' : '#FFFFFF',
            color: document.body.classList.contains('night-mode') ? '#D1D5DB' : '#1F2937',
            confirmButtonColor: '#F26A00'
        });
    @endif

    document.addEventListener('DOMContentLoaded', () => {
        if (document.body.classList.contains('night-mode')) {
            document.querySelectorAll('.swal2-container .swal2-popup').forEach(popup => {
                popup.style.background = '#2D2A5E';
                popup.style.color = '#D1D5DB';
            });
        }
    });
</script>
@endsection