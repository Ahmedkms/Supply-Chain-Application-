<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class ReportController extends Controller
{

public function index()
{
    // 1. حساب إجمالي الإيرادات من جدول الطلبات
    $totalRevenue = Order::sum('total_price'); 

    // 2. حساب عدد الطلبات الكلي
    $totalOrders = Order::count();

    // متوسط قيمة الطلب
    $avgOrder = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

    // 3. أجيب أكتر 3 منتجات اتباعوا (بناءً على كمية الطلب)
    $topProducts = Product::orderBy('sold_count', 'desc')->take(5)->get();
    $lowStockProducts = Product::where('stock_quantity', '<', 100)->get();

    // 4. أبعت الداتا دي للـ View
    return view('admin.reports', compact('totalRevenue', 'totalOrders', 'avgOrder', 'topProducts', 'lowStockProducts'));
}
}
