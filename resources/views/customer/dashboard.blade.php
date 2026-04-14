<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard | SCM System</title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('customer.dashboard') }}">
                <i class="fas fa-truck"></i> SCM System
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('customer.dashboard') }}">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('customer.products') }}">
                            <i class="fas fa-box"></i> Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('customer.orders') }}">
                            <i class="fas fa-shopping-cart"></i> My Orders
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> {{ Auth::user()->name }}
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
                            </i></a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
     @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

    <!-- Main Content -->
    <div class="container my-4">
        <!-- Welcome Banner -->
        <div class="alert alert-info fade-in">
            <i class="fas fa-bell me-2"></i>
            Welcome back, {{ Auth::user()->name }}! Your dashboard is ready.
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <div class="ms-3">
                            <div class="stat-value">{{ $stats['total_orders'] }}</div>
                            <div class="stat-label">Total Orders</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-success bg-opacity-10 text-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="ms-3">
                            <div class="stat-value">{{ $stats['delivered'] }}</div>
                            <div class="stat-label">Delivered</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="ms-3">
                            <div class="stat-value">{{ $stats['processing'] }}</div>
                            <div class="stat-label">In Progress</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-info bg-opacity-10 text-info">
                            <i class="fas fa-heart"></i>
                        </div>
                        <div class="ms-3">
                           <div class="stat-value">{{ $stats['wishlist'] }}</div>
                            <div class="stat-label">Wishlist</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="row">
            <div class="col-12">
                <div class="card dashboard-card">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Recent Orders</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
    @forelse($recentOrders as $order)
    <tr>
        <td><span class="fw-bold">#ORD-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</span></td>
        <td>{{ $order->created_at->format('Y-m-d') }}</td>
        <td>${{ number_format($order->total_price, 2) }}</td>
        <td>
            <span class="status-badge status-{{ $order->status }}">
                {{ ucfirst($order->status) }}
            </span>
        </td>
        <td>
            <button class="btn btn-sm btn-outline-primary view-order-btn" data-id="{{ $order->id }}">
    <i class="fas fa-eye"></i> View
</button>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" class="text-center">No orders found yet.</td>
    </tr>
    @endforelse
</tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

       

        <!-- Recommended Products -->
        <div class="row mt-4">
            <div class="col-12">
                <h5 class="fw-bold mb-3">Recommended for You</h5>
            </div>
            @foreach($recommendedProducts as $product)
    <div class="col-md-3">
        <div class="card product-card">
            <img src="{{ $product->image_url ? asset('storage/' . $product->image_url) : 'https://placehold.co/300x200?text=No+Image' }}" 
     class="card-img-top product-image" 
     alt="{{ $product->name }}">
            <div class="card-body">
                <h6 class="fw-bold">{{ $product->name }}</h6>
                <p class="product-price">${{ number_format($product->price, 2) }}</p>
                <div class="d-grid gap-2">
    {{-- الفورم اللي بيبعت البيانات لـ الـ OrderController --}}
    <form action="{{ route('customer.orders.store') }}" method="POST">
        @csrf
        {{-- بتبعت الـ ID بتاع المنتج والكمية الافتراضية (1) --}}
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <input type="hidden" name="quantity" value="1">
        
        <button type="submit" class="btn btn-primary w-100 {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}">
            <i class="fas fa-cart-plus"></i> 
            {{ $product->stock_quantity <= 0 ? 'Out of Stock' : 'Add to Cart' }}
        </button>
    </form>
</div>
            </div>
        </div>
    </div>
    @endforeach
           
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-header">Order Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-content">
                <p>Loading...</p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
<script>
    document.querySelectorAll('.view-order-btn').forEach(button => {
        button.addEventListener('click', function() {
            const orderId = this.getAttribute('data-id');
            const modalBody = document.getElementById('modal-content');
            const myModal = new bootstrap.Modal(document.getElementById('orderModal'));

            myModal.show();

            // نطلب الداتا من السيرفر
            fetch(`/customer/orders/${orderId}`)
                .then(response => response.json())
                .then(order => {
                    modalBody.innerHTML = `
                        <p><strong>Order ID:</strong> #ORD-${order.id}</p>
                        <p><strong>Product:</strong> ${order.product.name}</p>
                        <p><strong>Quantity:</strong> ${order.quantity}</p>
                        <p><strong>Total Price:</strong> $${order.total_price}</p>
                        <p><strong>Status:</strong> <span class="badge bg-info">${order.status}</span></p>
                        <p><strong>Order Date:</strong> ${new Date(order.created_at).toLocaleDateString()}</p>
                    `;
                })
                .catch(error => {
                    modalBody.innerHTML = '<p class="text-danger">Error loading data.</p>';
                });
        });
    });
</script>