<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Kokan NGO - Making a difference in communities through innovative programs and sustainable development">
    <meta name="keywords" content="Kokan, NGO, community development, social welfare">
    <meta name="author" content="Kokan">
    
    <title>@yield('title', 'Kokan - Building Better Communities')</title>
    <meta name="description" content="@yield('meta_description', 'Kokan NGO - Empowering communities through sustainable development and local impact programs')">
    <meta name="keywords" content="Kokan, NGO, community development, healthcare, education, women empowerment, environmental conservation">
    <meta name="robots" content="index, follow">
    @yield('meta')

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    @yield('css')
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">
                <i class="fas fa-heart text-danger"></i> Kokan
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#aboutus">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#programs">Programs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#events">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-danger btn-sm" href="#donate">Donate Now</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <h5 class="mb-3">
                        <i class="fas fa-heart text-danger"></i> Kokan
                    </h5>
                    <p class="small">Dedicated to building sustainable communities and creating positive social impact through innovative programs and community engagement.</p>
                    <div class="mt-3">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-md-2">
                    <h6 class="mb-3">Quick Links</h6>
                    <ul class="list-unstyled small">
                        <li><a href="#" class="text-decoration-none text-white-50">About Us</a></li>
                        <li><a href="#" class="text-decoration-none text-white-50">Programs</a></li>
                        <li><a href="#" class="text-decoration-none text-white-50">Impact</a></li>
                        <li><a href="#" class="text-decoration-none text-white-50">Events</a></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <h6 class="mb-3">Support</h6>
                    <ul class="list-unstyled small">
                        <li><a href="#" class="text-decoration-none text-white-50">Donate</a></li>
                        <li><a href="#" class="text-decoration-none text-white-50">Volunteer</a></li>
                        <li><a href="#" class="text-decoration-none text-white-50">Partner</a></li>
                        <li><a href="#" class="text-decoration-none text-white-50">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="mb-3">Get in Touch</h6>
                    <p class="small mb-2">
                        <i class="fas fa-map-marker-alt"></i> 123 NGO Street, City, Country 12345
                    </p>
                    <p class="small mb-2">
                        <i class="fas fa-phone"></i> +1 (555) 123-4567
                    </p>
                    <p class="small">
                        <i class="fas fa-envelope"></i> info@ngodailytask.org
                    </p>
                </div>
            </div>
            <hr class="bg-white-50">
            <div class="row">
                <div class="col-md-6">
                        <p class="small mb-0">&copy; 2026 Kokan. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="small mb-0">
                        <a href="#" class="text-decoration-none text-white-50">Privacy Policy</a> | 
                        <a href="#" class="text-decoration-none text-white-50">Terms of Service</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="{{ asset('js/script.js') }}"></script>
    
    @yield('js')
</body>
</html>