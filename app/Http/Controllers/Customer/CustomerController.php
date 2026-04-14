<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function dashboard()
{
    $user = Auth::user();

   
    $stats = [
        'total_orders' => \App\Models\Order::where('user_id', $user->id)->count(),
        'delivered'    => \App\Models\Order::where('user_id', $user->id)->where('status', 'delivered')->count(),
        'processing'   => \App\Models\Order::where('user_id', $user->id)->where('status', 'processing')->count(),
        'wishlist'     => 0, 
    ];

    
    $recentOrders = \App\Models\Order::where('user_id', $user->id)
                    ->latest()
                    ->take(5)
                    ->get();

    
    $recommendedProducts = \App\Models\Product::latest()->take(4)->get();

    return view('customer.dashboard', compact('stats', 'recentOrders', 'recommendedProducts'));
}

public function showOrder($id)
{
    // بنجيب الأوردر مع المنتج عشان نعرض اسمه
    $order = \App\Models\Order::with('product')->findOrFail($id);
    
    // بنرجعه كـ JSON للـ Fetch
    return response()->json($order);
}

public function orders(Request $request)
{
    $status = $request->query('status'); // بنشوف لو العميل داس على فلتر معين
    $user = Auth::user();

    $orders = \App\Models\Order::where('user_id', $user->id)
        ->when($status, function ($query, $status) {
            return $query->where('status', $status);
        })
        ->with('product') // عشان نجيب اسم المنتج وصورته
        ->latest()
        ->get();

    return view('customer.orders', compact('orders'));
}

public function products(Request $request)
{
    $category = $request->query('category');

    $products = \App\Models\Product::when($category, function ($query, $category) {
            return $query->where('category', $category);
        })
        ->where('stock_quantity', '>', 0) 
        ->latest()
        ->paginate(4); 

    return view('customer.products', compact('products'));
}

public function store(Request $request)
    {
        
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

       
        if ($product->stock_quantity < $request->quantity) {
            return back()->with('error', 'Sorry, this quantity is not available.');
        }

        
        Order::create([
            'user_id' => Auth::id(), 
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'total_price' => $product->price * $request->quantity,
            'status' => 'processing', // الحالة الافتراضية
        ]);

        
        $product->decrement('stock_quantity', $request->quantity);

        return back()->with('success', 'Product added to your orders successfully!');
    }
}
