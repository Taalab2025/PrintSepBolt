<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function dashboard()
    {
        // Get summary statistics
        $totalUsers = User::count();
        $totalVendors = Vendor::count();
        $totalServices = Service::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status_id', 4)->sum('total_price'); // Completed orders
        
        // Get recent orders
        $recentOrders = Order::with(['user', 'vendor', 'status'])
            ->latest()
            ->limit(5)
            ->get();
        
        // Get pending vendors
        $pendingVendors = Vendor::where('status', 'pending')
            ->with('user')
            ->latest()
            ->limit(5)
            ->get();
        
        // Get monthly orders data for chart
        $monthlyOrders = Order::select(
                DB::raw('MONTH(created_at) as month'), 
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();
        
        // Format data for chart
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = $monthlyOrders[$i] ?? 0;
        }
        
        return view('pages.admin.dashboard', compact(
            'totalUsers', 
            'totalVendors', 
            'totalServices', 
            'totalOrders', 
            'totalRevenue',
            'recentOrders',
            'pendingVendors',
            'chartData'
        ));
    }
    
    /**
     * Display the users management page.
     *
     * @return \Illuminate\Http\Response
     */
    public function users()
    {
        $users = User::with('roles')->paginate(10);
        return view('pages.admin.users', compact('users'));
    }
    
    /**
     * Display the settings page.
     *
     * @return \Illuminate\Http\Response
     */
    public function settings()
    {
        return view('pages.admin.settings');
    }
    
    /**
     * Update the application settings.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateSettings(Request $request)
    {
        // Validate settings
        $request->validate([
            'site_name' => 'required|string|max:255',
            'site_email' => 'required|email|max:255',
            'site_phone' => 'required|string|max:20',
            'site_address' => 'required|string|max:255',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'currency' => 'required|string|max:10',
            'maintenance_mode' => 'boolean',
        ]);
        
        // Update settings
        foreach ($request->except('_token') as $key => $value) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value]
            );
        }
        
        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}
