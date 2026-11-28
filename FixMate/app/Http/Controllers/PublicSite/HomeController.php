<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\VendorProfile;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $categories = $this->visibleCategories()->reorder('id')->limit(6)->get();
        $vendors = $this->visibleVendors()->limit(9)->get();

        $serviceAreas = auth()->check()
            ? VendorProfile::where('application_status', 'approved')->whereNotNull('service_areas')
                ->whereHas('user', fn ($user) => $user->where('role', 'vendor')->where('status', 'active'))
                ->get(['service_areas'])->flatMap(fn ($profile) => $profile->service_areas)->unique()->sort()->values()
            : [];

        return view('pages.site.home', compact('categories', 'vendors', 'serviceAreas'));
    }

    public function categories(): View
    {
        return view('pages.catalog.directory', [
            'title' => __('أقسام الصيانة'),
            'categories' => $this->visibleCategories()->paginate(12),
        ]);
    }

    public function category(Category $category): RedirectResponse
    {
        abort_if($category->is_deleted, 404);
        return redirect()->route('market.index', [
            'category' => $category->id,
        ]);
    }

    public function vendors(): View
    {
        return view('pages.catalog.directory', [
            'title' => __('الفنيون'),
            'vendors' => $this->visibleVendors()->paginate(12),
        ]);
    }

    private function visibleCategories(): Builder
    {
        return DB::table('categories')->where('is_deleted', false)->latest('id');
    }

    private function visibleVendors(): Builder
    {
        return DB::table('vendor_profiles as profiles')
            ->join('users', 'users.id', '=', 'profiles.user_id')
            ->where('profiles.application_status', 'approved')
            ->where('users.role', 'vendor')
            ->where('users.status', 'active')
            ->orderByDesc('profiles.id')
            ->select('users.id', 'users.first_name', 'users.last_name', 'users.location', 'users.profile_image', 'profiles.work_type');
    }
}
