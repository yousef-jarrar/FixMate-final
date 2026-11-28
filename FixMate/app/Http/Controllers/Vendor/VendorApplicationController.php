<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class VendorApplicationController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if (! $user && $request->boolean('start')) {
            $request->session()->put('url.intended', route('vendor.apply'));

            return redirect()->route('login');
        }

        $application = $user
            ? DB::table('vendor_profiles')->where('user_id', $user->id)
                ->first(['application_status', 'applied_at', 'rejection_reason'])
            : null;

        $canApply = $user?->role === 'customer' && $user->status === 'active';

        return view('pages.vendor.application', [
            'application' => $application,
            'canApply' => $canApply,
            'specialties' => $canApply && ! $application
                ? Category::where('is_deleted', false)->orderBy('name')->pluck('name')
                : [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->role === 'customer' && $user->status === 'active', 403);

        if (DB::table('vendor_profiles')->where('user_id', $user->id)->exists()) {
            return redirect()->route('vendor.apply');
        }

        $data = $request->validate([
            'experience_years' => ['required', 'integer', 'between:0,80'],
            'work_type' => ['required', 'string', 'max:255', Rule::exists('categories', 'name')->where('is_deleted', 0)],
            'bio' => ['required', 'string', 'max:5000'],
            'phone' => ['required', 'string', 'max:32'],
            'nationality' => ['required', 'in:jordanian,non_jordanian'],
            'national_number' => ['exclude_unless:nationality,jordanian', 'required', 'regex:/\A[0-9]{10}\z/'],
            'permit_expiry_date' => ['exclude_unless:nationality,non_jordanian', 'required', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:9999-12-31'],
            'work_permit' => ['exclude_unless:nationality,non_jordanian', 'required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'experience_years.*' => 'أدخل عدد سنوات الخبرة من 0 إلى 80.',
            'work_type.*' => 'اختر تخصصًا من القائمة.',
            'bio.*' => 'أدخل نبذة عن خبرتك لا تتجاوز 5000 حرف.',
            'phone.*' => 'أدخل رقم هاتف للتواصل.',
            'nationality.*' => 'اختر حالة الجنسية.',
            'national_number.*' => 'أدخل الرقم الوطني المكوّن من 10 أرقام.',
            'permit_expiry_date.*' => 'أدخل تاريخ انتهاء تصريح ساري المفعول.',
            'work_permit.*' => 'ارفع تصريح العمل بصيغة PDF أو JPG أو PNG وبحجم لا يتجاوز 5 ميغابايت.',
        ]);

        $needsPermit = $data['nationality'] === 'non_jordanian';
        $path = $needsPermit ? $data['work_permit']->store('vendor-permits', 'local') : null;
        if ($needsPermit && ! $path) {
            return back()->withInput($request->except('national_number'))->withErrors(['work_permit' => 'تعذر حفظ التصريح. حاول مرة أخرى.']);
        }

        try {
            DB::transaction(function () use ($user, $data, $path) {
                $user->vendorProfile()->create([
                    'experience_years' => $data['experience_years'],
                    'work_type' => $data['work_type'],
                    'bio' => $data['bio'],
                    'nationality' => $data['nationality'],
                    'national_number' => $data['national_number'] ?? null,
                    'permit_expiry_date' => $data['permit_expiry_date'] ?? null,
                    'work_permit_path' => $path,
                    'application_status' => 'pending',
                    'applied_at' => now(),
                ]);
                $user->update(['phone' => $data['phone']]);
            });
        } catch (UniqueConstraintViolationException) {
            if ($path) Storage::disk('local')->delete($path);
        } catch (Throwable $exception) {
            if ($path) Storage::disk('local')->delete($path);
            throw $exception;
        }

        return redirect()->route('vendor.apply');
    }
}
