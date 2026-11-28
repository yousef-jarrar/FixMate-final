<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\SiteImages;
use App\Models\Category;
use App\Rules\StrongPassword;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Throwable;

class RegisterController extends Controller
{
    










    use RegistersUsers {
        register as private registerWithUi;
    }

    




    protected $redirectTo = '/';

    




    public function __construct()
    {
        $this->middleware('guest');
        $this->middleware('throttle:10,1')->only('register');
    }

    public function register(Request $request)
    {
        $email = $request->input('email');
        $request->merge(['email' => is_string($email) ? mb_strtolower(trim($email)) : null]);

        return $this->registerWithUi($request);
    }

    public function showRegistrationForm()
    {
        return view('auth.register', [
            'specialties' => Category::where('is_deleted', false)->orderBy('name')->pluck('name'),
        ]);
    }

    




    protected function validator(array $data)
    {
        return Validator::make($data, [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:32'],
            'location' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:male,female'],
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'dimensions:max_width=5000,max_height=5000'],
            'password' => ['bail', 'required', 'string', new StrongPassword, 'confirmed'],
            'account_type' => ['sometimes', 'required', 'in:customer,vendor'],
            'work_type' => ['exclude_unless:account_type,vendor', 'required', 'string', 'max:255', Rule::exists('categories', 'name')->where('is_deleted', 0)],
            'experience_years' => ['exclude_unless:account_type,vendor', 'required', 'integer', 'between:0,80'],
            'bio' => ['exclude_unless:account_type,vendor', 'required', 'string', 'max:5000'],
            'nationality' => ['exclude_unless:account_type,vendor', 'required', 'in:jordanian,non_jordanian'],
            'national_number' => ['exclude_unless:account_type,vendor', 'exclude_unless:nationality,jordanian', 'required', 'regex:/\A[0-9]{10}\z/'],
            'permit_expiry_date' => ['exclude_unless:account_type,vendor', 'exclude_unless:nationality,non_jordanian', 'required', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:9999-12-31'],
            'work_permit' => ['exclude_unless:account_type,vendor', 'exclude_unless:nationality,non_jordanian', 'required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'work_type.*' => 'اختر تخصصًا من القائمة.',
            'nationality.*' => 'اختر حالة الجنسية.',
            'national_number.*' => 'أدخل الرقم الوطني المكوّن من 10 أرقام.',
            'permit_expiry_date.*' => 'أدخل تاريخ انتهاء تصريح ساري المفعول.',
            'work_permit.*' => 'ارفع تصريح العمل بصيغة PDF أو JPG أو PNG حتى 5 ميغابايت.',
        ]);
    }

    




    protected function create(array $data)
    {
        $isVendor = ($data['account_type'] ?? null) === 'vendor';
        $needsPermit = $isVendor && $data['nationality'] === 'non_jordanian';
        $permit = $needsPermit ? $data['work_permit']->store('vendor-permits', 'local') : null;
        if ($needsPermit && ! $permit) {
            throw ValidationException::withMessages(['work_permit' => 'تعذر حفظ تصريح العمل. حاول مرة أخرى.']);
        }

        $profileImage = null;
        try {
            return DB::transaction(function () use ($data, $isVendor, $permit, &$profileImage) {
                $user = User::forceCreate([
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'location' => $data['location'],
                    'gender' => $data['gender'],
                    'password' => $data['password'],
                    'role' => $isVendor ? 'vendor' : 'customer',
                    'status' => 'active',
                ]);
                if (isset($data['profile_image'])) {
                    $profileImage = SiteImages::store($data['profile_image'], 'profile-photos/'.$user->id, 'profile_image', 'local');
                    $user->update(['profile_image' => $profileImage]);
                }
                if ($isVendor) {
                    $user->vendorProfile()->create([
                        'work_type' => $data['work_type'],
                        'experience_years' => $data['experience_years'],
                        'bio' => $data['bio'],
                        'nationality' => $data['nationality'],
                        'national_number' => $data['nationality'] === 'jordanian' ? $data['national_number'] : null,
                        'permit_expiry_date' => $permit ? $data['permit_expiry_date'] : null,
                        'work_permit_path' => $permit,
                        'application_status' => 'pending',
                        'applied_at' => now(),
                    ]);
                }

                return $user;
            });
        } catch (Throwable $exception) {
            if ($permit) {
                Storage::disk('local')->delete($permit);
            }
            if ($profileImage) {
                SiteImages::delete($profileImage, 'profile-photos/'.basename(dirname($profileImage)), 'local');
            }
            if ($exception instanceof UniqueConstraintViolationException) {
                throw ValidationException::withMessages(['email' => 'البريد الإلكتروني مستخدم بالفعل.']);
            }
            throw $exception;
        }
    }

    protected function registered(Request $request, $user)
    {
        $request->session()->regenerate();
        $intended = $request->session()->pull('url.intended');
        if (! $request->wantsJson() && $user->role === 'vendor') {
            return redirect()->route('vendor.dashboard');
        }
        if (! $request->wantsJson() && $intended === route('vendor.apply')) {
            return redirect()->route('vendor.apply');
        }
    }
}
