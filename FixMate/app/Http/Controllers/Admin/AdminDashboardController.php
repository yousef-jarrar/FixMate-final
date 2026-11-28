<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\RefundRequest;
use App\Models\Review;
use App\Models\User;
use App\Models\VendorProfile;
use App\Models\WalletTransaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function activity(string $type)
    {
        $query = $this->activityQuery($type);
        $previewIds = (clone $query)->limit(2)->pluck('id')->all();
        $entries = $query->whereKeyNot($previewIds)->simplePaginate(10);

        return response()->json([
            'html' => view('pages.admin.dashboard.partials.activity-items', compact('entries', 'type'))->render(),
            'next' => $entries->nextPageUrl(),
        ]);
    }

    private function activityQuery(string $type)
    {
        $query = $type === 'reviews'
            ? Review::query()->with(['reviewer', 'reviewedUser'])
            : RefundRequest::query()->with('customer');

        return $query->latest('created_at')->latest('id');
    }

    public function wallet()
    {
        $transactions = WalletTransaction::with(['vendor', 'booking'])
            ->latest('id')
            ->paginate(15);

        return view('pages.admin.wallet.index', compact('transactions'));
    }

    public function index()
    {
        $today = Carbon::today();

        $stats = [
            'users' => User::count(),
            'vendors' => User::where('role', 'vendor')->count(),
            'bookings' => Booking::count(),
            'pendingVendors' => VendorProfile::where('application_status', 'pending')->count(),
            'pendingRefunds' => RefundRequest::where('status', 'pending')->count(),
            'paidAmount' => Payment::where('status', 'paid')->sum('amount'),
        ];

        $start = $today->copy()->subDays(6);

        $bookingCounts = Booking::query()
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $bookingChart = [
            'labels' => [],
            'values' => [],
        ];

        for ($i = 0; $i < 7; $i++) {
            $day = $start->copy()->addDays($i);

            $bookingChart['labels'][] = $day->format('m/d');
            $bookingChart['values'][] = (int) ($bookingCounts[$day->toDateString()] ?? 0);
        }

        $bookingStatuses = Booking::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        $statusChart = [
            'labels' => $bookingStatuses->pluck('status')->values(),
            'values' => $bookingStatuses->pluck('total')->map(fn ($v) => (int) $v)->values(),
        ];

        $latestUsers = User::query()
            ->latest('created_at')
            ->limit(5)
            ->get();

        $latestReviews = $this->activityQuery('reviews')->limit(3)->get();
        $latestRefunds = $this->activityQuery('refunds')->limit(3)->get();

        $latestVendorApplications = VendorProfile::query()
            ->with('user')
            ->latest('created_at')
            ->limit(5)
            ->get();

        return view('pages.admin.dashboard.index', compact(
            'stats',
            'bookingChart',
            'statusChart',
            'latestUsers',
            'latestReviews',
            'latestRefunds',
            'latestVendorApplications'
        ));
    }
}
