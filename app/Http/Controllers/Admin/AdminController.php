<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminController extends Controller
{
    // في AdminController.php

    public function index()
    {
        // الإحصائيات (نفسها مفيش تغيير)
        $data = [
            'totalUsers' => User::count(),
            'totalProducts' => Product::count(),
            'totalOrders' => Order::count(),
            'totalRevenue' => Order::sum('total_price'),

            // نجيب آخر سجلات من كل نوع كـ Objects كاملة
            'recentUsers' => User::latest()->take(5)->get(),
            'recentOrders' => Order::latest()->take(5)->get(),
            'lowStockProducts' => Product::where('stock_quantity', '<', 100)->take(5)->get(),
            // جلب الأوردرات التي تم شحنها مؤخراً (التحديث الأخير)
            'shippedOrders' => Order::where('status', 'shipped')
                ->orderBy('updated_at', 'desc')
                ->take(5)
                ->get(),
        ];

        // دمجهم في قائمة واحدة للنشاطات وترتيبهم حسب الوقت
        $allActivities = collect()
            ->concat($data['recentUsers'])
            ->concat($data['recentOrders'])
            ->concat($data['lowStockProducts'])
            ->concat($data['shippedOrders']) // ضفناهم هنا
            ->sortByDesc(function ($item) {
                // نستخدم updated_at للترتيب عشان التحديثات تظهر فوق
                return $item->updated_at ?? $item->created_at;
            })
            ->take(10);


        return view('admin.dashboard', array_merge($data, ['allActivities' => $allActivities]));
    }
    public function users(Request $request)
    {
        $query = User::query();

        // الفلترة بالدور
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // البحث
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            });
        }

        $users = $query->latest()->paginate(10)->appends($request->query());

        $totalCustomers = User::where('role', 'customer')->count();
        $totalSuppliers = User::where('role', 'supplier')->count();
        $totalAdmins    = User::where('role', 'admin')->count();

        return view('admin.user', compact('users', 'totalCustomers', 'totalSuppliers', 'totalAdmins'));
    }

    /**
     * دالة إضافة مستخدم جديد (الصح)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role'     => ['required', 'in:admin,customer,supplier'],
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'status'   => 'active', // افتراضياً يكون نشط
        ]);

        return back()->with('success', 'User created successfully!');
    }

    /**
     * تحديث بيانات مستخدم (Model Binding)
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:admin,customer,supplier',
        ]);

        $user->update($request->only(['name', 'email', 'role']));

        return back()->with('success', 'User updated successfully');
    }

    /**
     * تغيير حالة المستخدم (Model Binding)
     */
    public function toggleStatus(User $user)
    {
        $user->status = ($user->status == 'active') ? 'inactive' : 'active';
        $user->save();

        return back()->with('success', 'User status changed');
    }

    /**
     * حذف مستخدم (Model Binding)
     */
    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'User deleted successfully');
    }
}
