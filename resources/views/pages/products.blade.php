@extends('layouts.app')

@section('title', 'Products - Ambica Techno Solutions')
@section('meta_description', 'Explore our range of manufactured products including industrial machinery, elevator parts, garbage processing equipment, and custom solutions.')

@section('content')
<!-- Page Header -->
<section class="hero-section text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-4">Our Products</h1>
                <p class="lead">Quality manufactured products for diverse industrial applications</p>
            </div>
        </div>
    </div>
</section>

<!-- Product Categories -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">Product Categories</h2>
            <p class="lead text-muted">Comprehensive range of manufactured products and solutions</p>
        </div>
        
        <div class="row g-4">
            <!-- Industrial Machinery -->
            <div class="col-lg-4 col-md-6">
                <div class="card product-category h-100 border-0 shadow">
                    <div class="card-body p-4 text-center">
                        <i class="fas fa-cogs text-primary display-4 mb-4"></i>
                        <h4 class="fw-bold text-primary mb-3">Industrial Machinery</h4>
                        <p class="text-muted mb-4">Custom-designed machinery for various industrial applications, built to specifications and quality standards.</p>
                        
                        <div class="product-features text-start">
                            <h6 class="fw-bold mb-2">Features:</h6>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i>Custom design & manufacturing</li>
                                <li><i class="fas fa-check text-success me-2"></i>High-performance components</li>
                                <li><i class="fas fa-check text-success me-2"></i>Comprehensive testing</li>
                                <li><i class="fas fa-check text-success me-2"></i>Installation support</li>
                            </ul>
                        </div>
                        
                        <a href="{{ route('contact') }}" class="btn btn-primary mt-3">
                            <i class="fas fa-info-circle me-2"></i>Learn More
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Garbage Processing Equipment -->
            <div class="col-lg-4 col-md-6">
                <div class="card product-category h-100 border-0 shadow">
                    <div class="card-body p-4 text-center">
                        <i class="fas fa-recycle text-primary display-4 mb-4"></i>
                        <h4 class="fw-bold text-primary mb-3">Garbage Processing Equipment</h4>
                        <p class="text-muted mb-4">Eco-friendly waste management solutions designed for efficient garbage processing and recycling.</p>
                        
                        <div class="product-features text-start">
                            <h6 class="fw-bold mb-2">Features:</h6>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i>Automated processing</li>
                                <li><i class="fas fa-check text-success me-2"></i>Energy efficient operation</li>
                                <li><i class="fas fa-check text-success me-2"></i>Minimal maintenance</li>
                                <li><i class="fas fa-check text-success me-2"></i>Environmental compliance</li>
                            </ul>
                        </div>
                        
                        <a href="{{ route('contact') }}" class="btn btn-primary mt-3">
                            <i class="fas fa-info-circle me-2"></i>Learn More
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Elevator Components -->
            <div class="col-lg-4 col-md-6">
                <div class="card product-category h-100 border-0 shadow">
                    <div class="card-body p-4 text-center">
                        <i class="fas fa-elevator text-primary display-4 mb-4"></i>
                        <h4 class="fw-bold text-primary mb-3">Elevator Components</h4>
                        <p class="text-muted mb-4">High-quality elevator parts and components manufactured to meet safety standards and performance requirements.</p>
                        
                        <div class="product-features text-start">
                            <h6 class="fw-bold mb-2">Features:</h6>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i>Safety certified components</li>
                                <li><i class="fas fa-check text-success me-2"></i>Durable construction</li>
                                <li><i class="fas fa-check text-success me-2"></i>Precision engineering</li>
                                <li><i class="fas fa-check text-success me-2"></i>Quality assurance</li>
                            </ul>
                        </div>
                        
                        <a href="{{ route('contact') }}" class="btn btn-primary mt-3">
                            <i class="fas fa-info-circle me-2"></i>Learn More
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Industrial Storage Solutions -->
            <div class="col-lg-4 col-md-6">
                <div class="card product-category h-100 border-0 shadow">
                    <div class="card-body p-4 text-center">
                        <i class="fas fa-boxes text-primary display-4 mb-4"></i>
                        <h4 class="fw-bold text-primary mb-3">Industrial Storage Solutions</h4>
                        <p class="text-muted mb-4">Custom storage racks and industrial shelving systems designed for optimal space utilization and organization.</p>
                        
                        <div class="product-features text-start">
                            <h6 class="fw-bold mb-2">Features:</h6>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i>Custom dimensions</li>
                                <li><i class="fas fa-check text-success me-2"></i>Heavy-duty construction</li>
                                <li><i class="fas fa-check text-success me-2"></i>Modular design</li>
                                <li><i class="fas fa-check text-success me-2"></i>Easy assembly</li>
                            </ul>
                        </div>
                        
                        <a href="{{ route('contact') }}" class="btn btn-primary mt-3">
                            <i class="fas fa-info-circle me-2"></i>Learn More
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Fabricated Components -->
            <div class="col-lg-4 col-md-6">
                <div class="card product-category h-100 border-0 shadow">
                    <div class="card-body p-4 text-center">
                        <i class="fas fa-hammer text-primary display-4 mb-4"></i>
                        <h4 class="fw-bold text-primary mb-3">Fabricated Components</h4>
                        <p class="text-muted mb-4">Precision-fabricated metal components and assemblies for various industrial and commercial applications.</p>
                        
                        <div class="product-features text-start">
                            <h6 class="fw-bold mb-2">Features:</h6>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i>Precision fabrication</li>
                                <li><i class="fas fa-check text-success me-2"></i>Multiple material options</li>
                                <li><i class="fas fa-check text-success me-2"></i>Custom specifications</li>
                                <li><i class="fas fa-check text-success me-2"></i>Quality finishing</li>
                            </ul>
                        </div>
                        
                        <a href="{{ route('contact') }}" class="btn btn-primary mt-3">
                            <i class="fas fa-info-circle me-2"></i>Learn More
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Laser Cut Products -->
            <div class="col-lg-4 col-md-6">
                <div class="card product-category h-100 border-0 shadow">
                    <div class="card-body p-4 text-center">
                        <i class="fas fa-cut text-primary display-4 mb-4"></i>
                        <h4 class="fw-bold text-primary mb-3">Laser Cut Products</h4>
                        <p class="text-muted mb-4">Precision laser-cut components and products with clean edges and accurate dimensions for various applications.</p>
                        
                        <div class="product-features text-start">
                            <h6 class="fw-bold mb-2">Features:</h6>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i>High precision cutting</li>
                                <li><i class="fas fa-check text-success me-2"></i>Clean edge finish</li>
                                <li><i class="fas fa-check text-success me-2"></i>Complex geometries</li>
                                <li><i class="fas fa-check text-success me-2"></i>Fast turnaround</li>
                            </ul>
                        </div>
                        
                        <a href="{{ route('contact') }}" class="btn btn-primary mt-3">
                            <i class="fas fa-info-circle me-2"></i>Learn More
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Specifications -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">Product Specifications</h2>
            <p class="lead text-muted">Quality standards and specifications for our manufactured products</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 text-center">
                <div class="spec-item">
                    <i class="fas fa-certificate text-primary display-4 mb-3"></i>
                    <h5 class="fw-bold">Quality Certified</h5>
                    <p class="text-muted">All products meet international quality standards and certifications.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 text-center">
                <div class="spec-item">
                    <i class="fas fa-ruler text-primary display-4 mb-3"></i>
                    <h5 class="fw-bold">Precision Engineering</h5>
                    <p class="text-muted">Manufactured with tight tolerances and precision engineering techniques.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 text-center">
                <div class="spec-item">
                    <i class="fas fa-shield-alt text-primary display-4 mb-3"></i>
                    <h5 class="fw-bold">Durability Tested</h5>
                    <p class="text-muted">Rigorous testing ensures long-lasting performance and reliability.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 text-center">
                <div class="spec-item">
                    <i class="fas fa-wrench text-primary display-4 mb-3"></i>
                    <h5 class="fw-bold">Easy Maintenance</h5>
                    <p class="text-muted">Designed for minimal maintenance requirements and easy servicing.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Custom Solutions -->
<section class="section-padding bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">Need Custom Products?</h2>
                <p class="lead mb-4">We specialize in creating custom products tailored to your specific requirements and applications.</p>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-drafting-compass me-3 fs-4"></i>
                            <span>Custom Design & Engineering</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-industry me-3 fs-4"></i>
                            <span>In-house Manufacturing</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-clipboard-check me-3 fs-4"></i>
                            <span>Quality Control Testing</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-shipping-fast me-3 fs-4"></i>
                            <span>Timely Delivery</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <a href="{{ route('contact') }}" class="btn btn-light btn-lg">
                    <i class="fas fa-comments me-2"></i>Discuss Requirements
                </a>
            </div>
        </div>
    </div>
</section>
@endsection