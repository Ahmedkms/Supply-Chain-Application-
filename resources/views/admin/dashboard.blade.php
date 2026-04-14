<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | SCM System</title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-warning">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-truck"></i> SCM System (Admin)
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.users.index') }}">
                            <i class="fas fa-users"></i> Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.reports') }}">
                            <i class="fas fa-chart-bar"></i> Reports
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> Admin
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user-circle"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog"></i> Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); this.closest('form').submit();">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </a>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <h2 class="fw-bold mb-4">Admin Dashboard</h2>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="fas fa-users"></i></div>
                        <div class="ms-3">
                            <div class="stat-value">{{ $totalUsers }}</div>
                            <div class="stat-label">Total Users</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="fas fa-box"></i></div>
                        <div class="ms-3">
                            <div class="stat-value">{{ $totalProducts }}</div>
                            <div class="stat-label">Total Products</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-info bg-opacity-10 text-info"><i class="fas fa-shopping-cart"></i></div>
                        <div class="ms-3">
                            <div class="stat-value">{{ number_format($totalOrders) }}</div>
                            <div class="stat-label">Total Orders</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="fas fa-dollar-sign"></i></div>
                        <div class="ms-3">
                            <div class="stat-value">${{ number_format($totalRevenue) }}</div>
                            <div class="stat-label">Total Revenue</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card dashboard-card">
                    <div class="card-header bg-white"><h5 class="fw-bold mb-0">Orders by Status</h5></div>
                    <div class="card-body">
                        @php 
                            $pCount = \App\Models\Order::where('status', 'pending')->count();
                            $sCount = \App\Models\Order::where('status', 'shipped')->count();
                            $total = $totalOrders > 0 ? $totalOrders : 1;
                        @endphp
                        <div class="progress mb-3" style="height: 25px;">
                            <div class="progress-bar bg-warning" style="width: {{ ($pCount/$total)*100 }}%">Pending</div>
                            <div class="progress-bar bg-info" style="width: {{ ($sCount/$total)*100 }}%">Shipped</div>
                        </div>
                        <div class="row text-center mt-4">
                            <div class="col-6"><span class="badge bg-warning">{{ $pCount }} Pending</span></div>
                            <div class="col-6"><span class="badge bg-info">{{ $sCount }} Shipped</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card dashboard-card">
                    <div class="card-header bg-white"><h5 class="fw-bold mb-0">Monthly Revenue</h5></div>
                    <div class="card-body">
                        <div class="row align-items-end" style="height: 200px;">
                            <div class="col text-center"><div class="bg-primary" style="height: 120px; width: 30px; margin: 0 auto;"></div><span>Jan</span></div>
                            <div class="col text-center"><div class="bg-primary" style="height: 150px; width: 30px; margin: 0 auto;"></div><span>Feb</span></div>
                            <div class="col text-center"><div class="bg-primary" style="height: 180px; width: 30px; margin: 0 auto;"></div><span>Mar</span></div>
                            <div class="col text-center"><div class="bg-primary" style="height: 140px; width: 30px; margin: 0 auto;"></div><span>Apr</span></div>
                            <div class="col text-center"><div class="bg-primary" style="height: 200px; width: 30px; margin: 0 auto;"></div><span>May</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card dashboard-card">
                    <div class="card-header bg-white"><h5 class="fw-bold mb-0">Recent Activities</h5></div>
                    <div class="card-body">
                        <div class="list-group">
                            @foreach($allActivities as $activity)
                                <div class="list-group-item">
                                    @if($activity instanceof \App\Models\Order)
                                        <i class="fas {{ $activity->status == 'shipped' ? 'fa-truck text-info' : 'fa-shopping-cart text-primary' }} me-2"></i>
                                        Order <strong>#ORD-{{ $activity->id }}</strong> is {{ $activity->status }}
                                    @elseif($activity instanceof \App\Models\User)
                                        <i class="fas fa-user-plus text-success me-2"></i>
                                        New user registered: {{ $activity->name }}
                                    @elseif($activity instanceof \App\Models\Product)
                                        <i class="fas fa-box text-warning me-2"></i>
                                        Low stock alert: {{ $activity->name }} ({{ $activity->stock_quantity }} left)
                                    @endif
                                    <small class="text-muted float-end">{{ ($activity->updated_at ?? $activity->created_at)->diffForHumans() }}</small>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>