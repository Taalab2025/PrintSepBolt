<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    /**
     * Display a listing of the orders for admin.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function adminIndex(Request $request)
    {
        $query = Order::query();
        
        // Apply reference filter
        if ($request->has('reference') && !empty($request->reference)) {
            $query->where('reference_number', 'like', "%{$request->reference}%");
        }
        
        // Apply customer filter
        if ($request->has('customer') && !empty($request->customer)) {
            $query->where('user_id', $request->customer);
        }
        
        // Apply vendor filter
        if ($request->has('vendor') && !empty($request->vendor)) {
            $query->where('vendor_id', $request->vendor);
        }
        
        // Apply status filter
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status_id', $request->status);
        }
        
        // Apply date range filter
        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Apply sorting
        $sort = $request->sort ?? 'newest';
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'price_asc':
                $query->orderBy('total_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('total_price', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
        
        $orders = $query->with(['user', 'vendor', 'status'])->paginate(10);
        $customers = User::whereHas('roles', function($q) {
            $q->where('name', 'customer');
        })->get();
        $vendors = Vendor::all();
        $statuses = OrderStatus::all();
        
        return view('admin.orders.index', compact('orders', 'customers', 'vendors', 'statuses'));
    }

    /**
     * Display the specified order for admin.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function adminShow(Order $order)
    {
        $order->load(['user', 'vendor', 'status', 'items.service']);
        $statuses = OrderStatus::all();
        return view('admin.orders.show', compact('order', 'statuses'));
    }

    /**
     * Update the status of the specified order.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validator = Validator::make($request->all(), [
            'status_id' => 'required|exists:order_statuses,id',
            'admin_notes' => 'nullable|string',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        $order->update([
            'status_id' => $request->status_id,
            'admin_notes' => $request->admin_notes,
        ]);
        
        // Add order history entry
        $order->history()->create([
            'status_id' => $request->status_id,
            'notes' => $request->admin_notes,
            'user_id' => auth()->id(),
        ]);
        
        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Order status updated successfully.');
    }

    /**
     * Cancel the specified order.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function cancel(Request $request, Order $order)
    {
        $validator = Validator::make($request->all(), [
            'cancellation_reason' => 'required|string',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        // Get cancelled status ID (usually 5)
        $cancelledStatusId = OrderStatus::where('name', 'Cancelled')->first()->id;
        
        $order->update([
            'status_id' => $cancelledStatusId,
            'cancellation_reason' => $request->cancellation_reason,
            'cancelled_at' => now(),
            'cancelled_by' => auth()->id(),
        ]);
        
        // Add order history entry
        $order->history()->create([
            'status_id' => $cancelledStatusId,
            'notes' => 'Order cancelled: ' . $request->cancellation_reason,
            'user_id' => auth()->id(),
        ]);
        
        return redirect()->route('admin.orders.index')
            ->with('success', 'Order cancelled successfully.');
    }

    /**
     * Generate invoice for the specified order.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function generateInvoice(Order $order)
    {
        $order->load(['user', 'vendor', 'status', 'items.service']);
        
        return view('admin.orders.invoice', compact('order'));
    }
}
