@extends('layouts.app')

@section('title', 'Machinery Development - Ambica Techno Solutions')
@section('meta_description', 'Complete machinery development and manufacturing solutions. Custom industrial machinery design, development, and production services.')

@section('content')
<!-- Page Header -->
<section class="hero-section text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Machinery Development</h1>
                <p class="lead mb-4">Complete machinery development and manufacturing solutions from concept to production with cutting-edge technology.</p>
                <a href="{{ route('contact') }}" class="btn btn-light btn-lg">Get Quote</a>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-cogs display-1 opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Service Images -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-3 mb-5">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=600&h=400&fit=crop" alt="Machinery Development" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-3">
                <img src="https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=300&h=200&fit=crop" alt="Custom Machinery" class="img-fluid rounded shadow mb-3">
                <img src="https://images.unsplash.com/photo-1565814329452-e1efa11c5b89?w=300&h=200&fit=crop" alt="Manufacturing Equipment" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-3">
                <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300&h=400&fit=crop" alt="Industrial Machinery" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Service Details -->
<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <h2 class="fw-bold text-primary mb-4">Custom Machinery Solutions</h2>
                <p class="lead mb-4">We specialize in developing custom machinery solutions tailored to your specific industrial requirements and operational needs.</p>
                
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <h5 class="fw-bold">Development Services</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Concept Design</li>
                            <li><i class="fas fa-check text-success me-2"></i>3D Modeling</li>
                            <li><i class="fas fa-check text-success me-2"></i>Prototyping</li>
                            <li><i class="fas fa-check text-success me-2"></i>Testing & Validation</li>
                            <li><i class="fas fa-check text-success me-2"></i>Production Setup</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5 class="fw-bold">Machinery Types</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Production Equipment</li>
                            <li><i class="fas fa-check text-success me-2"></i>Assembly Lines</li>
                            <li><i class="fas fa-check text-success me-2"></i>Packaging Machines</li>
                            <li><i class="fas fa-check text-success me-2"></i>Processing Equipment</li>
                            <li><i class="fas fa-check text-success me-2"></i>Automation Systems</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-primary mb-3">Our Expertise</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Custom Engineering</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Advanced Technology</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Quality Manufacturing</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Installation Support</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Maintenance Services</li>
                        </ul>
                        
                        <a href="{{ route('contact') }}" class="btn btn-primary w-100 mt-3">Discuss Project</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection