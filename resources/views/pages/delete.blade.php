@extends('layouts.app')

@section('content')
<!-- Bootstrap CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="text-center mb-4">Delete Your Account</h3>

                    <p class="text-center">Are you sure you want to delete your account? This action is irreversible, but you can always create a new one.</p>

                    <!-- Delete Account Form -->
                    <form action="{{ route('account.delete') }}" method="POST" id="deleteAccountForm">
                        @csrf
                        @method('DELETE')

                        <!-- Password Confirmation -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Confirm Password</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-danger w-100">Delete Account</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // SweetAlert confirmation before submitting the form
    document.querySelector('#deleteAccountForm').addEventListener('submit', function(e) {
        e.preventDefault(); // Prevent form submission

        Swal.fire({
            title: 'Are you sure?',
            text: 'This action is irreversible. You can always create a new account if you wish.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, keep it',
            background: '#f9f9f9',
            customClass: {
                popup: 'animate__animated animate__zoomIn'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Proceed with the form submission if confirmed
                this.submit(); // Submit the form
            }
        });
    });

    // Show SweetAlert error if password doesn't match
    @if($errors->has('password'))
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '{{ $errors->first('password') }}',
            confirmButtonColor: '#d33',
            background: '#f9f9f9',
            customClass: {
                popup: 'animate__animated animate__shakeX'
            }
        });
    @endif
</script>

@if(session('success'))
    <script>
        // SweetAlert for success message
        Swal.fire({
            icon: 'success',
            title: 'Account Deleted',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 3000,
            background: '#f0f9ff',
            customClass: {
                popup: 'animate__animated animate__fadeOut'
            }
        }).then(() => {
            window.location.href = '/'; // Redirect to the home page
        });
    </script>
@endif

@endsection
