<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Ambica Techno Solutions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body class="bg-light">
    <!-- Header -->
    <nav class="navbar navbar-dark bg-primary">
        <div class="container-fluid">
            <span class="navbar-brand">
                <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
            </span>
            <div class="d-flex">
                <span class="text-white me-3">Welcome, {{ Auth::user()->name ?? Auth::user()->email }}</span>
                <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4">Dashboard Overview</h2>
                
                <div class="row g-4 mb-4">
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('admin.inquiries') }}" class="text-decoration-none">
                            <div class="card bg-primary text-white h-100 card-hover">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title">Total Inquiries</h6>
                                            <h3 class="mb-0">{{ \App\Models\Inquiry::count() }}</h3>
                                        </div>
                                        <i class="fas fa-envelope display-6"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('admin.inquiries', ['status' => 'new']) }}" class="text-decoration-none">
                            <div class="card bg-success text-white h-100 card-hover">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title">New Inquiries</h6>
                                            <h3 class="mb-0">{{ \App\Models\Inquiry::where('status', 'new')->count() }}</h3>
                                        </div>
                                        <i class="fas fa-bell display-6"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('admin.inquiries', ['status' => 'in_progress']) }}" class="text-decoration-none">
                            <div class="card bg-warning text-white h-100 card-hover">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title">In Progress</h6>
                                            <h3 class="mb-0">{{ \App\Models\Inquiry::where('status', 'in_progress')->count() }}</h3>
                                        </div>
                                        <i class="fas fa-clock display-6"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('admin.inquiries', ['status' => 'completed']) }}" class="text-decoration-none">
                            <div class="card bg-info text-white h-100 card-hover">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title">Completed</h6>
                                            <h3 class="mb-0">{{ \App\Models\Inquiry::where('status', 'completed')->count() }}</h3>
                                        </div>
                                        <i class="fas fa-check display-6"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <a href="{{ route('admin.inquiries') }}" class="btn btn-primary w-100 py-3">
                                            <i class="fas fa-envelope display-6 d-block mb-2"></i>
                                            <h6 class="mb-0">Contact Inquiries</h6>
                                            <small>View all customer inquiries</small>
                                        </a>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-primary w-100 py-3">
                                            <i class="fas fa-globe display-6 d-block mb-2"></i>
                                            <h6 class="mb-0">View Website</h6>
                                            <small>Visit main website</small>
                                        </a>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <button class="btn btn-outline-secondary w-100 py-3" disabled>
                                            <i class="fas fa-cog display-6 d-block mb-2"></i>
                                            <h6 class="mb-0">Settings</h6>
                                            <small>Coming soon</small>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>