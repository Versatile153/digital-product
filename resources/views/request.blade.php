@extends('layouts.app')

@section('content')
<!-- Product Details Section -->
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="product-card shadow-lg">
                <div class="product-image" style="height: 300px; background-color: #f0f0f0; display: flex; justify-content: center; align-items: center;">
                    <span style="font-size: 24px; color: #bbb;">Product Image</span>
                </div>
   

<div class="card-body container custom-padding py-3 px-3">
    <h5 class="card-title">Product Name: <strong>Product 1</strong></h5>
    <p><strong>Category:</strong> Electronics</p>
    <p><strong>Price:</strong> $25</p>
    <p><strong>Quantity:</strong> 50</p>
    <p><strong>Location:</strong> New York</p>
    <!-- Add data-toggle and data-target to trigger modal -->
    <button class="btn btn-primary w-100" data-toggle="modal" data-target="#orderModal">Request Product</button>
</div>

            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="orderModal" tabindex="-1" role="dialog" aria-labelledby="orderModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="orderModalLabel">Order Product</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <h4 class="mb-4">Your Details</h4>
        <form action="/submit-order" method="POST">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="John Doe" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="john.doe@example.com" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" class="form-control" id="phone" name="phone" value="123-456-7890" required>
            </div>
            <div class="form-group">
                <label for="address">Shipping Address</label>
                <textarea class="form-control" id="address" name="address" rows="3" required>123 Main St, New York, NY 10001</textarea>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" class="form-control" id="quantity" name="quantity" value="1" min="1" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Submit Order</button>
        </form>
      </div>
    </div>
  </div>
</div>



<!-- Additional Sections -->
<div class="container mt-5">
    <div class="row">
        <!-- Related Products Section -->
        <div class="col-12">
            <h3>Related Products</h3>
            <div class="row">
                <!-- Related Product 1 -->
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="product-card shadow-lg px-3">
                        <div class="product-image" style="height: 200px; background-color: #f0f0f0; display: flex; justify-content: center; align-items: center;">
                            <span style="font-size: 24px; color: #bbb;">Product 1</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Related Product 1</h5>
                            <p><strong>Price:</strong> $30</p>
                            <a href="/product/1" class="btn btn-primary w-100">View Product</a>
                        </div>
                    </div>
                </div>
                <!-- Related Product 2 -->
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="product-card shadow-lg px-3">
                        <div class="product-image" style="height: 200px; background-color: #f0f0f0; display: flex; justify-content: center; align-items: center;">
                            <span style="font-size: 24px; color: #bbb;">Product 2</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Related Product 2</h5>
                            <p><strong>Price:</strong> $40</p>
                            <a href="/product/2" class="btn btn-primary w-100">View Product</a>
                        </div>
                    </div>
                </div>
                <!-- Related Product 3 -->
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="product-card shadow-lg px-3">
                        <div class="product-image" style="height: 200px; background-color: #f0f0f0; display: flex; justify-content: center; align-items: center;">
                            <span style="font-size: 24px; color: #bbb;">Product 3</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Related Product 3</h5>
                            <p><strong>Price:</strong> $50</p>
                            <a href="/product/3" class="btn btn-primary w-100">View Product</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Customer Reviews Section - Carousel -->
<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <h3>Customer Reviews</h3>
            <div id="reviewsCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="review-card">
                            <p><strong>John Smith</strong> - ★★★★☆</p>
                            <p>Great product! Really helpful and easy to use. Would recommend it to my friends.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="review-card">
                            <p><strong>Mary Johnson</strong> - ★★★☆☆</p>
                            <p>The product is good, but the delivery took longer than expected.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="review-card">
                            <p><strong>James Brown</strong> - ★★★★★</p>
                            <p>I absolutely love this product! It exceeded my expectations and the quality is superb!</p>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#reviewsCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#reviewsCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </div>
</div>
<!-- Include jQuery, Popper.js, and Bootstrap JS (make sure these are included) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
@endsection

@section('scripts')
<script>
    // Ensure the modal shows up when the "Request Product" button is clicked
    document.getElementById('requestProductBtn').addEventListener('click', function() {
        $('#orderModal').modal('show');
    });
</script>
@endsection
