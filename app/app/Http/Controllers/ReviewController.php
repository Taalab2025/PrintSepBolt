<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Service;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    /**
     * Display a listing of the reviews for admin.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function adminIndex(Request $request)
    {
        $query = Review::query();
        
        // Apply service filter
        if ($request->has('service') && !empty($request->service)) {
            $query->where('service_id', $request->service);
        }
        
        // Apply vendor filter
        if ($request->has('vendor') && !empty($request->vendor)) {
            $query->whereHas('service', function($q) use ($request) {
                $q->where('vendor_id', $request->vendor);
            });
        }
        
        // Apply rating filter
        if ($request->has('rating') && !empty($request->rating)) {
            $query->where('rating', $request->rating);
        }
        
        // Apply status filter
        if ($request->has('status')) {
            if ($request->status === 'approved') {
                $query->where('is_approved', true);
            } elseif ($request->status === 'pending') {
                $query->where('is_approved', false);
            }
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
            case 'rating_asc':
                $query->orderBy('rating', 'asc');
                break;
            case 'rating_desc':
                $query->orderBy('rating', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
        
        $reviews = $query->with(['user', 'service.vendor'])->paginate(10);
        $services = Service::all();
        $vendors = Vendor::all();
        
        return view('admin.reviews.index', compact('reviews', 'services', 'vendors'));
    }

    /**
     * Display the specified review for admin.
     *
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function adminShow(Review $review)
    {
        $review->load(['user', 'service.vendor']);
        return view('admin.reviews.show', compact('review'));
    }

    /**
     * Approve the specified review.
     *
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function approve(Review $review)
    {
        $review->update([
            'is_approved' => true,
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);
        
        // Update service average rating
        $this->updateServiceRating($review->service_id);
        
        return redirect()->route('admin.reviews.index')
            ->with('success', 'Review approved successfully.');
    }

    /**
     * Reject the specified review.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function reject(Request $request, Review $review)
    {
        $validator = Validator::make($request->all(), [
            'rejection_reason' => 'required|string',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        $review->update([
            'is_approved' => false,
            'rejection_reason' => $request->rejection_reason,
            'rejected_at' => now(),
            'rejected_by' => auth()->id(),
        ]);
        
        return redirect()->route('admin.reviews.index')
            ->with('success', 'Review rejected successfully.');
    }

    /**
     * Remove the specified review from storage.
     *
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function destroy(Review $review)
    {
        $serviceId = $review->service_id;
        $review->delete();
        
        // Update service average rating
        $this->updateServiceRating($serviceId);
        
        return redirect()->route('admin.reviews.index')
            ->with('success', 'Review deleted successfully.');
    }
    
    /**
     * Update the average rating of a service.
     *
     * @param  int  $serviceId
     * @return void
     */
    private function updateServiceRating($serviceId)
    {
        $service = Service::findOrFail($serviceId);
        
        $averageRating = Review::where('service_id', $serviceId)
            ->where('is_approved', true)
            ->avg('rating');
        
        $service->update([
            'average_rating' => $averageRating ?? 0,
        ]);
    }
}
