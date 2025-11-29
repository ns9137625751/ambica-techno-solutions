@extends('layouts.app')

@section('title', 'Contact Us - Ambica Techno Solutions')
@section('meta_description', 'Get in touch with Ambica Techno Solutions for your manufacturing and engineering needs. Request quotes and consultations.')

@section('content')
<!-- Page Header -->
<section class="hero-section text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-4">Contact Us</h1>
                <p class="lead">Get in touch for quotes, consultations, and project discussions</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="card border-0 shadow">
                    <div class="card-body p-5">
                        <h3 class="fw-bold text-primary mb-4">Send Us a Message</h3>
                        
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        
                        <form action="{{ route('contact.submit') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" name="phone" value="{{ old('phone') }}" required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="service" class="form-label">Service Required *</label>
                                    <select class="form-select @error('service') is-invalid @enderror" 
                                            id="service" name="service" required>
                                        <option value="">Select a Service</option>
                                        <option value="laser-cutting" {{ old('service') == 'laser-cutting' ? 'selected' : '' }}>Laser Cutting</option>
                                        <option value="fabrication" {{ old('service') == 'fabrication' ? 'selected' : '' }}>Fabrication</option>
                                        <option value="banding" {{ old('service') == 'banding' ? 'selected' : '' }}>Banding</option>
                                        <option value="machinery-development" {{ old('service') == 'machinery-development' ? 'selected' : '' }}>Machinery Development</option>
                                        <option value="garbage-machines" {{ old('service') == 'garbage-machines' ? 'selected' : '' }}>Garbage Machine Manufacturing</option>
                                        <option value="elevator-parts" {{ old('service') == 'elevator-parts' ? 'selected' : '' }}>Elevator Parts Manufacturing</option>
                                        <option value="camera-service" {{ old('service') == 'camera-service' ? 'selected' : '' }}>Camera Sales & Service</option>
                                        <option value="industrial-racks" {{ old('service') == 'industrial-racks' ? 'selected' : '' }}>Industrial Racks</option>
                                        <option value="other" {{ old('service') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('service')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="message" class="form-label">Project Details *</label>
                                    <textarea class="form-control @error('message') is-invalid @enderror" 
                                              id="message" name="message" rows="5" 
                                              placeholder="Please describe your project requirements, specifications, timeline, and any other relevant details..." required>{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-paper-plane me-2"></i>Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Contact Information -->
            <div class="col-lg-4">
                <div class="contact-info">
                    <h3 class="fw-bold text-primary mb-4">Get in Touch</h3>
                    
                    <div class="contact-item mb-4">
                        <div class="d-flex align-items-start">
                            <div class="contact-icon me-3">
                                <i class="fas fa-map-marker-alt text-primary fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Our Location</h6>
                                <p class="text-muted mb-0">
                                    Your Business Address<br>
                                    City, State - PIN Code<br>
                                    India
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-item mb-4">
                        <div class="d-flex align-items-start">
                            <div class="contact-icon me-3">
                                <i class="fas fa-phone text-primary fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Phone Numbers</h6>
                                <p class="text-muted mb-0">
                                    +91 XXXXX XXXXX<br>
                                    +91 XXXXX XXXXX
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-item mb-4">
                        <div class="d-flex align-items-start">
                            <div class="contact-icon me-3">
                                <i class="fas fa-envelope text-primary fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Email Address</h6>
                                <p class="text-muted mb-0">
                                    info@ambicatechno.com<br>
                                    sales@ambicatechno.com
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-item mb-4">
                        <div class="d-flex align-items-start">
                            <div class="contact-icon me-3">
                                <i class="fas fa-clock text-primary fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Business Hours</h6>
                                <p class="text-muted mb-0">
                                    Monday - Saturday: 9:00 AM - 6:00 PM<br>
                                    Sunday: Closed
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Contact Card -->
                <div class="card bg-primary text-white mt-4">
                    <div class="card-body text-center p-4">
                        <h5 class="fw-bold mb-3">Need Immediate Assistance?</h5>
                        <p class="mb-3">Call us directly for urgent inquiries</p>
                        <a href="tel:+91XXXXXXXXX" class="btn btn-light btn-lg">
                            <i class="fas fa-phone me-2"></i>Call Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section (Placeholder) -->
<section class="bg-light py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-primary">Find Us Here</h3>
            <p class="text-muted">Visit our facility for direct consultation</p>
        </div>
        
        <!-- Google Maps Embed -->
        <div class="map-container rounded overflow-hidden" style="height: 400px;">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3490.082075437901!2d72.5437908!3d23.0326715!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e8521db921fad%3A0x8f192b2f852e333c!2siHub%20Gujarat!5e1!3m2!1sen!2sin!4v1764154733735!5m2!1sen!2sin" 
                width="100%" 
                height="400" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>
@endsection