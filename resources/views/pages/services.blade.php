@extends('layouts.app')

@section('title', 'Services - Ambica Techno Solutions')
@section('meta_description', 'Comprehensive manufacturing services including laser cutting, fabrication, machinery development, elevator parts, and industrial solutions.')

@section('content')
<!-- Page Header -->
<section class="hero-section text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-4">Our Services</h1>
                <p class="lead">Comprehensive manufacturing and engineering solutions for your business needs</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            @foreach($services as $index => $service)
            <div class="col-lg-6 col-md-6">
                <div class="card service-card h-100 border-0 shadow">
                    <img src="https://images.unsplash.com/photo-{{ $index % 4 == 0 ? '1581092160562-40aa08e78837' : ($index % 4 == 1 ? '1504328345606-18bbc8c9d7d1' : ($index % 4 == 2 ? '1581092160607-ee22621dd758' : '1558618666-fcd25c85cd64')) }}?w=800&h=300&fit=crop" alt="{{ $service['title'] }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start">
                            <div class="service-icon me-4">
                                @switch($service['icon'])
                                    @case('laser-icon')
                                        <i class="fas fa-cut text-primary display-5"></i>
                                        @break
                                    @case('fabrication-icon')
                                        <i class="fas fa-hammer text-primary display-5"></i>
                                        @break
                                    @case('banding-icon')
                                        <i class="fas fa-tape text-primary display-5"></i>
                                        @break
                                    @case('machinery-icon')
                                        <i class="fas fa-cogs text-primary display-5"></i>
                                        @break
                                    @case('garbage-icon')
                                        <i class="fas fa-recycle text-primary display-5"></i>
                                        @break
                                    @case('elevator-icon')
                                        <i class="fas fa-elevator text-primary display-5"></i>
                                        @break
                                    @case('camera-icon')
                                        <i class="fas fa-camera text-primary display-5"></i>
                                        @break
                                    @case('rack-icon')
                                        <i class="fas fa-boxes text-primary display-5"></i>
                                        @break
                                    @default
                                        <i class="fas fa-cog text-primary display-5"></i>
                                @endswitch
                            </div>
                            <div class="flex-grow-1">
                                <h4 class="card-title fw-bold text-primary mb-3">{{ $service['title'] }}</h4>
                                <p class="card-text text-muted mb-4">{{ $service['description'] }}</p>
                                
                                <div class="service-features mb-4">
                                    <h6 class="fw-bold mb-2">Key Features:</h6>
                                    <ul class="list-unstyled">
                                        @switch($service['title'])
                                            @case('Laser Cutting')
                                                <li><i class="fas fa-check text-success me-2"></i>High precision cutting</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Multiple material support</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Clean edge finishing</li>
                                                @break
                                            @case('Fabrication')
                                                <li><i class="fas fa-check text-success me-2"></i>Custom metal work</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Welding services</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Quality assurance</li>
                                                @break
                                            @case('Banding')
                                                <li><i class="fas fa-check text-success me-2"></i>Industrial packaging</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Secure binding</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Various materials</li>
                                                @break
                                            @case('Machinery Development')
                                                <li><i class="fas fa-check text-success me-2"></i>Custom machinery design</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Manufacturing support</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Installation & maintenance</li>
                                                @break
                                            @case('Garbage Machine Manufacturing')
                                                <li><i class="fas fa-check text-success me-2"></i>Waste processing equipment</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Eco-friendly solutions</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Efficient waste management</li>
                                                @break
                                            @case('Elevator Parts Manufacturing')
                                                <li><i class="fas fa-check text-success me-2"></i>High-quality components</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Safety compliance</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Reliable performance</li>
                                                @break
                                            @case('Camera Sales & Service')
                                                <li><i class="fas fa-check text-success me-2"></i>Professional equipment</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Expert service support</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Warranty coverage</li>
                                                @break
                                            @case('Industrial Racks')
                                                <li><i class="fas fa-check text-success me-2"></i>Custom storage solutions</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Durable construction</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Space optimization</li>
                                                @break
                                        @endswitch
                                    </ul>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <a href="{{ route($service['route']) }}" class="btn btn-outline-primary">
                                        <i class="fas fa-info-circle me-2"></i>View More
                                    </a>
                                    <a href="{{ route('contact') }}" class="btn btn-primary">
                                        <i class="fas fa-envelope me-2"></i>Get Quote
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">Our Work Process</h2>
            <p class="lead text-muted">Simple and efficient process to deliver quality results</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 text-center">
                <div class="process-step">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <span class="fw-bold">1</span>
                    </div>
                    <h5 class="fw-bold">Consultation</h5>
                    <p class="text-muted">Initial discussion to understand your requirements and project scope.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 text-center">
                <div class="process-step">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <span class="fw-bold">2</span>
                    </div>
                    <h5 class="fw-bold">Planning</h5>
                    <p class="text-muted">Detailed project planning with timeline and resource allocation.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 text-center">
                <div class="process-step">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <span class="fw-bold">3</span>
                    </div>
                    <h5 class="fw-bold">Execution</h5>
                    <p class="text-muted">Professional execution with quality control at every stage.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 text-center">
                <div class="process-step">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <span class="fw-bold">4</span>
                    </div>
                    <h5 class="fw-bold">Delivery</h5>
                    <p class="text-muted">Timely delivery with complete documentation and support.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section-padding bg-primary text-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Need a Custom Solution?</h2>
        <p class="lead mb-4">Our expert team is ready to discuss your specific requirements and provide tailored solutions.</p>
        <a href="{{ route('contact') }}" class="btn btn-light btn-lg">
            <i class="fas fa-comments me-2"></i>Start Discussion
        </a>
    </div>
</section>
@endsection