@extends('layouts.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  a {
    text-decoration: none !important;
  }
  body {
    background-color: #ffffff;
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
  .menu_card_icon.ai::before {
    content: "\1F4BB"; /* Laptop emoji */
    font-size: 24px;
    color: white;
  }
  .menu_card_text .title {
    font-weight: bold;
    font-size: 1.125rem; /* Responsive font size */
    color: #333;
  }
  .menu_card_text span:last-child {
    font-size: 0.875rem; /* Responsive font size */
    color: #666;
  }
  .feature-box {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.3s ease;
  }
  .feature-box:hover {
    transform: translateY(-5px);
  }
  .carousel-inner {
    text-align: center;
  }
  .carousel-item p {
    font-size: 1rem; /* Responsive font size */
    color: #333;
  }
  .carousel-item strong {
    display: block;
    margin-top: 10px;
    color: #555;
  }
  .carousel-control-prev-icon,
  .carousel-control-next-icon {
    background-color: #000;
    border-radius: 50%;
    padding: 10px;
  }
  .cta-section {
    background-color: #fff;
    color: #fff;
    padding: 30px;
    text-align: center;
    border-radius: 10px;
    margin-top: 40px;
  }

  .cta-section a:hover, .feature-box a:hover {
    background-color: #0056b3;
    color: #fff;
  }

  @media (max-width: 767px) {
    .feature-box a {
      width: 90%;
      display: block;
      margin: 0 auto;
    }
  }
</style>

<div class="container py-5">
  <h2 class="text-center mb-4 display-4">AI Pilot: Content Generation</h2>
  <ul class="list-unstyled">
    <li>
      <a href="#">
        <div class="__menu_card">
          <div class="menu_card_icon ai"></div>
          <div class="menu_card_text">
            <span class="title">AI Pilot</span><br>
            <span>Generate fresh content in your brand tone.</span>
          </div>
        </div>
      </a>
    </li>
  </ul>

  <div class="row mt-5">
    <div class="col-md-4">
      <div class="feature-box">
        <h4 class="h5">Customizable Content</h4>
        <p>Generate content tailored to your brand's voice and tone.</p>
        <a href="/contact/instapadi" class="btn btn-primary">Learn More</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-box">
        <h4 class="h5">Boost Your Productivity</h4>
        <p>Save time while generating high-quality content automatically.</p>
        <a href="/contact/instapadi" class="btn btn-primary">Learn More</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-box">
        <h4 class="h5">AI-Driven Insights</h4>
        <p>Gain valuable insights to enhance your content strategy.</p>
        <a href="/contact/instapadi" class="btn btn-primary">Learn More</a>
      </div>
    </div>
  </div>

  <div class="row mt-4">
    <div class="col-md-4">
      <div class="feature-box">
        <h4 class="h5">Real-Time Adjustments</h4>
        <p>Make adjustments to the content in real time to suit your needs.</p>
        <a href="/contact/instapadi" class="btn btn-primary">Learn More</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-box">
        <h4 class="h5">Content Consistency</h4>
        <p>Ensure consistent messaging across all your platforms.</p>
        <a href="/contact/instapadi" class="btn btn-primary">Learn More</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-box">
        <h4 class="h5">AI-Powered Suggestions</h4>
        <p>Get personalized suggestions based on your brand preferences.</p>
        <a href="/contact/instapadi" class="btn btn-primary">Learn More</a>
      </div>
    </div>
  </div>

  <h2 class="text-center mt-5 display-5">What Our Users Are Saying</h2>
  <div id="feedbackCarousel" class="carousel slide mx-auto" data-bs-ride="carousel" style="max-width: 600px;">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <p>"AI Pilot helped us automate content generation, saving us hours of work each week."</p>
        <strong>- Emma L., Content Manager</strong>
      </div>
      <div class="carousel-item">
        <p>"We’ve seen a significant improvement in content consistency and engagement."</p>
        <strong>- Mark T., Marketing Lead</strong>
      </div>
      <div class="carousel-item">
        <p>"AI Pilot's insights have been invaluable in refining our content strategy."</p>
        <strong>- David J., Strategy Director</strong>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#feedbackCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#feedbackCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>

  <div class="cta-section">
    <h3 style="color:black;" class="display-6">Ready to Automate Your Content Creation?</h3>
    <p class="lead">Start using AI Pilot today to generate fresh, high-quality content in your brand's tone.</p>
    <a href="/register" class="btn btn-primary">Get Started Now</a>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@endsection
