@extends('layouts.app')

@section('title', 'Banding Services - Ambica Techno Solutions')
@section('meta_description', 'Professional banding solutions for packaging and industrial applications. Quality banding services for secure packaging.')

@section('content')
<!-- Page Header -->
<section class="hero-section text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Banding Services</h1>
                <p class="lead mb-4">Professional banding solutions for packaging and industrial applications with secure and reliable binding.</p>
                <a href="{{ route('contact') }}" class="btn btn-light btn-lg">Get Quote</a>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-tape display-1 opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Service Images -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-3 mb-5">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1586864387967-d02ef85d93e8?w=600&h=400&fit=crop" alt="Banding Equipment" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-3">
                <img src="https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=300&h=200&fit=crop" alt="Industrial Banding" class="img-fluid rounded shadow mb-3">
                <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300&h=200&fit=crop" alt="Packaging Solutions" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-3">
                <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=300&h=400&fit=crop" alt="Banding Process" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Service Details -->
<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <h2 class="fw-bold text-primary mb-4">Comprehensive Banding Solutions</h2>
                <p class="lead mb-4">Our banding services provide secure packaging and binding solutions for various industrial and commercial needs.</p>
                
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <h5 class="fw-bold">Banding Types</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Steel Banding</li>
                            <li><i class="fas fa-check text-success me-2"></i>Plastic Strapping</li>
                            <li><i class="fas fa-check text-success me-2"></i>Polyester Banding</li>
                            <li><i class="fas fa-check text-success me-2"></i>Composite Strapping</li>
                            <li><i class="fas fa-check text-success me-2"></i>Custom Solutions</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5 class="fw-bold">Applications</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Heavy Machinery</li>
                            <li><i class="fas fa-check text-success me-2"></i>Construction Materials</li>
                            <li><i class="fas fa-check text-success me-2"></i>Industrial Packaging</li>
                            <li><i class="fas fa-check text-success me-2"></i>Shipping & Logistics</li>
                            <li><i class="fas fa-check text-success me-2"></i>Warehouse Storage</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-primary mb-3">Features</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>High Tensile Strength</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Weather Resistant</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Cost Effective</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Easy Application</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Reliable Security</li>
                        </ul>
                        
                        <a href="{{ route('contact') }}" class="btn btn-primary w-100 mt-3">Request Quote</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection