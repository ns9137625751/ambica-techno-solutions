@extends('layouts.app')

@section('title', 'Laser Cutting Services - Ambica Techno Solutions')
@section('meta_description', 'Professional laser cutting services with high precision and clean edges for various materials. Quality laser cutting solutions for industrial applications.')

@section('content')
<!-- Page Header -->
<section class="hero-section text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Laser Cutting Services</h1>
                <p class="lead mb-4">Precision laser cutting with high accuracy and clean edges for various materials and industrial applications.</p>
                <a href="{{ route('contact') }}" class="btn btn-light btn-lg">Get Quote</a>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-cut display-1 opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Service Images -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-3 mb-5">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=600&h=400&fit=crop" alt="Laser Cutting Machine" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-3">
                <img src="https://images.unsplash.com/photo-1565814329452-e1efa11c5b89?w=300&h=200&fit=crop" alt="Laser Process" class="img-fluid rounded shadow mb-3">
                <img src="https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=300&h=200&fit=crop" alt="Metal Cutting" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-3">
                <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=300&h=400&fit=crop" alt="Precision Work" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Service Details -->
<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <h2 class="fw-bold text-primary mb-4">Professional Laser Cutting Solutions</h2>
                <p class="lead mb-4">Our state-of-the-art laser cutting technology delivers exceptional precision and quality for a wide range of materials and applications.</p>
                
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <h5 class="fw-bold">Materials We Cut</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Stainless Steel</li>
                            <li><i class="fas fa-check text-success me-2"></i>Mild Steel</li>
                            <li><i class="fas fa-check text-success me-2"></i>Aluminum</li>
                            <li><i class="fas fa-check text-success me-2"></i>Brass & Copper</li>
                            <li><i class="fas fa-check text-success me-2"></i>Acrylic & Plastics</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5 class="fw-bold">Applications</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Automotive Parts</li>
                            <li><i class="fas fa-check text-success me-2"></i>Architectural Elements</li>
                            <li><i class="fas fa-check text-success me-2"></i>Industrial Components</li>
                            <li><i class="fas fa-check text-success me-2"></i>Decorative Panels</li>
                            <li><i class="fas fa-check text-success me-2"></i>Custom Prototypes</li>
                        </ul>
                    </div>
                </div>
                
                <h4 class="fw-bold mb-3">Why Choose Our Laser Cutting?</h4>
                <p>Our advanced laser cutting technology ensures superior quality, precision, and efficiency for all your cutting needs.</p>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-primary mb-3">Key Features</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>High Precision Cutting</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Clean Edge Finish</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Fast Turnaround</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Complex Geometries</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Minimal Material Waste</li>
                        </ul>
                        
                        <hr>
                        
                        <h6 class="fw-bold mb-3">Specifications</h6>
                        <p class="small text-muted mb-2"><strong>Thickness Range:</strong> 0.5mm - 25mm</p>
                        <p class="small text-muted mb-2"><strong>Cutting Area:</strong> Up to 3000x1500mm</p>
                        <p class="small text-muted mb-2"><strong>Tolerance:</strong> ±0.1mm</p>
                        
                        <a href="{{ route('contact') }}" class="btn btn-primary w-100 mt-3">Request Quote</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="section-padding bg-light">
    <div class="container">
        <h2 class="text-center fw-bold text-primary mb-5">Our Laser Cutting Process</h2>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 text-center">
                <div class="process-step">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <span class="fw-bold">1</span>
                    </div>
                    <h5 class="fw-bold">Design Review</h5>
                    <p class="text-muted">Analysis of your design files and material requirements.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 text-center">
                <div class="process-step">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <span class="fw-bold">2</span>
                    </div>
                    <h5 class="fw-bold">Programming</h5>
                    <p class="text-muted">Optimized cutting paths and parameter setup.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 text-center">
                <div class="process-step">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <span class="fw-bold">3</span>
                    </div>
                    <h5 class="fw-bold">Cutting</h5>
                    <p class="text-muted">Precision laser cutting with quality monitoring.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 text-center">
                <div class="process-step">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <span class="fw-bold">4</span>
                    </div>
                    <h5 class="fw-bold">Quality Check</h5>
                    <p class="text-muted">Final inspection and delivery preparation.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection