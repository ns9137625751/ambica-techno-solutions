@extends('layouts.app')

@section('title', 'Camera Sales & Service - Ambica Techno Solutions')
@section('meta_description', 'Professional camera equipment sales and comprehensive service solutions. Expert camera repair, maintenance, and technical support.')

@section('content')
<!-- Page Header -->
<section class="hero-section text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Camera Sales & Service</h1>
                <p class="lead mb-4">Professional camera equipment sales and comprehensive service solutions with expert technical support and maintenance.</p>
                <a href="{{ route('contact') }}" class="btn btn-light btn-lg">Get Quote</a>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-camera display-1 opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Service Details -->
<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <h2 class="fw-bold text-primary mb-4">Complete Camera Solutions</h2>
                <p class="lead mb-4">We provide comprehensive camera sales and service solutions for professional photography, security systems, and industrial applications.</p>
                
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <h5 class="fw-bold">Sales & Products</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>DSLR Cameras</li>
                            <li><i class="fas fa-check text-success me-2"></i>Security Cameras</li>
                            <li><i class="fas fa-check text-success me-2"></i>Industrial Cameras</li>
                            <li><i class="fas fa-check text-success me-2"></i>Lenses & Accessories</li>
                            <li><i class="fas fa-check text-success me-2"></i>Surveillance Systems</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5 class="fw-bold">Service Solutions</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Repair Services</li>
                            <li><i class="fas fa-check text-success me-2"></i>Maintenance</li>
                            <li><i class="fas fa-check text-success me-2"></i>Installation</li>
                            <li><i class="fas fa-check text-success me-2"></i>Technical Support</li>
                            <li><i class="fas fa-check text-success me-2"></i>Warranty Services</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-primary mb-3">Our Services</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Expert Technicians</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Genuine Parts</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Quick Turnaround</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Warranty Coverage</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Competitive Pricing</li>
                        </ul>
                        
                        <a href="{{ route('contact') }}" class="btn btn-primary w-100 mt-3">Get Service</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection