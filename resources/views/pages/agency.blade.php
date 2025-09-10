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
    background-color: #28a745;
    border-radius: 50%;
    margin-right: 15px;
    display: flex;
    justify-content: center;
    align-items: center;
    transition: background-color 0.3s ease;
  }
  .__menu_card:hover .menu_card_icon {
    background-color: #218838;
  }
  .menu_card_icon.agency::before {
    content: "\1F465"; /* Busts in silhouette emoji */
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
  .cta-section {
    background-color: #fff;
    color: #fff;
    padding: 30px;
    text-align: center;
    border-radius: 10px;
    margin-top: 40px;
  }

  .cta-section a:hover, .feature-box a:hover {
    background-color: #218838;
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
  <h2 class="text-center mb-4 display-4">Agency: Manage Social Media Accounts</h2>
  <ul class="list-unstyled">
    <li>
      <a href="#">
        <div class="__menu_card">
          <div class="menu_card_icon agency"></div>
          <div class="menu_card_text">
            <span class="title">Agency</span><br>
            <span>Manage 100+ social media accounts effortlessly.</span>
          </div>
        </div>
      </a>
    </li>
  </ul>

  <div class="row mt-5">
    <div class="col-md-4">
      <div class="feature-box">
        <h4 class="h5">Effortless Social Media Management</h4>
        <p>Manage multiple accounts from a single platform without breaking a sweat.</p>
        <a href="/contact/instapadi" class="btn btn-primary"">Learn More</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-box">
        <h4 class="h5">Streamline Operations</h4>
        <p>Automate your content posting and scheduling across platforms.</p>
        <a href="/contact/instapadi" class="btn btn-primary"">Learn More</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-box">
        <h4 class="h5">Comprehensive Analytics</h4>
        <p>Track your social media performance with detailed insights and reports.</p>
        <a href="/contact/instapadi" class="btn btn-primary">Learn More</a>
      </div>
    </div>
  </div>

  <div class="row mt-4">
    <div class="col-md-4">
      <div class="feature-box">
        <h4 class="h5">Team Collaboration</h4>
        <p>Collaborate efficiently with your team on social media strategies.</p>
        <a href="/contact/instapadi" class="btn btn-primary">Learn More</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-box">
        <h4 class="h5">Cross-Platform Management</h4>
        <p>Manage your accounts on platforms like Facebook, Instagram, Twitter, and more.</p>
        <a href="/contact/instapadi" class="btn btn-primary">Learn More</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-box">
        <h4 class="h5">Security and Privacy</h4>
        <p>Ensure the safety and privacy of your accounts with robust security measures.</p>
        <a href="/contact/instapadi" class="btn btn-primary">Learn More</a>
      </div>
    </div>
  </div>

  <h2 class="text-center mt-5 display-5">What Our Clients Are Saying</h2>
  <div id="feedbackCarousel" class="carousel slide mx-auto" data-bs-ride="carousel" style="max-width: 600px;">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <p>"Managing all our social media accounts has never been easier. The platform saves us so much time."</p>
        <strong>- Sarah P., Social Media Manager</strong>
      </div>
      <div class="carousel-item">
        <p>"We were able to automate our posting schedule and focus on creating better content."</p>
        <strong>- Tim W., Marketing Director</strong>
      </div>
      <div class="carousel-item">
        <p>"The analytics feature is a game-changer. It helps us refine our social media strategies."</p>
        <strong>- Laura M., Content Strategist</strong>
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
    <h3 style="color:black;" class="display-6">Ready to Manage Social Media with Ease?</h3>
    <p class="lead">Get started today and take control of all your social media accounts from one place.</p>
    <a href="/register" class="btn btn-primary">Get Started Now</a>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@endsection
