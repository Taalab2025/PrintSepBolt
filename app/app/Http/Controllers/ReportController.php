<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Order;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Service;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display the reports dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Get summary statistics
        $totalUsers = User::count();
        $totalVendors = Vendor::count();
        $totalServices = Service::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status_id', 4)->sum('total_price'); // Completed orders
        
        // Get monthly orders data for chart
        $monthlyOrders = Order::select(
                DB::raw('MONTH(created_at) as month'), 
                DB::raw('YEAR(created_at) as year'),
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(total_price) as total_revenue')
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();
        
        // Get top categories
        $topCategories = Category::withCount('services')
            ->orderBy('services_count', 'desc')
            ->limit(5)
            ->get();
        
        // Get top vendors
        $topVendors = Vendor::withCount('services')
            ->withCount('orders')
            ->orderBy('orders_count', 'desc')
            ->limit(5)
            ->get();
        
        return view('admin.reports.index', compact(
            'totalUsers', 
            'totalVendors', 
            'totalServices', 
            'totalOrders', 
            'totalRevenue',
            'monthlyOrders',
            'topCategories',
            'topVendors'
        ));
    }
    
    /**
     * Generate sales report.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function salesReport(Request $request)
    {
        $startDate = $request->start_date ?? now()->subMonths(1)->format('Y-m-d');
        $endDate = $request->end_date ?? now()->format('Y-m-d');
        
        $query = Order::whereBetween('created_at', [$startDate, $endDate]);
        
        // Apply vendor filter
        if ($request->has('vendor') && !empty($request->vendor)) {
            $query->where('vendor_id', $request->vendor);
        }
        
        // Apply status filter
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status_id', $request->status);
        }
        
        $orders = $query->with(['user', 'vendor', 'status'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        $totalRevenue = $orders->sum('total_price');
        $completedRevenue = $orders->where('status_id', 4)->sum('total_price');
        $averageOrderValue = $orders->count() > 0 ? $totalRevenue / $orders->count() : 0;
        
        $vendors = Vendor::all();
        $statuses = \App\Models\OrderStatus::all();
        
        return view('admin.reports.sales', compact(
            'orders', 
            'vendors', 
            'statuses', 
            'startDate', 
            'endDate', 
            'totalRevenue', 
            'completedRevenue', 
            'averageOrderValue'
        ));
    }
    
    /**
     * Generate vendor performance report.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function vendorReport(Request $request)
    {
        $startDate = $request->start_date ?? now()->subMonths(3)->format('Y-m-d');
        $endDate = $request->end_date ?? now()->format('Y-m-d');
        
        $vendors = Vendor::withCount(['services', 'orders' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->withSum(['orders as revenue' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }], 'total_price')
            ->orderBy('orders_count', 'desc')
            ->get();
        
        return view('admin.reports.vendors', compact('vendors', 'startDate', 'endDate'));
    }
    
    /**
     * Generate customer activity report.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function customerReport(Request $request)
    {
        $startDate = $request->start_date ?? now()->subMonths(3)->format('Y-m-d');
        $endDate = $request->end_date ?? now()->format('Y-m-d');
        
        $customers = User::whereHas('roles', function($query) {
                $query->where('name', 'customer');
            })
            ->withCount(['orders' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->withSum(['orders as spent' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }], 'total_price')
            ->orderBy('orders_count', 'desc')
            ->get();
        
        return view('admin.reports.customers', compact('customers', 'startDate', 'endDate'));
    }
    
    /**
     * Generate service popularity report.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function serviceReport(Request $request)
    {
        $startDate = $request->start_date ?? now()->subMonths(3)->format('Y-m-d');
        $endDate = $request->end_date ?? now()->format('Y-m-d');
        
        $categoryId = $request->category ?? null;
        
        $query = Service::withCount(['orderItems' => function($query) use ($startDate, $endDate) {
                $query->whereHas('order', function($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                });
            }])
            ->with('category', 'vendor')
            ->orderBy('order_items_count', 'desc');
        
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }
        
        $services = $query->get();
        $categories = Category::all();
        
        return view('admin.reports.services', compact('services', 'categories', 'startDate', 'endDate', 'categoryId'));
    }
    
    /**
     * Export report data to CSV.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function exportCsv(Request $request)
    {
        $reportType = $request->report_type;
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        
        $filename = $reportType . '_report_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($reportType, $startDate, $endDate, $request) {
            $file = fopen('php://output', 'w');
            
            switch ($reportType) {
                case 'sales':
                    $this->exportSalesReport($file, $startDate, $endDate, $request);
                    break;
                case 'vendors':
                    $this->exportVendorReport($file, $startDate, $endDate);
                    break;
                case 'customers':
                    $this->exportCustomerReport($file, $startDate, $endDate);
                    break;
                case 'services':
                    $this->exportServiceReport($file, $startDate, $endDate, $request);
                    break;
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Export sales report data to CSV.
     *
     * @param  resource  $file
     * @param  string  $startDate
     * @param  string  $endDate
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    private function exportSalesReport($file, $startDate, $endDate, $request)
    {
        fputcsv($file, ['Order ID', 'Reference', 'Customer', 'Vendor', 'Total Price', 'Status', 'Date']);
        
        $query = Order::whereBetween('created_at', [$startDate, $endDate]);
        
        if ($request->has('vendor') && !empty($request->vendor)) {
            $query->where('vendor_id', $request->vendor);
        }
        
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status_id', $request->status);
        }
        
        $orders = $query->with(['user', 'vendor', 'status'])->get();
        
        foreach ($orders as $order) {
            fputcsv($file, [
                $order->id,
                $order->reference_number,
                $order->user ? $order->user->name : 'N/A',
                $order->vendor ? $order->vendor->company_name_en : 'N/A',
                $order->total_price,
                $order->status ? $order->status->name : 'N/A',
                $order->created_at->format('Y-m-d H:i:s')
            ]);
        }
    }
    
    /**
     * Export vendor report data to CSV.
     *
     * @param  resource  $file
     * @param  string  $startDate
     * @param  string  $endDate
     * @return void
     */
    private function exportVendorReport($file, $startDate, $endDate)
    {
        fputcsv($file, ['Vendor ID', 'Company Name', 'Services Count', 'Orders Count', 'Revenue']);
        
        $vendors = Vendor::withCount(['services', 'orders' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->withSum(['orders as revenue' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }], 'total_price')
            ->get();
        
        foreach ($vendors as $vendor) {
            fputcsv($file, [
                $vendor->id,
                $vendor->company_name_en,
                $vendor->services_count,
                $vendor->orders_count,
                $vendor->revenue ?? 0
            ]);
        }
    }
    
    /**
     * Export customer report data to CSV.
     *
     * @param  resource  $file
     * @param  string  $startDate
     * @param  string  $endDate
     * @return void
     */
    private function exportCustomerReport($file, $startDate, $endDate)
    {
        fputcsv($file, ['Customer ID', 'Name', 'Email', 'Orders Count', 'Total Spent']);
        
        $customers = User::whereHas('roles', function($query) {
                $query->where('name', 'customer');
            })
            ->withCount(['orders' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->withSum(['orders as spent' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }], 'total_price')
            ->get();
        
        foreach ($customers as $customer) {
            fputcsv($file, [
                $customer->id,
                $customer->name,
                $customer->email,
                $customer->orders_count,
                $customer->spent ?? 0
            ]);
        }
    }
    
    /**
     * Export service report data to CSV.
     *
     * @param  resource  $file
     * @param  string  $startDate
     * @param  string  $endDate
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    private function exportServiceReport($file, $startDate, $endDate, $request)
    {
        fputcsv($file, ['Service ID', 'Title', 'Category', 'Vendor', 'Base Price', 'Orders Count']);
        
        $query = Service::withCount(['orderItems' => function($query) use ($startDate, $endDate) {
                $query->whereHas('order', function($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                });
            }])
            ->with('category', 'vendor');
        
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category_id', $request->category);
        }
        
        $services = $query->get();
        
        foreach ($services as $service) {
            fputcsv($file, [
                $service->id,
                $service->title_en,
                $service->category ? $service->category->name_en : 'N/A',
                $service->vendor ? $service->vendor->company_name_en : 'N/A',
                $service->base_price,
                $service->order_items_count
            ]);
        }
    }
}
