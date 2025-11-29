@extends('layouts.app')

@section('title', 'Home - Ambica Techno Solutions')
@section('meta_description', 'Ambica Techno Solutions - Your trusted partner for laser cutting, fabrication, machinery development, and comprehensive industrial solutions.')

@section('content')
<!-- Hero Section -->
<section class="hero-section text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Engineering Excellence for Industrial Solutions</h1>
                <p class="lead mb-4">Ambica Techno Solutions delivers cutting-edge manufacturing and engineering services with precision, quality, and innovation at the forefront of everything we do.</p>
                <div class="d-flex gap-3">
                    <a href="{{ route('services') }}" class="btn btn-primary btn-lg">Our Services</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg">Get Quote</a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-industry display-1 opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Services Overview -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">Our Core Services</h2>
            <p class="lead text-muted">Comprehensive manufacturing and engineering solutions for your business needs</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="card service-card h-100">
                    <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=400&h=250&fit=crop" alt="Laser Cutting" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body text-center">
                        <i class="fas fa-cut text-primary display-5 mb-3"></i>
                        <h5 class="card-title">Laser Cutting</h5>
                        <p class="card-text text-muted">Precision laser cutting services for various materials with exceptional accuracy.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card service-card h-100">
                    <img src="https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=400&h=250&fit=crop" alt="Fabrication" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body text-center">
                        <i class="fas fa-hammer text-primary display-5 mb-3"></i>
                        <h5 class="card-title">Fabrication</h5>
                        <p class="card-text text-muted">Custom metal fabrication for industrial and commercial applications.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card service-card h-100">
                    <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=400&h=250&fit=crop" alt="Machinery Development" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body text-center">
                        <i class="fas fa-cogs text-primary display-5 mb-3"></i>
                        <h5 class="card-title">Machinery Development</h5>
                        <p class="card-text text-muted">Complete machinery development and manufacturing solutions.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card service-card h-100">
                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=250&fit=crop" alt="Industrial Racks" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body text-center">
                        <i class="fas fa-boxes text-primary display-5 mb-3"></i>
                        <h5 class="card-title">Industrial Racks</h5>
                        <p class="card-text text-muted">Custom storage solutions and industrial rack systems.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-5">
            <a href="{{ route('services') }}" class="btn btn-primary btn-lg">View All Services</a>
        </div>
    </div>
</section>

<!-- About Preview -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="fw-bold text-primary mb-4">Why Choose Ambica Techno Solutions?</h2>
                <p class="lead mb-4">With years of experience in manufacturing and engineering, we deliver solutions that exceed expectations.</p>
                
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-3"></i>
                            <span>Quality Assurance</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-3"></i>
                            <span>Timely Delivery</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-3"></i>
                            <span>Expert Team</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-3"></i>
                            <span>Competitive Pricing</span>
                        </div>
                    </div>
                </div>
                
                <a href="{{ route('about') }}" class="btn btn-outline-primary">Learn More About Us</a>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-award display-1 text-primary opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="section-padding bg-primary text-white">
    <div class="container">
        <div class="row text-center">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="counter">
                    <h2 class="display-4 fw-bold" data-counter="10">0</h2>
                    <p class="lead">Years Experience</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="counter">
                    <h2 class="display-4 fw-bold" data-counter="500">0</h2>
                    <p class="lead">Projects Completed</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="counter">
                    <h2 class="display-4 fw-bold" data-counter="200">0</h2>
                    <p class="lead">Happy Clients</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="counter">
                    <h2 class="display-4 fw-bold" data-counter="8">0</h2>
                    <p class="lead">Core Services</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section-padding bg-light">
    <div class="container text-center">
        <h2 class="fw-bold text-primary mb-4">Ready to Start Your Project?</h2>
        <p class="lead text-muted mb-4">Get in touch with our experts for a free consultation and quote.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-phone me-2"></i>Contact Us
            </a>
            <a href="{{ route('services') }}" class="btn btn-outline-primary btn-lg">
                <i class="fas fa-list me-2"></i>View Services
            </a>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const counters = document.querySelectorAll('[data-counter]');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = parseInt(counter.dataset.counter);
                let current = 0;
                const increment = target / 100;
                
                const timer = setInterval(() => {
                    current += increment;
                    counter.textContent = Math.floor(current) + '+';
                    
                    if (current >= target) {
                        counter.textContent = target + '+';
                        clearInterval(timer);
                    }
                }, 20);
                
                observer.unobserve(counter);
            }
        });
    });
    
    counters.forEach(counter => observer.observe(counter));
});
</script>
@endsection