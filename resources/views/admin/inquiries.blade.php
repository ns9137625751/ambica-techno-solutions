<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Inquiries - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-light">
    <!-- Header -->
    <nav class="navbar navbar-dark bg-primary">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm me-3">
                    <i class="fas fa-arrow-left me-1"></i>Dashboard
                </a>
                <span class="navbar-brand mb-0">
                    <i class="fas fa-envelope me-2"></i>Contact Inquiries
                </span>
            </div>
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
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-envelope me-2"></i>
                            @if(isset($status))
                                {{ ucfirst(str_replace('_', ' ', $status)) }} Inquiries
                            @else
                                All Contact Inquiries
                            @endif
                        </h5>
                        <span class="badge bg-primary">{{ $inquiries->total() }} Total</span>
                    </div>
                    <div class="card-body">
                        @if ($inquiries->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Service</th>
                                            <th>Message</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($inquiries as $inquiry)
                                            <tr>
                                                <td>{{ $inquiry->created_at->format('M d, Y H:i') }}</td>
                                                <td>{{ $inquiry->name }}</td>
                                                <td>
                                                    <a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a>
                                                </td>
                                                <td>
                                                    <a href="tel:{{ $inquiry->phone }}">{{ $inquiry->phone }}</a>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge bg-info">{{ ucwords(str_replace('-', ' ', $inquiry->service)) }}</span>
                                                </td>
                                                <td>
                                                    <div style="max-width: 200px;">
                                                        {{ Str::limit($inquiry->message, 50) }}
                                                        @if (strlen($inquiry->message) > 50)
                                                            <button class="btn btn-sm btn-link p-0"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#messageModal{{ $inquiry->id }}">
                                                                Read More
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span
                                                            class="badge bg-{{ $inquiry->status == 'new' ? 'warning' : ($inquiry->status == 'in_progress' ? 'primary' : 'success') }}">
                                                            {{ ucfirst(str_replace('_', ' ', $inquiry->status)) }}
                                                        </span>
                                                        <div class="d-flex gap-1">
                                                            <form method="POST"
                                                                action="{{ route('admin.inquiries.status', $inquiry->id) }}"
                                                                class="d-inline">
                                                                @csrf
                                                                <input type="hidden" name="status"
                                                                    value="{{ $inquiry->status == 'new' ? 'in_progress' : 'new' }}">
                                                                <button type="submit"
                                                                    class="btn btn-sm {{ $inquiry->status == 'new' ? 'btn-success' : 'btn-warning' }}"
                                                                    title="{{ $inquiry->status == 'new' ? 'Mark as In Progress' : 'Mark as New' }}">
                                                                    <i
                                                                        class="fas fa-{{ $inquiry->status == 'new' ? 'play' : 'undo' }}"></i>
                                                                </button>
                                                            </form>
                                                            <form method="POST"
                                                                action="{{ route('admin.inquiries.status', $inquiry->id) }}"
                                                                class="d-inline">
                                                                @csrf
                                                                <input type="hidden" name="status" value="completed">
                                                                <button type="submit" class="btn btn-sm btn-success"
                                                                    title="Mark as Completed"
                                                                    {{ $inquiry->status == 'completed' ? 'disabled' : '' }}>
                                                                    <i class="fas fa-check"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- Message Modal -->
                                            @if (strlen($inquiry->message) > 50)
                                                <div class="modal fade" id="messageModal{{ $inquiry->id }}"
                                                    tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Message from
                                                                    {{ $inquiry->name }}</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p><strong>Service:</strong>
                                                                    {{ ucwords(str_replace('-', ' ', $inquiry->service)) }}
                                                                </p>
                                                                <p><strong>Message:</strong></p>
                                                                <p>{{ $inquiry->message }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-center">
                                {{ $inquiries->links() }}
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-inbox display-1 text-muted mb-3"></i>
                                <h5 class="text-muted">No inquiries yet</h5>
                                <p class="text-muted">Contact form submissions will appear here.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
