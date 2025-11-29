@extends('layouts.app')

@section('title', 'Gallery - Ambica Techno Solutions')
@section('meta_description', 'View our project gallery showcasing completed manufacturing and engineering projects, quality workmanship, and industrial solutions.')

@section('content')
<!-- Page Header -->
<section class="hero-section text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-4">Project Gallery</h1>
                <p class="lead">Showcasing our expertise through completed projects and quality workmanship</p>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Filter -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="text-center">
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-primary active" data-filter="all">All Projects</button>
                <button type="button" class="btn btn-outline-primary" data-filter="laser-cutting">Laser Cutting</button>
                <button type="button" class="btn btn-outline-primary" data-filter="fabrication">Fabrication</button>
                <button type="button" class="btn btn-outline-primary" data-filter="machinery">Machinery</button>
                <button type="button" class="btn btn-outline-primary" data-filter="racks">Industrial Racks</button>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Grid -->
<section class="section-padding">
    <div class="container">
        <div class="row g-4" id="gallery-grid">
            <!-- Laser Cutting Projects -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="laser-cutting">
                <div class="gallery-card">
                    <div class="gallery-image bg-secondary rounded" style="height: 250px;">
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <div class="text-center text-white">
                                <i class="fas fa-cut display-4 mb-2"></i>
                                <h6>Precision Laser Cutting</h6>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-content p-3">
                        <h5 class="fw-bold text-primary">Metal Sheet Cutting</h5>
                        <p class="text-muted mb-2">High-precision laser cutting for automotive components</p>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>Completed: March 2024
                        </small>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 gallery-item" data-category="laser-cutting">
                <div class="gallery-card">
                    <div class="gallery-image bg-secondary rounded" style="height: 250px;">
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <div class="text-center text-white">
                                <i class="fas fa-cut display-4 mb-2"></i>
                                <h6>Complex Geometries</h6>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-content p-3">
                        <h5 class="fw-bold text-primary">Decorative Panels</h5>
                        <p class="text-muted mb-2">Intricate laser-cut decorative panels for architectural use</p>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>Completed: February 2024
                        </small>
                    </div>
                </div>
            </div>
            
            <!-- Fabrication Projects -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="fabrication">
                <div class="gallery-card">
                    <div class="gallery-image bg-secondary rounded" style="height: 250px;">
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <div class="text-center text-white">
                                <i class="fas fa-hammer display-4 mb-2"></i>
                                <h6>Steel Fabrication</h6>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-content p-3">
                        <h5 class="fw-bold text-primary">Industrial Framework</h5>
                        <p class="text-muted mb-2">Heavy-duty steel framework for manufacturing facility</p>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>Completed: January 2024
                        </small>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 gallery-item" data-category="fabrication">
                <div class="gallery-card">
                    <div class="gallery-image bg-secondary rounded" style="height: 250px;">
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <div class="text-center text-white">
                                <i class="fas fa-hammer display-4 mb-2"></i>
                                <h6>Custom Welding</h6>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-content p-3">
                        <h5 class="fw-bold text-primary">Stainless Steel Assembly</h5>
                        <p class="text-muted mb-2">Food-grade stainless steel equipment fabrication</p>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>Completed: December 2023
                        </small>
                    </div>
                </div>
            </div>
            
            <!-- Machinery Projects -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="machinery">
                <div class="gallery-card">
                    <div class="gallery-image bg-secondary rounded" style="height: 250px;">
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <div class="text-center text-white">
                                <i class="fas fa-cogs display-4 mb-2"></i>
                                <h6>Custom Machinery</h6>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-content p-3">
                        <h5 class="fw-bold text-primary">Packaging Machine</h5>
                        <p class="text-muted mb-2">Automated packaging machinery for food industry</p>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>Completed: November 2023
                        </small>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 gallery-item" data-category="machinery">
                <div class="gallery-card">
                    <div class="gallery-image bg-secondary rounded" style="height: 250px;">
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <div class="text-center text-white">
                                <i class="fas fa-recycle display-4 mb-2"></i>
                                <h6>Waste Processing</h6>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-content p-3">
                        <h5 class="fw-bold text-primary">Garbage Processing Unit</h5>
                        <p class="text-muted mb-2">Industrial waste processing and recycling equipment</p>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>Completed: October 2023
                        </small>
                    </div>
                </div>
            </div>
            
            <!-- Industrial Racks Projects -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="racks">
                <div class="gallery-card">
                    <div class="gallery-image bg-secondary rounded" style="height: 250px;">
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <div class="text-center text-white">
                                <i class="fas fa-boxes display-4 mb-2"></i>
                                <h6>Storage Solutions</h6>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-content p-3">
                        <h5 class="fw-bold text-primary">Warehouse Racking</h5>
                        <p class="text-muted mb-2">Heavy-duty warehouse storage racking system</p>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>Completed: September 2023
                        </small>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 gallery-item" data-category="racks">
                <div class="gallery-card">
                    <div class="gallery-image bg-secondary rounded" style="height: 250px;">
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <div class="text-center text-white">
                                <i class="fas fa-boxes display-4 mb-2"></i>
                                <h6>Display Racks</h6>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-content p-3">
                        <h5 class="fw-bold text-primary">Retail Display System</h5>
                        <p class="text-muted mb-2">Custom retail display racks for shoe store</p>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>Completed: August 2023
                        </small>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 gallery-item" data-category="fabrication">
                <div class="gallery-card">
                    <div class="gallery-image bg-secondary rounded" style="height: 250px;">
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <div class="text-center text-white">
                                <i class="fas fa-elevator display-4 mb-2"></i>
                                <h6>Elevator Components</h6>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-content p-3">
                        <h5 class="fw-bold text-primary">Elevator Door System</h5>
                        <p class="text-muted mb-2">Precision-manufactured elevator door components</p>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>Completed: July 2023
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Load More Button -->
        <div class="text-center mt-5">
            <button class="btn btn-outline-primary btn-lg" id="load-more">
                <i class="fas fa-plus me-2"></i>Load More Projects
            </button>
        </div>
    </div>
