<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
        }

        .card {
            border-radius: 15px;
        }

        @media (max-width: 576px) {
            .card {
                margin: 10px;
                border-radius: 20px;
            }

            .form-control {
                padding: 12px;
                font-size: 16px;
            }

            .btn {
                padding: 12px;
            }
        }
    </style>
</head>

<body>

    <div>
        <div class="container-fluid px-0">
            <div class="row g-0 min-vh-100 align-items-center justify-content-center">
                <div class="col-12 col-sm-10 col-md-6 col-lg-5 col-xl-4">
                    <div class="card shadow border-0 mx-3 mx-sm-0">
                        <div class="card-header text-center fw-bold bg-transparent border-0 pt-4">
                            <h3 class="mb-0">Login</h3>
                        </div>

                        <div class="card-body pt-2 pb-4 px-4">

                            @if (session()->has('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" wire:model.defer="email" class="form-control"
                                    placeholder="Enter your email">
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-4 position-relative">
                                <label class="form-label fw-semibold">Password</label>
                                <div class="position-relative">
                                    <input type="password" id="password-field" wire:model.defer="password"
                                        class="form-control pe-5" placeholder="Enter your password">
                                    <span toggle="#password-field"
                                        class="position-absolute top-50 end-0 translate-middle-y me-3"
                                        style="cursor:pointer; z-index:10; line-height:1;">
                                        <i class="fa-regular fa-eye toggle-password d-flex align-items-center justify-content-center"
                                            style="width:20px; height:20px;"></i>
                                    </span>
                                </div>
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <button wire:click="login" class="btn btn-primary w-100 py-2 fw-semibold">
                                Login
                            </button>

                         

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Extra guarantee ke liye CSS */
        .toggle-password {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 24px;
            height: 24px;
            font-size: 18px;
        }

        /* Mobile par perfect center ke liye */
        @media (max-width: 576px) {
            .toggle-password {
                width: 24px;
                height: 24px;
            }
        }
    </style>


    <!-- Bootstrap JS (optional but recommended for some components) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Toggle Password Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.querySelector('.toggle-password');
            if (togglePassword) {
                togglePassword.addEventListener('click', function() {
                    const passwordInput = document.getElementById('password-field');
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                });
            }
        });
    </script>

</body>

</html>
