@extends("layouts.app")

@section("content")
    <style>
        /* Body and General Styling */
        body {
            padding: 0;
            margin: 0;
        }

        p {
            font-size: 16px;
        }

        /* Header Styling */
        #category-header {
            background: linear-gradient(120deg, #f0f8ff, #dbe4ff);
            height:70vh;
            position: relative;
             color: #000033;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            flex-direction: column;
        }

        #category-header h1 {
            font-size: rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        #category-header p {
            font-size: 1.4rem;
            font-style: italic;
            margin-top: 1rem;
        }

        /* Category Cards Styling */
        .category-cards {
            padding: 5rem 0;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .card img {
            width: 100%;
            height: auto;
            object-fit: cover;
            height: 200px;
        }

        .card-body {
            padding: 2rem;
        }

        .card-title {
            font-size: 1.6rem;
            font-weight: bold;
            color: #000033;
        }

        .card-text {
            font-size: 1.2rem;
            margin-top: 1rem;
        }

        

        /* Placeholder Styling */
        .category-placeholder {
            background-color: #dbe4ff;
            height: 200px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #000033;
            font-size: 1.5rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 2rem;
            border-radius: 10px;
        }

        /* Call to Action Section */
        #cta {
           background:#34A853;
            color: #000033;
            padding: 4rem 0;
            text-align: center;
        }

        #cta h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        #cta p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        #cta .btn-light {
            font-size: 1.2rem;
            padding: 1rem 2rem;
            background-color: #f0f8ff;
            color: #0066cc;
            border-radius: 5px;
            text-transform: uppercase;
        }

        /* Additional Section Styles */
        #testimonial-section {
            background: #ffffff;
            padding: 5rem 0;
            text-align: center;
        }

        .testimonial {
            max-width: 800px;
            margin: 0 auto;
            font-size: 1.2rem;
            color: #333;
            font-style: italic;
        }

        .testimonial span {
            font-weight: bold;
            color: #0066cc;
        }

        .testimonial img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin-top: 2rem;
        }

       
    </style>

    <!-- Full-Page Header Section -->
    <section id="category-header">
        <div>
            <h1 class="display-4 fw-bold">Explore Our Causes</h1>
            <p style="font-size:16px;">Your support can change lives. Discover the ways you can contribute to a better world.</p>
        </div>
    </section>

    <!-- Full-Page Category Section -->
   <section id="categories" class="category-cards">
    <div class="container">
        <div class="row">
            <!-- Category Card 1 -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-lg d-flex flex-column">
                    <div class="category-placeholder d-flex justify-content-center align-items-center">
                        <p style="font-size:18px;">Food and Nutrition</p>
                    </div>
                    <div class="card-body flex-grow-1">
                        <p class="card-text" style="font-size:16x;">Help us provide essential food and nutrition to communities in need.</p>
                        <a href="#" class="btn" style="background:#34A853;color:#000033;font-size:14px;">Learn More</a>
                    </div>
                </div>
            </div>
            <!-- Category Card 2 -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-lg d-flex flex-column">
                    <div class="category-placeholder d-flex justify-content-center align-items-center">
                        <p style="font-size:18px;">Health and Wellness</p>
                    </div>
                    <div class="card-body flex-grow-1">
                        <p class="card-text" style="font-size:16x;">Support health initiatives that improve well-being for underserved communities.</p>
                        <a href="#" class="btn" style="background:#34A853;color:#000033;font-size:14px;">Learn More</a>
                    </div>
                </div>
            </div>
            <!-- Category Card 3 -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-lg d-flex flex-column">
                    <div class="category-placeholder d-flex justify-content-center align-items-center">
                        <p style="font-size:18px;">Education and Learning</p>
                    </div>
                    <div class="card-body flex-grow-1">
                        <p class="card-text" style="font-size:16x;">Provide educational resources and opportunities to those in need.</p>
                        <a href="#" class="btn" style="background:#34A853;color:#000033;font-size:14px;">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Ensure cards have the same height */
    .card {
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .category-placeholder {
        height: 200px; /* Adjust as needed for a consistent placeholder size */
        background: #dbe4ff;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        color: #000033;
        font-size: 1.5rem;
        font-weight: bold;
    }

    .card-body {
        flex-grow: 1; /* Ensures that card body takes available space */
    }

    /*.btn {*/
    /*    background-color: #34A853;*/
    /*    color: #000033;*/
    /*    padding: 10px 20px;*/
    /*    text-transform: uppercase;*/
    /*    font-weight: bold;*/
    /*    border-radius: 5px;*/
    /*}*/

    .btn:hover {
        background-color: #2c8a45;
    }
</style>


    <!-- Testimonial Section -->
    <section id="testimonial-section">
        <div class="container">
            <div class="testimonial">
                <p>"This foundation has touched so many lives. I am proud to be part of the efforts to make a difference. Every little help counts!"</p>
                <span>- John Doe, Volunteer</span>
                <img src="https://via.placeholder.com/80" alt="John Doe">
            </div>
        </div>
    </section>

   

    <!-- Full-Page Call to Action -->
    <section id="cta">
        <div class="container">
            <h2 class="display-4 fw-bold">Join Us in Making a Change</h2>
            <p style="font-size:16px;">Your donations and support can help us build a better world. Take action today!</p>
            <a href="#" class="btn btn-light" style="font-size:14px;">Donate Now</a>
        </div>
    </section>

@endsection
