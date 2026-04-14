<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | SCM System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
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
                        <a class="nav-link" href="{{ route('customer.dashboard') }}">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('customer.products') }}">
                            <i class="fas fa-box"></i> Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('customer.orders') }}">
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
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger border-0 bg-transparent">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <div class="row mb-4">
            <div class="col-md-8">
                <h2 class="fw-bold">My Orders</h2>
                <p class="text-muted">Track and manage your orders</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('customer.products') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> New Order
                </a>
            </div>
        </div>

        <ul class="nav nav-tabs mb-4" id="orderTabs">
            <li class="nav-item">
                <a class="nav-link {{ !request('status') ? 'active' : '' }}" href="{{ route('customer.orders') }}">All Orders</a>
            </li>
            @foreach(['processing', 'shipped', 'delivered', 'cancelled'] as $status)
            <li class="nav-item">
                <a class="nav-link {{ request('status') == $status ? 'active' : '' }}" 
                   href="{{ route('customer.orders', ['status' => $status]) }}">
                   {{ ucfirst($status) }}
                </a>
            </li>
            @endforeach
        </ul>

        <div class="row">
            <div class="col-12">
                @forelse($orders as $order)
                    <div class="card dashboard-card mb-3 shadow-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center">
    <img src="{{ $order->product && $order->product->image_url ? (str_starts_with($order->product->image_url, 'http') ? $order->product->image_url : asset('storage/' . $order->product->image_url)) : 'https://via.placeholder.com/100x100?text=No+Image' }}" 
         class="img-fluid rounded" 
         alt="{{ $order->product->name ?? 'Product' }}" 
         style="max-height: 80px; width: 80px; object-fit: cover;">
</div>
                                <div class="col-md-3">
                                    <h6 class="fw-bold mb-1">{{ $order->product->name }}</h6>
                                    <p class="text-muted small mb-0">Order #ORD-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</p>
                                    <p class="text-muted small">Placed on: {{ $order->created_at->format('M d, Y') }}</p>
                                </div>
                                <div class="col-md-2">
                                    <p class="mb-0 fw-bold">${{ number_format($order->total_price, 2) }}</p>
                                    <p class="text-muted small">Quantity: {{ $order->quantity }}</p>
                                </div>
                                <div class="col-md-2">
                                    <span class="status-badge status-{{ $order->status }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                                <div class="col-md-3 text-md-end">
                                    <button class="btn btn-sm btn-outline-primary me-2 view-order-btn" data-id="{{ $order->id }}">
                                        <i class="fas fa-eye"></i> Track
                                    </button>
                                    
                                    @if($order->status == 'delivered')
                                        <button class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-star"></i> Review
                                        </button>
                                    @elseif($order->status == 'pending' || $order->status == 'processing')
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-times"></i> Cancel
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card p-5 text-center shadow-sm">
                        <div class="card-body">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <h4>No orders found</h4>
                            <p class="text-muted">You haven't placed any orders in this category yet.</p>
                            <a href="{{ route('customer.products') }}" class="btn btn-primary mt-2">Start Shopping</a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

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