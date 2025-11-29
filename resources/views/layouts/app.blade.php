<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Ambica Techno Solutions - Leading manufacturing and engineering company specializing in laser cutting, fabrication, machinery development, and industrial solutions.')">
    <title>@yield('title', 'Ambica Techno Solutions - Manufacturing & Engineering Excellence')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    @vite(['resources/css/app.css'])
    
    <style>
        :root {
            --primary-color: #1a365d;
            --secondary-color: #e53e3e;
            --accent-color: #38a169;
            --dark-gray: #2d3748;
            --light-gray: #f7fafc;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
        }
        
        .bg-primary {
            background-color: var(--primary-color) !important;
        }
        
        .text-primary {
            color: var(--primary-color) !important;
        }
        
        .btn-primary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .btn-primary:hover {
            background-color: #c53030;
            border-color: #c53030;
        }
        
        .navbar-brand {
            font-size: 1.5rem;
        }
        
        .navbar-brand {
            color: var(--primary-color) !important;
        }
        
        .navbar-nav .nav-link {
            color: #333333 !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: color 0.3s ease;
        }
        
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--primary-color) !important;
        }
        
        .navbar-toggler {
            border: 1px solid rgba(0,0,0,0.1);
        }
        
        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.25rem rgba(0,0,0,0.1);
        }
        
        .navbar {
            z-index: 1050;
        }
        
        .navbar-nav {
            background-color: transparent;
        }
        
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background-color: #ffffff;
                padding: 1rem;
                margin-top: 0.5rem;
                border-radius: 0.375rem;
                border: 1px solid rgba(0,0,0,0.1);
                position: relative;
                z-index: 1000;
            }
            
            .navbar-collapse.show {
                display: block !important;
            }
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), var(--dark-gray));
            min-height: 300px;
            display: flex;
            align-items: center;
            padding: 60px 0;
        }
        
        .service-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .section-padding {
            padding: 80px 0;
        }
        
        .text-muted {
            color: #6c757d !important;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="fas fa-cogs me-2"></i>Ambica Techno Solutions
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products') ? 'active' : '' }}" href="{{ route('products') }}">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Gallery / Projects</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact Us</a>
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
    <footer class="bg-dark text-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-cogs me-2"></i>Ambica Techno Solutions
                    </h5>
                    <p class="text-muted">Leading manufacturing and engineering company providing innovative solutions for industrial needs.</p>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-muted text-decoration-none">Home</a></li>
                        <li><a href="{{ route('about') }}" class="text-muted text-decoration-none">About Us</a></li>
                        <li><a href="{{ route('services') }}" class="text-muted text-decoration-none">Services</a></li>
                        <li><a href="{{ route('contact') }}" class="text-muted text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3">Our Services</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('services.laser-cutting') }}" class="text-muted text-decoration-none">Laser Cutting</a></li>
                        <li><a href="{{ route('services.fabrication') }}" class="text-muted text-decoration-none">Fabrication</a></li>
                        <li><a href="{{ route('services.banding') }}" class="text-muted text-decoration-none">Banding</a></li>
                        <li><a href="{{ route('services.machinery-development') }}" class="text-muted text-decoration-none">Machinery Development</a></li>
                        <li><a href="{{ route('services.garbage-machines') }}" class="text-muted text-decoration-none">Garbage Machines</a></li>
                        <li><a href="{{ route('services.elevator-parts') }}" class="text-muted text-decoration-none">Elevator Parts</a></li>
                        <li><a href="{{ route('services.camera-service') }}" class="text-muted text-decoration-none">Camera Service</a></li>
                        <li><a href="{{ route('services.industrial-racks') }}" class="text-muted text-decoration-none">Industrial Racks</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 mb-4">
                    <h6 class="fw-bold mb-3">Contact Info</h6>
                    <div class="contact-info">
                        <p class="text-muted mb-2">
                            <i class="fas fa-phone me-2"></i>
                            +91 XXXXX XXXXX
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            info@ambicatechno.com
                        </p>
                    </div>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="text-muted mb-0">&copy; {{ date('Y') }} Ambica Techno Solutions. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @vite(['resources/js/app.js'])
    @stack('scripts')
</body>
</html>