<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Box;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Show login form
     */
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'بيانات الدخول غير صحيحة.',
        ])->onlyInput('email');
    }

    /**
     * Show admin dashboard
     */
    public function index()
    {
        $stats = [
            'total_orders'             => Order::count(),
            'pending_orders'           => Order::where('status', 'pending')->count(),
            'completed_orders'         => Order::where('status', 'completed')->count(),
            'total_revenue'            => Order::where('status', 'completed')->sum('total_amount'),
            'total_products'           => Product::count(),
            'active_products'          => Product::where('is_active', true)->count(),
            'total_boxes'              => Box::count(),
            'active_boxes'             => Box::where('is_active', true)->count(),
            'total_customers'          => User::count(),
            'new_customers_this_month' => User::whereMonth('created_at', now()->month)->count(),
        ];

        // Recent orders
        $recentOrders = Order::with(['user', 'deliveryZone'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Top selling products
        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'completed')
            ->select(
                'products.id',
                'products.name_ar',
                'products.name_en',
                'products.image',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.total_price) as total_revenue')
            )
            ->groupBy('products.id', 'products.name_ar', 'products.name_en', 'products.image')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        // Revenue by month (last 6 months)
        $revenueByMonth = Order::where('status', 'completed')
            ->where('created_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'topProducts', 'revenueByMonth'));
    }

    /**
     * Get dashboard stats via AJAX
     */
    public function getStats()
    {
        $stats = [
            'total_orders'             => Order::count(),
            'pending_orders'           => Order::where('status', 'pending')->count(),
            'completed_orders'         => Order::where('status', 'completed')->count(),
            'total_revenue'            => Order::where('status', 'completed')->sum('total_amount'),
            'total_products'           => Product::count(),
            'active_products'          => Product::where('is_active', true)->count(),
            'total_boxes'              => Box::count(),
            'active_boxes'             => Box::where('is_active', true)->count(),
            'total_customers'          => User::count(),
            'new_customers_this_month' => User::whereMonth('created_at', now()->month)->count(),
        ];

        return response()->json([
            'success' => true,
            'data'    => $stats,
        ]);
    }

    /**
     * Show admin profile
     */
    public function profile()
    {
        $user = auth('admin')->user();
        return view('admin.profile', compact('user'));
    }

    /**
     * Update admin profile
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . auth('admin')->id(),
            'phone' => 'nullable|string|max:20',
        ]);

        $user = auth('admin')->user();
        $user->update($request->only(['name', 'email', 'phone']));

        return redirect()->route('admin.profile')->with('success', 'تم تحديث الملف الشخصي بنجاح');
    }

    /**
     * Logout admin
     */
    public function logout(Request $request)
    {
        auth('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'تم تسجيل الخروج بنجاح');
    }
}
