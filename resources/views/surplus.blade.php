@extends("layouts.app")

@section("content")
    <style>
        /* Search and Filter Section */
        .search-filter-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .search-box {
            display: flex;
            align-items: center;
            border: 1px solid #ccc;
            padding: 8px;
            width: 100%;
            max-width: 500px; /* Adjust width on mobile */
            border-radius: 30px;
        }

        .search-box input {
            border: none;
            outline: none;
            padding: 8px;
            flex-grow: 1;
            border-radius: 30px;
            font-size: 16px; /* Set font size */
        }

        .search-box .search-icon {
            margin-left: 10px;
            color: #007bff;
            cursor: pointer;
        }

        /* Filter Button Dropdown */
        .filter-btn {
            color:#000033;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            border-radius: 5px;
            cursor: pointer;
        }

        .filter-btn i {
            margin-right: 8px;
        }

        /* Product Cards Section */
        .product-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .product-card .product-image {
            width: 100%;
            height: 200px;
            background-color: #f0f0f0;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .product-card .product-image img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-card .card-body {
            padding: 1rem;
        }

        /* Product Details Font Size */
        .product-card .product-details {
            font-size: 16px; /* Set font size for product details */
            color: #333;
        }

        .product-card .product-details p {
            margin: 5px 0;
        }

        /* Paragraph Font Size */
        p {
            font-size: 16px; /* Set font size for all paragraphs */
        }

        /* Responsive Design: Stack product cards on smaller screens */
        @media (max-width: 767px) {
            .search-filter-container {
                flex-direction: column;
                align-items: stretch;
            }

            .product-card {
                margin-bottom: 1.5rem; /* Reduce space between product cards */
            }

            .search-box {
                width: 100%;
                max-width: 100%; /* Allow full-width search on mobile */
            }

            .filter-btn {
                width: 100%;
                margin-top: 1rem;
            }
        }

        /* Pagination Section */
        .pagination-container {
            text-align: center;
            margin-top: 2rem;
        }

        /* Pagination Styling */
        .pagination {
            justify-content: center;
        }
    </style>

    <section id="surplus-listings">
        <div class="container">
            <!-- Search and Filter Section -->
            <div class="search-filter-container">
                <!-- Search Box -->
                <div class="search-box">
                    <input type="text" placeholder="Search products..." />
                    <span class="search-icon">&#128269;</span>
                </div>

                <!-- Filter Button (Dropdown) -->
                <div class="dropdown">
                    <button class="filter-btn dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        <li><a class="dropdown-item" href="#">Price</a></li>
                        <li><a class="dropdown-item" href="#">Location</a></li>
                        <li><a class="dropdown-item" href="#">Category</a></li>
                    </ul>
                </div>
            </div>

            <!-- Product Listings -->
            <div class="row">
    <!-- Product Card 1 -->
    <div class="col-md-4 col-sm-6 col-12 mb-4">
        <div class="product-card shadow-lg">
            <div class="product-image">
                <!-- Placeholder for image (fixed dimension) -->
                <p>Image Placeholder</p>
            </div>
            <div class="card-body">
                <h5 class="card-title">Product 1</h5>
                <p class="product-category" style="font-size: 14px; color: #555;">Category: Electronics</p>
                <div class="product-details">
                    <p><strong>Price:</strong> $25</p>
                    <p><strong>Quantity:</strong> 50</p>
                    <p><strong>Location:</strong> New York</p>
                </div>
                <a href="/request/shareplus" class="btn btn-primary w-100">Request Product</a>
            </div>
        </div>
    </div>

    <!-- Product Card 2 -->
    <div class="col-md-4 col-sm-6 col-12 mb-4">
        <div class="product-card shadow-lg">
            <div class="product-image">
                <!-- Placeholder for image (fixed dimension) -->
                <p>Image Placeholder</p>
            </div>
            <div class="card-body">
                <h5 class="card-title">Product 2</h5>
                <p class="product-category" style="font-size: 14px; color: #555;">Category: Furniture</p>
                <div class="product-details">
                    <p><strong>Price:</strong> $50</p>
                    <p><strong>Quantity:</strong> 30</p>
                    <p><strong>Location:</strong> Los Angeles</p>
                </div>
                <a href="/request/shareplus" class="btn btn-primary w-100">Request Product</a>
            </div>
        </div>
    </div>

    <!-- Product Card 3 -->
    <div class="col-md-4 col-sm-6 col-12 mb-4">
        <div class="product-card shadow-lg">
            <div class="product-image">
                <!-- Placeholder for image (fixed dimension) -->
                <p>Image Placeholder</p>
            </div>
            <div class="card-body">
                <h5 class="card-title">Product 3</h5>
                <p class="product-category" style="font-size: 14px; color: #555;">Category: Clothing</p>
                <div class="product-details">
                    <p><strong>Price:</strong> $35</p>
                    <p><strong>Quantity:</strong> 60</p>
                    <p><strong>Location:</strong> Chicago</p>
                </div>
                <a href="/request/shareplus" class="btn btn-primary w-100">Request Product</a>
            </div>
        </div>
    </div>

    <!-- Product Card 4 -->
    <div class="col-md-4 col-sm-6 col-12 mb-4">
        <div class="product-card shadow-lg">
            <div class="product-image">
                <!-- Placeholder for image (fixed dimension) -->
                <p>Image Placeholder</p>
            </div>
            <div class="card-body">
                <h5 class="card-title">Product 4</h5>
                <p class="product-category" style="font-size: 14px; color: #555;">Category: Kitchen</p>
                <div class="product-details">
                    <p><strong>Price:</strong> $15</p>
                    <p><strong>Quantity:</strong> 100</p>
                    <p><strong>Location:</strong> Houston</p>
                </div>
                <a href="/request/shareplus" class="btn btn-primary w-100">Request Product</a>
            </div>
        </div>
    </div>

    <!-- Product Card 5 -->
    <div class="col-md-4 col-sm-6 col-12 mb-4">
        <div class="product-card shadow-lg">
            <div class="product-image">
                <!-- Placeholder for image (fixed dimension) -->
                <p>Image Placeholder</p>
            </div>
            <div class="card-body">
                <h5 class="card-title">Product 5</h5>
                <p class="product-category" style="font-size: 14px; color: #555;">Category: Sports</p>
                <div class="product-details">
                    <p><strong>Price:</strong> $45</p>
                    <p><strong>Quantity:</strong> 75</p>
                    <p><strong>Location:</strong> Miami</p>
                </div>
                <a href="/request/shareplus" class="btn btn-primary w-100">Request Product</a>
            </div>
        </div>
    </div>
</div>

<!-- Pagination Section -->
<div class="pagination-container">
    <nav aria-label="Page navigation">
        <ul class="pagination">
            <li class="page-item"><a class="page-link" href="#">Previous</a></li>
            <li class="page-item"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item"><a class="page-link" href="#">Next</a></li>
        </ul>
    </nav>
</div>

    </section>

@endsection
