<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\VendorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FavoriteController extends Controller
{
     
    public function toggle(Request $request, VendorService $vendorService)
    {
        abort_unless($request->user()->role === 'customer', 403);

        $data = $request->validate(['saved' => ['sometimes', 'boolean']]);
        $customer = $request->user();
        [$saved, $count] = DB::transaction(function () use ($customer, $vendorService, $data) {
            $customer->newQuery()->lockForUpdate()->findOrFail($customer->id);
            $favorite = $customer->favorites()->where('vendor_service_id', $vendorService->id)->first();
            $saved = array_key_exists('saved', $data) ? (bool) $data['saved'] : $favorite === null;

            if ($saved && ! $favorite) {
                abort_unless(VendorService::publiclyVisible()->whereKey($vendorService->id)->exists(), 404);
                Favorite::create(['customer_id' => $customer->id, 'vendor_service_id' => $vendorService->id]);
            } elseif (! $saved && $favorite) {
                $favorite->delete();
            }

            return [$saved, $customer->favorites()->count()];
        });

        return $request->expectsJson()
            ? response()->json(['saved' => $saved, 'count' => $count])
            : back();
    }
}
