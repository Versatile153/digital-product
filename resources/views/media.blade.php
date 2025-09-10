@extends('layouts.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

  a {
     text-decoration:none !important;
    }
    body {
        background-color: #f9f9f9;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .__menu_card {
        display: flex;
        align-items: center;
        background-color: #ffffff;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        transition: transform 0.3s ease, background-color 0.3s ease;
        height: 100%;
    }
    .__menu_card:hover {
        transform: translateY(-5px);
        background-color: #f1f1f1;
    }
    .menu_card_icon {
        width: 50px;
        height: 50px;
        background-color: #007bff;
        border-radius: 50%;
        margin-right: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: background-color 0.3s ease;
    }
    .__menu_card:hover .menu_card_icon {
        background-color: #0056b3;
    }
    .menu_card_icon.setting::before {
        content: "\2699";
        font-size: 24px;
        color: white;
    }
    .menu_card_text .title {
        font-weight: bold;
        font-size: 18px;
        color: #333;
    }
    .menu_card_text span:last-child {
        font-size: 14px;
        color: #666;
    }
    .carousel-item {
        text-align: center;
        background-color: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .testimonial {
        font-style: italic;
        color: #555;
    }
    .testimonial-author {
        font-weight: bold;
        margin-top: 10px;
    }
</style>

<div class="container py-5">
    <h2 class="text-center mb-4">Our Services</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <a href="#" class="text-decoration-none">
                <div class="__menu_card">
                    <div class="menu_card_icon setting"></div>
                    <div class="menu_card_text">
                        <span class="title">Social Media</span><br>
                        <span>Manage social media at scale effortlessly.</span>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="#" class="text-decoration-none">
                <div class="__menu_card">
                    <div class="menu_card_icon setting"></div>
                    <div class="menu_card_text">
                        <span class="title">Content Creation</span><br>
                        <span>Engaging content tailored for your audience.</span>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="#" class="text-decoration-none">
                <div class="__menu_card">
                    <div class="menu_card_icon setting"></div>
                    <div class="menu_card_text">
                        <span class="title">Analytics & Insights</span><br>
                        <span>Track performance and optimize strategies.</span>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <h2 class="text-center mt-5">Testimonials</h2>
    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="testimonial">
                    "Instapadi transformed our social media presence, bringing us closer to our audience."
                </div>
                <div class="testimonial-author">- Alex Johnson, CEO of TechNova</div>
            </div>
            <div class="carousel-item">
                <div class="testimonial">
                    "Their content creation services are top-notch, highly recommend!"
                </div>
                <div class="testimonial-author">- Maria Gomez, Marketing Head at BrightFuture Co.</div>
            </div>
            <div class="carousel-item">
                <div class="testimonial">
                    "The analytics provided by Instapadi helped us improve our campaigns dramatically."
                </div>
                <div class="testimonial-author">- David Lee, Social Media Strategist</div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@endsection
