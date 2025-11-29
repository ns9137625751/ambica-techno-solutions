@extends('layouts.app')

@section('title', 'Elevator Parts Manufacturing - Ambica Techno Solutions')
@section('meta_description', 'High-quality elevator components and parts manufacturing. Safety-certified elevator parts with precision engineering and reliable performance.')

@section('content')
<!-- Page Header -->
<section class="hero-section text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Elevator Parts Manufacturing</h1>
                <p class="lead mb-4">High-quality elevator components and parts manufacturing with safety certification and precision engineering.</p>
                <a href="{{ route('contact') }}" class="btn btn-light btn-lg">Get Quote</a>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-elevator display-1 opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Service Details -->
<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <h2 class="fw-bold text-primary mb-4">Precision Elevator Components</h2>
                <p class="lead mb-4">We manufacture high-quality elevator parts that meet international safety standards and ensure reliable performance for vertical transportation systems.</p>
                
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <h5 class="fw-bold">Components We Manufacture</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Door Systems</li>
                            <li><i class="fas fa-check text-success me-2"></i>Guide Rails</li>
                            <li><i class="fas fa-check text-success me-2"></i>Safety Components</li>
                            <li><i class="fas fa-check text-success me-2"></i>Control Panels</li>
                            <li><i class="fas fa-check text-success me-2"></i>Cabin Fixtures</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5 class="fw-bold">Elevator Types</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Passenger Elevators</li>
                            <li><i class="fas fa-check text-success me-2"></i>Freight Elevators</li>
                            <li><i class="fas fa-check text-success me-2"></i>Service Elevators</li>
                            <li><i class="fas fa-check text-success me-2"></i>Hospital Elevators</li>
                            <li><i class="fas fa-check text-success me-2"></i>Residential Elevators</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-primary mb-3">Quality Standards</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Safety Certified</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Precision Engineering</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Durable Materials</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Quality Testing</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Compliance Standards</li>
                        </ul>
                        
                        <a href="{{ route('contact') }}" class="btn btn-primary w-100 mt-3">Request Quote</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection