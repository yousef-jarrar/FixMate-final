<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use App\Models\VendorService;
use App\Services\BookingSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MarketController extends Controller
{
     
    public function index(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string'],
            'category' => ['nullable', 'integer'],
            'location' => ['nullable', 'string'],
            'min_price' => ['nullable', 'numeric'],
            'max_price' => ['nullable', 'numeric'],
            'rating' => ['nullable', 'numeric'],
            'sort' => ['nullable', 'string'],
        ]);

        $activeReviews = fn ($reviews) => $reviews->where('is_active', true);

        $query = VendorService::query()->publiclyVisible()
            ->with([
                'service.category',
                'vendor' => fn ($q) => $q
                    ->withAvg(['reviewsReceived' => $activeReviews], 'rating')
                    ->withCount(['reviewsReceived' => $activeReviews]),
            ])
            ->whereHas('service', fn ($q) => $q
                ->where('approval_status', 'approved')
                ->where('is_active', true)
                ->where('is_deleted', false))
            ->whereHas('vendor', fn ($q) => $q->where('status', 'active'));

        if ($request->filled('q')) {
            $words = preg_split('/\s+/u', $request->q, -1, PREG_SPLIT_NO_EMPTY) ?: [$request->q];
            $term = '%' . implode(' ', $words) . '%';

            $query->where(function ($w) use ($term, $words) {
                $w->whereHas('service', fn ($s) =>
                    $s->where('name', 'like', $term))
                    ->orWhereHas('vendor', function ($vendor) use ($words) {
                        foreach ($words as $word) {
                            $vendor->where(fn ($name) => $name
                                ->where('first_name', 'like', "%{$word}%")
                                ->orWhere('last_name', 'like', "%{$word}%"));
                        }
                    });
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('service', fn ($s) =>
                $s->where('category_id', $request->category));
        }

        if ($request->filled('location')) {
            $query->whereHas('vendor', fn ($v) =>
                $v->where('location', $request->location));
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->max_price);
        }

        if ($request->filled('rating')) {
            $query->whereHas('vendor', fn ($v) => $v->whereRaw(
                '(select avg(rating) from reviews
                 where reviews.reviewed_user_id = users.id
                 and reviews.is_active = 1) >= ?',
                [(float) $request->rating]
            ));
        }

        match ($request->sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default => $query->latest('id'),
        };

        return view('pages.catalog.services', [
            'services' => $query->paginate(9)->withQueryString(),
            'categories' => Category::where('is_deleted', false)
                ->orderBy('name')
                ->get(),
            'selectedCategory' => $request->filled('category')
                ? Category::where('is_deleted', false)->find($request->integer('category'))
                : null,
            'locations' => User::where('role', 'vendor')
                ->whereNotNull('location')
                ->distinct()
                ->orderBy('location')
                ->pluck('location'),
            'favoriteIds' => auth()->check()
                ? auth()->user()->favorites()->pluck('vendor_service_id')->all()
                : [],
        ]);
    }

     
    public function show(Request $request, VendorService $vendorService, BookingSchedule $schedule)
    {
        abort_unless(VendorService::publiclyVisible()->whereKey($vendorService)->exists(), 404);

        $vendorService->load(['service.category', 'vendor.vendorProfile']);
        $vendor = $vendorService->vendor;

        abort_unless(
            $vendor->status === 'active'
            && $vendor->vendorProfile?->application_status === 'approved'
            && $vendorService->service->approval_status === 'approved'
            && $vendorService->service->is_active
            && ! $vendorService->service->is_deleted
            && ! $vendorService->service->category->is_deleted,
            404
        );

        $activeReviews = Review::query()
            ->where('reviewed_user_id', $vendor->id)
            ->where('is_active', true);

        $rating = round((float) (clone $activeReviews)->avg('rating'), 1);
        $reviewsCount = (clone $activeReviews)->count();

        $reviews = (clone $activeReviews)
            ->with('reviewer')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $today = today(Booking::SCHEDULE_TIMEZONE);
        $currentMonth = $today->copy()->startOfMonth();
        $month = $currentMonth->copy();
        $requestedMonth = $request->query('month');
        if (is_string($requestedMonth) && preg_match('/\A[0-9]{4}-(?:0[1-9]|1[0-2])\z/', $requestedMonth)
            && $requestedMonth >= $currentMonth->format('Y-m')) {
            $month = Carbon::createFromFormat('!Y-m', $requestedMonth, Booking::SCHEDULE_TIMEZONE);
        }

        return view('pages.catalog.service-details', [
            'vendorService' => $vendorService,
            'vendor' => $vendor,
            'rating' => $rating,
            'reviewsCount' => $reviewsCount,
            'reviews' => $reviews,
            'days' => $schedule->availableDays($vendorService, $month->max($today), $month->copy()->endOfMonth(), $request->user()?->id),
            'calendarMonth' => $month,
            'calendarToday' => $today,
            'isFavorite' => auth()->check()
                && auth()->user()->favorites()
                    ->where('vendor_service_id', $vendorService->id)
                    ->exists(),
        ]);
    }
}