</section>

<!-- Project Statistics -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">Project Statistics</h2>
            <p class="lead text-muted">Numbers that reflect our commitment to excellence</p>
        </div>
        
        <div class="row text-center">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-item">
                    <i class="fas fa-project-diagram text-primary display-4 mb-3"></i>
                    <h3 class="fw-bold text-primary">500+</h3>
                    <p class="text-muted">Projects Completed</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-item">
                    <i class="fas fa-users text-primary display-4 mb-3"></i>
                    <h3 class="fw-bold text-primary">200+</h3>
                    <p class="text-muted">Satisfied Clients</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-item">
                    <i class="fas fa-clock text-primary display-4 mb-3"></i>
                    <h3 class="fw-bold text-primary">98%</h3>
                    <p class="text-muted">On-Time Delivery</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-item">
                    <i class="fas fa-star text-primary display-4 mb-3"></i>
                    <h3 class="fw-bold text-primary">4.9/5</h3>
                    <p class="text-muted">Client Satisfaction</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section-padding bg-primary text-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Ready to Start Your Project?</h2>
        <p class="lead mb-4">Let us bring your manufacturing and engineering vision to life with our expertise and quality craftsmanship.</p>
        <a href="{{ route('contact') }}" class="btn btn-light btn-lg">
            <i class="fas fa-rocket me-2"></i>Start Your Project
        </a>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gallery filter functionality
    const filterButtons = document.querySelectorAll('[data-filter]');
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Filter gallery items
            galleryItems.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-category') === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
    
    // Load more functionality (placeholder)
    document.getElementById('load-more').addEventListener('click', function() {
        alert('More projects will be loaded here. This is a demo implementation.');
    });
});
</script>
@endpush
@endsection