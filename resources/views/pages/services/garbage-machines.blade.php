@extends('layouts.app')

@section('title', 'Garbage Machine Manufacturing - Ambica Techno Solutions')
@section('meta_description', 'Specialized garbage processing and waste management machinery manufacturing. Eco-friendly waste processing equipment and solutions.')

@section('content')
<!-- Page Header -->
<section class="hero-section text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Garbage Machine Manufacturing</h1>
                <p class="lead mb-4">Specialized garbage processing and waste management machinery for efficient and eco-friendly waste handling solutions.</p>
                <a href="{{ route('contact') }}" class="btn btn-light btn-lg">Get Quote</a>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-recycle display-1 opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Service Images -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-3 mb-5">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&h=400&fit=crop" alt="Garbage Machine" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-3">
                <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=300&h=200&fit=crop" alt="Waste Equipment" class="img-fluid rounded shadow mb-3">
                <img src="https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=300&h=200&fit=crop" alt="Processing Machine" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-3">
                <img src="https://images.unsplash.com/photo-1586864387967-d02ef85d93e8?w=300&h=400&fit=crop" alt="Waste Management" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Service Details -->
<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <h2 class="fw-bold text-primary mb-4">Advanced Waste Management Solutions</h2>
                <p class="lead mb-4">Our garbage processing machines are designed to handle various types of waste efficiently while maintaining environmental standards.</p>
                
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <h5 class="fw-bold">Machine Types</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Waste Shredders</li>
                            <li><i class="fas fa-check text-success me-2"></i>Compactors</li>
                            <li><i class="fas fa-check text-success me-2"></i>Sorting Systems</li>
                            <li><i class="fas fa-check text-success me-2"></i>Recycling Equipment</li>
                            <li><i class="fas fa-check text-success me-2"></i>Composting Machines</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5 class="fw-bold">Applications</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Municipal Waste</li>
                            <li><i class="fas fa-check text-success me-2"></i>Industrial Waste</li>
                            <li><i class="fas fa-check text-success me-2"></i>Organic Waste</li>
                            <li><i class="fas fa-check text-success me-2"></i>Plastic Recycling</li>
                            <li><i class="fas fa-check text-success me-2"></i>Commercial Facilities</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-primary mb-3">Key Benefits</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Eco-Friendly Design</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Energy Efficient</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Low Maintenance</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>High Capacity</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Automated Operation</li>
                        </ul>
                        
                        <a href="{{ route('contact') }}" class="btn btn-primary w-100 mt-3">Request Quote</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection