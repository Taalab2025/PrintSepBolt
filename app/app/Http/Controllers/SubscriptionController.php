<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubscriptionController extends Controller
{
    /**
     * Display a listing of the subscriptions for admin.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function adminIndex(Request $request)
    {
        $query = Subscription::query();
        
        // Apply vendor filter
        if ($request->has('vendor') && !empty($request->vendor)) {
            $query->where('vendor_id', $request->vendor);
        }
        
        // Apply plan filter
        if ($request->has('plan') && !empty($request->plan)) {
            $query->where('subscription_plan_id', $request->plan);
        }
        
        // Apply status filter
        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }
        
        // Apply date range filter
        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('start_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('start_date', '<=', $request->date_to);
        }
        
        // Apply sorting
        $sort = $request->sort ?? 'newest';
        switch ($sort) {
            case 'oldest':
                $query->orderBy('start_date', 'asc');
                break;
            case 'expiry_asc':
                $query->orderBy('end_date', 'asc');
                break;
            case 'expiry_desc':
                $query->orderBy('end_date', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('start_date', 'desc');
                break;
        }
        
        $subscriptions = $query->with(['vendor', 'plan'])->paginate(10);
        $vendors = Vendor::all();
        $plans = SubscriptionPlan::all();
        
        return view('admin.subscriptions.index', compact('subscriptions', 'vendors', 'plans'));
    }

    /**
     * Display the specified subscription for admin.
     *
     * @param  \App\Models\Subscription  $subscription
     * @return \Illuminate\Http\Response
     */
    public function adminShow(Subscription $subscription)
    {
        $subscription->load(['vendor', 'plan']);
        return view('admin.subscriptions.show', compact('subscription'));
    }

    /**
     * Show the form for creating a new subscription.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $vendors = Vendor::all();
        $plans = SubscriptionPlan::where('is_active', true)->get();
        return view('admin.subscriptions.create', compact('vendors', 'plans'));
    }

    /**
     * Store a newly created subscription in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vendor_id' => 'required|exists:vendors,id',
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
            'start_date' => 'required|date',
            'payment_method' => 'required|string',
            'payment_reference' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        $plan = SubscriptionPlan::findOrFail($request->subscription_plan_id);
        
        // Calculate end date based on plan duration
        $startDate = new \DateTime($request->start_date);
        $endDate = clone $startDate;
        $endDate->modify('+' . $plan->duration_months . ' months');
        
        // Create the subscription
        $subscription = Subscription::create([
            'vendor_id' => $request->vendor_id,
            'subscription_plan_id' => $request->subscription_plan_id,
            'start_date' => $request->start_date,
            'end_date' => $endDate->format('Y-m-d'),
            'amount_paid' => $plan->price,
            'payment_method' => $request->payment_method,
            'payment_reference' => $request->payment_reference,
            'is_active' => true,
            'notes' => $request->notes,
        ]);
        
        return redirect()->route('admin.subscriptions.index')
            ->with('success', 'Subscription created successfully.');
    }

    /**
     * Cancel the specified subscription.
     *
     * @param  \App\Models\Subscription  $subscription
     * @return \Illuminate\Http\Response
     */
    public function cancel(Subscription $subscription)
    {
        $subscription->update([
            'is_active' => false,
            'end_date' => now(),
        ]);
        
        return redirect()->route('admin.subscriptions.index')
            ->with('success', 'Subscription cancelled successfully.');
    }

    /**
     * Renew the specified subscription.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Subscription  $subscription
     * @return \Illuminate\Http\Response
     */
    public function renew(Request $request, Subscription $subscription)
    {
        $validator = Validator::make($request->all(), [
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
            'payment_method' => 'required|string',
            'payment_reference' => 'nullable|string',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        $plan = SubscriptionPlan::findOrFail($request->subscription_plan_id);
        
        // Set old subscription as inactive
        $subscription->update([
            'is_active' => false,
        ]);
        
        // Calculate dates for new subscription
        $startDate = now();
        $endDate = clone $startDate;
        $endDate->modify('+' . $plan->duration_months . ' months');
        
        // Create new subscription
        $newSubscription = Subscription::create([
            'vendor_id' => $subscription->vendor_id,
            'subscription_plan_id' => $request->subscription_plan_id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'amount_paid' => $plan->price,
            'payment_method' => $request->payment_method,
            'payment_reference' => $request->payment_reference,
            'is_active' => true,
            'notes' => 'Renewed from subscription #' . $subscription->id,
        ]);
        
        return redirect()->route('admin.subscriptions.show', $newSubscription)
            ->with('success', 'Subscription renewed successfully.');
    }
}
