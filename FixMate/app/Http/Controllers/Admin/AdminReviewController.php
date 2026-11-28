<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    


    public function index()
    {
        $reviews = Review::with(['reviewer', 'reviewedUser', 'booking'])
            ->latest('created_at')
            ->paginate(15);

             return view('pages.admin.reviews.index', compact('reviews'));
    }

    


    public function create()
    {
         
    }

    


    public function store(Request $request)
    {
         
    }

    


    public function show(string $id)
    {
         
    }

    


    public function edit(string $id)
    {
         
    }

    


    public function update(Request $request, string $id)
    {
          $review = Review::findOrFail($id);
        
        
        $review->update([
            'is_active' => $request->routeIs('api.admin.reviews.update')
                ? $request->validate(['is_active' => ['required', 'boolean']])['is_active']
                : ! $review->is_active,
        ]);

        $message = $review->is_active ? 'تم تفعيل التقييم بنجاح.' : 'تم إخفاء التقييم عن العامة.';

        return redirect()->back()->with('success', $message);
    }

    


    public function destroy(string $id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return redirect()->back()->with('success', 'تم حذف التقييم بنجاح.');
    }
}
