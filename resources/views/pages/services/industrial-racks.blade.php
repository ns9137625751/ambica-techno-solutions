@extends('layouts.app')

@section('title', 'Industrial Racks & Storage Solutions - Ambica Techno Solutions')
@section('meta_description', 'Custom industrial racks, shoe racks, and storage solutions. Heavy-duty warehouse racking systems and modular storage solutions.')

@section('content')
<!-- Page Header -->
<section class="hero-section text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Industrial Racks & Storage Solutions</h1>
                <p class="lead mb-4">Custom industrial racks, shoe racks, and comprehensive storage solutions for optimal space utilization and organization.</p>
                <a href="{{ route('contact') }}" class="btn btn-light btn-lg">Get Quote</a>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-boxes display-1 opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Service Details -->
<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <h2 class="fw-bold text-primary mb-4">Comprehensive Storage Solutions</h2>
                <p class="lead mb-4">We design and manufacture custom storage solutions that maximize space efficiency and improve organizational workflow for various industries.</p>
                
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <h5 class="fw-bold">Rack Types</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Warehouse Racks</li>
                            <li><i class="fas fa-check text-success me-2"></i>Shoe Display Racks</li>
                            <li><i class="fas fa-check text-success me-2"></i>Heavy Duty Racks</li>
                            <li><i class="fas fa-check text-success me-2"></i>Retail Display Systems</li>
                            <li><i class="fas fa-check text-success me-2"></i>Custom Storage Units</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5 class="fw-bold">Applications</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Warehouses</li>
                            <li><i class="fas fa-check text-success me-2"></i>Retail Stores</li>
                            <li><i class="fas fa-check text-success me-2"></i>Manufacturing Units</li>
                            <li><i class="fas fa-check text-success me-2"></i>Distribution Centers</li>
                            <li><i class="fas fa-check text-success me-2"></i>Commercial Spaces</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-primary mb-3">Features</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Custom Dimensions</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Heavy-Duty Construction</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Modular Design</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Easy Assembly</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Space Optimization</li>
                        </ul>
                        
                        <a href="{{ route('contact') }}" class="btn btn-primary w-100 mt-3">Request Quote</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection