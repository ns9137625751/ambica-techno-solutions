@extends('layouts.app')

@section('title', 'Metal Fabrication Services - Ambica Techno Solutions')
@section('meta_description', 'Custom metal fabrication services for industrial and commercial applications. Professional welding, cutting, and assembly solutions.')

@section('content')
<!-- Page Header -->
<section class="hero-section text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Metal Fabrication Services</h1>
                <p class="lead mb-4">Custom metal fabrication solutions for industrial and commercial applications with expert welding and assembly.</p>
                <a href="{{ route('contact') }}" class="btn btn-light btn-lg">Get Quote</a>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-hammer display-1 opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Service Images -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-3 mb-5">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=600&h=400&fit=crop" alt="Metal Fabrication" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-3">
                <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=300&h=200&fit=crop" alt="Welding Work" class="img-fluid rounded shadow mb-3">
                <img src="https://images.unsplash.com/photo-1565814329452-e1efa11c5b89?w=300&h=200&fit=crop" alt="Metal Assembly" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-3">
                <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300&h=400&fit=crop" alt="Industrial Work" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Service Details -->
<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <h2 class="fw-bold text-primary mb-4">Expert Metal Fabrication</h2>
                <p class="lead mb-4">Our skilled fabricators combine traditional craftsmanship with modern technology to deliver high-quality metal fabrication solutions.</p>
                
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <h5 class="fw-bold">Fabrication Services</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>MIG/TIG Welding</li>
                            <li><i class="fas fa-check text-success me-2"></i>Arc Welding</li>
                            <li><i class="fas fa-check text-success me-2"></i>Metal Cutting</li>
                            <li><i class="fas fa-check text-success me-2"></i>Bending & Forming</li>
                            <li><i class="fas fa-check text-success me-2"></i>Assembly Services</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5 class="fw-bold">Industries Served</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Construction</li>
                            <li><i class="fas fa-check text-success me-2"></i>Manufacturing</li>
                            <li><i class="fas fa-check text-success me-2"></i>Automotive</li>
                            <li><i class="fas fa-check text-success me-2"></i>Food Processing</li>
                            <li><i class="fas fa-check text-success me-2"></i>Infrastructure</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-primary mb-3">Capabilities</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Custom Design</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Precision Welding</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Quality Materials</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Finishing Services</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>On-time Delivery</li>
                        </ul>
                        
                        <a href="{{ route('contact') }}" class="btn btn-primary w-100 mt-3">Request Quote</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection