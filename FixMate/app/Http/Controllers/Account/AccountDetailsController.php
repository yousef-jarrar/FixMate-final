<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Services\JordanAreas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountDetailsController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $account = $request->user();
        $profile = $account->role === 'vendor' && $account->status === 'active' ? $account->vendorProfile : null;
        $rules = [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:32'],
        ];
        if ($profile) {
            $rules += [
                'bio' => ['required', 'string', 'max:2000'],
                'work_type' => ['required', 'string', 'max:255'],
                'experience_years' => ['required', 'integer', 'between:0,80'],
                'coverage_selection' => ['sometimes', 'in:1'],
                'coverage_areas' => ['sometimes', 'array', 'max:150'],
                'coverage_areas.*' => ['required', 'string', 'max:100', \Illuminate\Validation\Rule::in([
                    ...array_keys(JordanAreas::names()), ...($profile->service_areas ?? []),
                ])],
            ];
        }

        $data = $request->validateWithBag('accountDetails', $rules);
        $vendorData = array_intersect_key($data, array_flip(['bio', 'work_type', 'experience_years']));
        if (isset($data['coverage_selection'])) {
            $vendorData['service_areas'] = collect($data['coverage_areas'] ?? [])
                ->map(fn ($area) => JordanAreas::canonical($area))->unique()->values()->all();
        }
        DB::transaction(function () use ($account, $profile, $data, $vendorData) {
            $account->update(array_intersect_key($data, array_flip(['first_name', 'last_name', 'phone', 'location'])));
            $profile?->update($vendorData);
        });

        return redirect()->route($profile ? 'vendor.profile' : 'account.profile')
            ->with('account_status', __('تم حفظ بيانات الملف الشخصي.'));
    }
}
