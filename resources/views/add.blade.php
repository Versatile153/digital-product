@extends('layouts.app')

@section('content')

<section id="volunteer-page" class="py-5" style="background-color: #f9f9f9;">
    <div class="container">
        <!-- Page Header -->
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="fw-bold" style="color: #000033;">Join Our Mission</h2>
                <p class="text" style="color: #333; font-size: 16px;">Become a volunteer or donate surplus items to help us create a better world.</p>
            </div>
        </div>

        <!-- Carousel Section -->
        <div id="volunteerCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <!-- Volunteer Form -->
                <div class="carousel-item active">
                    <div class="row justify-content-center">
                        <div class="col-md-6 mb-4">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h4 class="card-title fw-bold mb-4" style="color: #000033;">Volunteer With Us</h4>
                                    <form action="/volunteer" method="POST">
                                        <div class="mb-3">
                                            <label for="volunteer-name" class="form-label">Full Name</label>
                                            <input type="text" class="form-control" id="volunteer-name" name="name" placeholder="Enter your full name" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="volunteer-email" class="form-label">Email Address</label>
                                            <input type="email" class="form-control" id="volunteer-email" name="email" placeholder="Enter your email" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="volunteer-skills" class="form-label">Skills or Areas of Expertise</label>
                                            <textarea class="form-control" id="volunteer-skills" name="skills" rows="4" placeholder="Tell us how you'd like to contribute" required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100">Submit Application</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Surplus Item Form -->
                <div class="carousel-item">
                    <div class="row justify-content-center">
                        <div class="col-md-6 mb-4">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h4 class="card-title fw-bold mb-4" style="color: #000033;">Add a Surplus Item</h4>
                                    <form action="/add-surplus" method="POST" enctype="multipart/form-data">
                                        <div class="mb-3">
                                            <label for="item-name" class="form-label">Item Name</label>
                                            <input type="text" class="form-control" id="item-name" name="item_name" placeholder="Enter the name of the item" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="item-description" class="form-label">Item Description</label>
                                            <textarea class="form-control" id="item-description" name="description" rows="4" placeholder="Provide a brief description of the item" required></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="item-photo" class="form-label">Upload Item Photo</label>
                                            <input type="file" class="form-control" id="item-photo" name="photo" accept="image/*" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="donor-contact" class="form-label">Your Contact Information</label>
                                            <input type="text" class="form-control" id="donor-contact" name="contact" placeholder="Enter your contact details" required>
                                        </div>
                                        <button type="submit" class="btn btn-success w-100">Add Item</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carousel Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#volunteerCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#volunteerCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>

@endsection
