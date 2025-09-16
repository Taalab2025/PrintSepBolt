@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-gray-100">
    <!-- Sidebar -->
    <div class="hidden md:flex md:flex-shrink-0">
        <div class="flex flex-col w-64">
            <div class="flex flex-col h-0 flex-1 bg-gray-800">
                <div class="flex-1 flex flex-col pt-5 pb-4 overflow-y-auto">
                    <div class="flex items-center flex-shrink-0 px-4">
                        <span class="text-white text-xl font-bold">PrintMarket Admin</span>
                    </div>
                    <nav class="mt-5 flex-1 px-2 space-y-1">
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-md">
                            <i class="fas fa-tachometer-alt mr-3 text-gray-400"></i>
                            Dashboard
                        </a>
                        <a href="{{ route('admin.users') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-md">
                            <i class="fas fa-users mr-3 text-gray-400"></i>
                            Users
                        </a>
                        <a href="{{ route('admin.vendors.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-md">
                            <i class="fas fa-store mr-3 text-gray-400"></i>
                            Vendors
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-md">
                            <i class="fas fa-th-large mr-3 text-gray-400"></i>
                            Categories
                        </a>
                        <a href="{{ route('admin.services.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-md">
                            <i class="fas fa-print mr-3 text-gray-400"></i>
                            Services
                        </a>
                        <a href="{{ route('admin.orders.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-md">
                            <i class="fas fa-shopping-cart mr-3 text-gray-400"></i>
                            Orders
                        </a>
                        <a href="{{ route('admin.subscriptions.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-md">
                            <i class="fas fa-credit-card mr-3 text-gray-400"></i>
                            Subscriptions
                        </a>
                        <a href="{{ route('admin.reviews.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-md">
                            <i class="fas fa-star mr-3 text-gray-400"></i>
                            Reviews
                        </a>
                        <a href="{{ route('admin.reports') }}" class="bg-gray-900 text-white group flex items-center px-2 py-2 text-sm font-medium rounded-md">
                            <i class="fas fa-chart-bar mr-3 text-gray-300"></i>
                            Reports
                        </a>
                        <a href="{{ route('admin.settings') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-md">
                            <i class="fas fa-cog mr-3 text-gray-400"></i>
                            Settings
                        </a>
                    </nav>
                </div>
                <div class="flex-shrink-0 flex bg-gray-700 p-4">
                    <div class="flex-shrink-0 w-full group block">
                        <div class="flex items-center">
                            <div>
                                @if(auth()->user()->profile_photo_path)
                                    <img class="h-8 w-8 rounded-full" src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" alt="{{ auth()->user()->name }}">
                                @else
                                    <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center text-gray-700">
                                        <i class="fas fa-user"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="text-xs font-medium text-gray-300 hover:text-white">
                                        Sign out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Mobile menu -->
    <div class="md:hidden fixed inset-0 flex z-40 lg:hidden" role="dialog" aria-modal="true" id="mobile-menu" style="display: none;">
        <div class="fixed inset-0 bg-gray-600 bg-opacity-75" aria-hidden="true"></div>
        <div class="relative flex-1 flex flex-col max-w-xs w-full bg-gray-800">
            <div class="absolute top-0 right-0 -mr-12 pt-2">
                <button type="button" class="ml-1 flex items-center justify-center h-10 w-10 rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white" id="close-mobile-menu">
                    <span class="sr-only">Close sidebar</span>
                    <i class="fas fa-times text-white"></i>
                </button>
            </div>
            <div class="flex-1 h-0 pt-5 pb-4 overflow-y-auto">
                <div class="flex-shrink-0 flex items-center px-4">
                    <span class="text-white text-xl font-bold">PrintMarket Admin</span>
                </div>
                <nav class="mt-5 px-2 space-y-1">
                    <!-- Same navigation items as sidebar but with mobile styling -->
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-md">
                        <i class="fas fa-tachometer-alt mr-3 text-gray-400"></i>
                        Dashboard
                    </a>
                    <!-- Other navigation items -->
                </nav>
            </div>
            <div class="flex-shrink-0 flex bg-gray-700 p-4">
                <div class="flex-shrink-0 w-full group block">
                    <div class="flex items-center">
                        <div>
                            @if(auth()->user()->profile_photo_path)
                                <img class="h-10 w-10 rounded-full" src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" alt="{{ auth()->user()->name }}">
                            @else
                                <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-700">
                                    <i class="fas fa-user"></i>
                                </div>
                            @endif
                        </div>
                        <div class="ml-3">
                            <p class="text-base font-medium text-white">{{ auth()->user()->name }}</p>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-sm font-medium text-gray-300 hover:text-white">
                                    Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main content -->
    <div class="flex flex-col w-0 flex-1 overflow-hidden">
        <div class="md:hidden pl-1 pt-1 sm:pl-3 sm:pt-3">
            <button type="button" class="-ml-0.5 -mt-0.5 h-12 w-12 inline-flex items-center justify-center rounded-md text-gray-500 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500" id="open-mobile-menu">
                <span class="sr-only">Open sidebar</span>
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>
        
        <main class="flex-1 relative z-0 overflow-y-auto focus:outline-none">
            <div class="py-6">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
                    <h1 class="text-2xl font-semibold text-gray-900">Reports</h1>
                </div>
                <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
                    <div class="py-4">
                        <!-- Reports content -->
                        @if(session('success'))
                          <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                            {{ session('success') }}
                          </div>
                        @endif

                        @if(session('error'))
                          <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
                            {{ session('error') }}
                          </div>
                        @endif

                        <!-- Report Types -->
                        <div class="mb-8 grid grid-cols-1 md:grid-cols-4 gap-4">
                            <a href="{{ route('admin.reports.sales') }}" class="bg-white overflow-hidden shadow rounded-lg p-6 hover:bg-blue-50 transition-colors duration-200">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                        <i class="fas fa-chart-line text-white text-xl"></i>
                                    </div>
                                    <div class="ml-5">
                                        <h3 class="text-lg font-medium text-gray-900">Sales Report</h3>
                                        <p class="text-sm text-gray-500">View sales data and trends</p>
                                    </div>
                                </div>
                            </a>
                            
                            <a href="{{ route('admin.reports.vendors') }}" class="bg-white overflow-hidden shadow rounded-lg p-6 hover:bg-green-50 transition-colors duration-200">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                        <i class="fas fa-store text-white text-xl"></i>
                                    </div>
                                    <div class="ml-5">
                                        <h3 class="text-lg font-medium text-gray-900">Vendor Report</h3>
                                        <p class="text-sm text-gray-500">Analyze vendor performance</p>
                                    </div>
                                </div>
                            </a>
                            
                            <a href="{{ route('admin.reports.customers') }}" class="bg-white overflow-hidden shadow rounded-lg p-6 hover:bg-purple-50 transition-colors duration-200">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                                        <i class="fas fa-users text-white text-xl"></i>
                                    </div>
                                    <div class="ml-5">
                                        <h3 class="text-lg font-medium text-gray-900">Customer Report</h3>
                                        <p class="text-sm text-gray-500">View customer activity data</p>
                                    </div>
                                </div>
                            </a>
                            
                            <a href="{{ route('admin.reports.services') }}" class="bg-white overflow-hidden shadow rounded-lg p-6 hover:bg-yellow-50 transition-colors duration-200">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                                        <i class="fas fa-print text-white text-xl"></i>
                                    </div>
                                    <div class="ml-5">
                                        <h3 class="text-lg font-medium text-gray-900">Service Report</h3>
                                        <p class="text-sm text-gray-500">Analyze service popularity</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Sales Overview -->
                        <div class="mb-8">
                            <h2 class="text-lg font-medium text-gray-900 mb-4">Sales Overview</h2>
                            <div class="bg-white shadow rounded-lg p-6">
                                <div class="mb-4">
                                    <form action="{{ route('admin.reports') }}" method="GET" class="flex items-center space-x-2">
                                        <select name="period" class="border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                            <option value="week" {{ request('period') == 'week' ? 'selected' : '' }}>Last 7 days</option>
                                            <option value="month" {{ request('period') == 'month' ? 'selected' : '' }}>Last 30 days</option>
                                            <option value="quarter" {{ request('period') == 'quarter' ? 'selected' : '' }}>Last 90 days</option>
                                            <option value="year" {{ request('period') == 'year' ? 'selected' : '' }}>Last 365 days</option>
                                        </select>
                                        <button type="submit" class="bg-blue-600 py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            Update
                                        </button>
                                    </form>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                                    <div class="bg-blue-50 rounded-lg p-4">
                                        <h3 class="text-sm font-medium text-blue-800">Total Sales</h3>
                                        <p class="text-2xl font-bold text-blue-900">{{ number_format($totalSales, 2) }} EGP</p>
                                        <p class="text-sm text-blue-700">
                                            @if($salesGrowth > 0)
                                                <span class="text-green-600"><i class="fas fa-arrow-up mr-1"></i> {{ number_format($salesGrowth, 1) }}%</span>
                                            @elseif($salesGrowth < 0)
                                                <span class="text-red-600"><i class="fas fa-arrow-down mr-1"></i> {{ number_format(abs($salesGrowth), 1) }}%</span>
                                            @else
                                                <span class="text-gray-600"><i class="fas fa-minus mr-1"></i> 0%</span>
                                            @endif
                                            vs previous period
                                        </p>
                                    </div>
                                    
                                    <div class="bg-green-50 rounded-lg p-4">
                                        <h3 class="text-sm font-medium text-green-800">Total Orders</h3>
                                        <p class="text-2xl font-bold text-green-900">{{ $totalOrders }}</p>
                                        <p class="text-sm text-green-700">
                                            @if($ordersGrowth > 0)
                                                <span class="text-green-600"><i class="fas fa-arrow-up mr-1"></i> {{ number_format($ordersGrowth, 1) }}%</span>
                                            @elseif($ordersGrowth < 0)
                                                <span class="text-red-600"><i class="fas fa-arrow-down mr-1"></i> {{ number_format(abs($ordersGrowth), 1) }}%</span>
                                            @else
                                                <span class="text-gray-600"><i class="fas fa-minus mr-1"></i> 0%</span>
                                            @endif
                                            vs previous period
                                        </p>
                                    </div>
                                    
                                    <div class="bg-purple-50 rounded-lg p-4">
                                        <h3 class="text-sm font-medium text-purple-800">Average Order Value</h3>
                                        <p class="text-2xl font-bold text-purple-900">{{ number_format($averageOrderValue, 2) }} EGP</p>
                                        <p class="text-sm text-purple-700">
                                            @if($aovGrowth > 0)
                                                <span class="text-green-600"><i class="fas fa-arrow-up mr-1"></i> {{ number_format($aovGrowth, 1) }}%</span>
                                            @elseif($aovGrowth < 0)
                                                <span class="text-red-600"><i class="fas fa-arrow-down mr-1"></i> {{ number_format(abs($aovGrowth), 1) }}%</span>
                                            @else
                                                <span class="text-gray-600"><i class="fas fa-minus mr-1"></i> 0%</span>
                                            @endif
                                            vs previous period
                                        </p>
                                    </div>
                                    
                                    <div class="bg-yellow-50 rounded-lg p-4">
                                        <h3 class="text-sm font-medium text-yellow-800">Active Vendors</h3>
                                        <p class="text-2xl font-bold text-yellow-900">{{ $activeVendors }}</p>
                                        <p class="text-sm text-yellow-700">
                                            @if($vendorsGrowth > 0)
                                                <span class="text-green-600"><i class="fas fa-arrow-up mr-1"></i> {{ number_format($vendorsGrowth, 1) }}%</span>
                                            @elseif($vendorsGrowth < 0)
                                                <span class="text-red-600"><i class="fas fa-arrow-down mr-1"></i> {{ number_format(abs($vendorsGrowth), 1) }}%</span>
                                            @else
                                                <span class="text-gray-600"><i class="fas fa-minus mr-1"></i> 0%</span>
                                            @endif
                                            vs previous period
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="h-80 w-full">
                                    <!-- Chart would be rendered here using JavaScript -->
                                    <div class="flex items-center justify-center h-full bg-gray-50 rounded-lg">
                                        <div class="text-center">
                                            <i class="fas fa-chart-line text-gray-400 text-4xl mb-2"></i>
                                            <p class="text-gray-500">Sales chart will be displayed here</p>
                                            <p class="text-sm text-gray-400">Using Chart.js or similar library</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Top Performers -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                            <!-- Top Vendors -->
                            <div>
                                <h2 class="text-lg font-medium text-gray-900 mb-4">Top Vendors</h2>
                                <div class="bg-white shadow rounded-lg overflow-hidden">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vendor</th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Orders</th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Revenue</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($topVendors as $vendor)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="flex-shrink-0 h-10 w-10">
                                                            @if($vendor->logo_path)
                                                                <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('storage/' . $vendor->logo_path) }}" alt="{{ $vendor->company_name_en }}">
                                                            @else
                                                                <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-700">
                                                                    <i class="fas fa-store"></i>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="ml-4">
                                                            <div class="text-sm font-medium text-gray-900">
                                                                <a href="{{ route('admin.vendors.show', $vendor) }}" class="hover:text-blue-600">
                                                                    {{ $vendor->company_name_en }}
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $vendor->orders_count }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($vendor->revenue, 2) }} EGP</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <!-- Top Services -->
                            <div>
                                <h2 class="text-lg font-medium text-gray-900 mb-4">Top Services</h2>
                                <div class="bg-white shadow rounded-lg overflow-hidden">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Orders</th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Revenue</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($topServices as $service)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="flex-shrink-0 h-10 w-10">
                                                            @if($service->thumbnail_path)
                                                                <img class="h-10 w-10 rounded-md object-cover" src="{{ asset('storage/' . $service->thumbnail_path) }}" alt="{{ $service->title_en }}">
                                                            @else
                                                                <div class="h-10 w-10 rounded-md bg-gray-300 flex items-center justify-center text-gray-700">
                                                                    <i class="fas fa-print"></i>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="ml-4">
                                                            <div class="text-sm font-medium text-gray-900">
                                                                <a href="{{ route('admin.services.show', $service) }}" class="hover:text-blue-600">
                                                                    {{ $service->title_en }}
                                                                </a>
                                                            </div>
                                                            <div class="text-xs text-gray-500">{{ $service->category ? $service->category->name_en : 'N/A' }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $service->orders_count }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($service->revenue, 2) }} EGP</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Export Options -->
                        <div class="bg-white shadow rounded-lg p-6 mb-8">
                            <h2 class="text-lg font-medium text-gray-900 mb-4">Export Reports</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <form action="{{ route('admin.reports.export') }}" method="GET" class="space-y-4">
                                        <div>
                                            <label for="report_type" class="block text-sm font-medium text-gray-700">Report Type</label>
                                            <select id="report_type" name="report_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                                <option value="sales">Sales Report</option>
                                                <option value="vendors">Vendor Performance</option>
                                                <option value="customers">Customer Activity</option>
                                                <option value="services">Service Popularity</option>
                                            </select>
                                        </div>
                                        
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label for="date_from" class="block text-sm font-medium text-gray-700">Date From</label>
                                                <input type="date" id="date_from" name="date_from" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                            </div>
                                            
                                            <div>
                                                <label for="date_to" class="block text-sm font-medium text-gray-700">Date To</label>
                                                <input type="date" id="date_to" name="date_to" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                <i class="fas fa-file-csv mr-2"></i> Export CSV
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h3 class="text-sm font-medium text-gray-700 mb-2">Recent Exports</h3>
                                    <ul class="space-y-2">
                                        @foreach($recentExports as $export)
                                        <li class="text-sm">
                                            <a href="{{ $export->url }}" class="text-blue-600 hover:text-blue-800 flex items-center">
                                                <i class="fas fa-file-download mr-2"></i>
                                                <span>{{ $export->name }}</span>
                                                <span class="ml-auto text-xs text-gray-500">{{ $export->created_at->format('M d, Y') }}</span>
                                            </a>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    // Mobile menu toggle
    document.addEventListener('DOMContentLoaded', function() {
        const openButton = document.getElementById('open-mobile-menu');
        const closeButton = document.getElementById('close-mobile-menu');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (openButton && closeButton && mobileMenu) {
            openButton.addEventListener('click', function() {
                mobileMenu.style.display = 'flex';
            });
            
            closeButton.addEventListener('click', function() {
                mobileMenu.style.display = 'none';
            });
        }
    });
</script>
@endsection
