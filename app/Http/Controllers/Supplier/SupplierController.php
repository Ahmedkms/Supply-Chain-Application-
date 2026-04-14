<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SupplierController extends Controller
{
    public function dashboard()
    {
        $supplierId = Auth::id();

        // 1. إحصائيات الكروت
        $totalProducts = Product::where('user_id', $supplierId)->count();
        
        $pendingOrders = Order::whereHas('product', function($q) use ($supplierId) {
            $q->where('user_id', $supplierId);
        })->where('status', 'pending')->count();

        $completedOrders = Order::whereHas('product', function($q) use ($supplierId) {
            $q->where('user_id', $supplierId);
        })->where('status', 'delivered')->count();

        $lowStockCount = Product::where('user_id', $supplierId)
            ->where('stock_quantity', '<', 10)->count();

        // 2. جدول آخر الطلبات (آخر 5 طلبات للمورد ده)
        $recentOrders = Order::whereHas('product', function($q) use ($supplierId) {
            $q->where('user_id', $supplierId);
        })->with('product')->latest()->take(5)->get();

        // 3. تنبيهات نقص المخزون (أقل من 10 قطع)
        $lowStockProducts = Product::where('user_id', $supplierId)
            ->where('stock_quantity', '<', 10)->take(5)->get();

        return view('supplier.dashboard', compact(
            'totalProducts', 'pendingOrders', 'completedOrders', 
            'lowStockCount', 'recentOrders', 'lowStockProducts'
        ));
    }

    //product management

    public function manageProducts()
{
    // جلب منتجات المورد الحالي فقط
    $products = Product::where('user_id', Auth::id())->get();
    return view('supplier.manage-products', compact('products'));
}

 public function storeProduct(Request $request)
{
    
    $request->validate([
        'name' => 'required',
        'category' => 'required',
        'sku' => 'required|unique:products,sku',
        'price' => 'required|numeric',
        'stock_quantity' => 'required|integer',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
    ]);

    
    $path = null;
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('products_images', 'public');
    }

    
    Product::create([
        'user_id' => Auth::id(),
        'name' => $request->name,
        'category' => $request->category,
        'sku' => $request->sku,
        'price' => $request->price,
        'stock_quantity' => $request->stock_quantity,
        'image_url' => $path, // تخزين المسار
    ]);

    return redirect()->back()->with('success', 'Product Added!');
}

public function updateProduct(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'category' => 'required',
        'price' => 'required|numeric',
        'stock_quantity' => 'required|integer',
    ]);

    $data = $request->all();

    
    if ($request->hasFile('image')) {
        $data['image_url'] = $request->file('image')->store('products', 'public');
    }

    $product->update($data);

    return redirect()->back()->with('success', 'Product updated successfully!');
}

public function deleteProduct($id)
{
    
    $product = Product::findOrFail($id);

    
    if ($product->image_url) {
       
        if (Storage::disk('public')->exists($product->image_url)) {
            Storage::disk('public')->delete($product->image_url);
        }
    }

   
    $product->delete();

    return redirect()->back()->with('success', 'Product and its image deleted successfully!');
}

//incoming orders
public function incomingOrders()
{
    $supplierId = Auth::id();

    // جلب كل الطلبات المرتبطة بمنتجات هذا المورد فقط
    $orders = Order::whereHas('product', function($q) use ($supplierId) {
        $q->where('user_id', $supplierId);
    })->with(['product', 'user'])->latest()->get();

    return view('supplier.incoming-orders', compact('orders'));
}

public function updateOrderStatus(Request $request, $id)
{
    $order = Order::findOrFail($id);

    $request->validate([
        'status' => 'required|in:pending,processing,shipped,delivered'
    ]);

    $order->status = $request->status;
    $order->save();

    return response()->json([
        'success' => true,
        'counts' => [
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
        ]
    ]);
}
}
