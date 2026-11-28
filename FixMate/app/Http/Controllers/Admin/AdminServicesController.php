<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SiteImages;
use App\Models\Category;
use App\Models\Service;
use App\Models\VendorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminServicesController extends Controller
{
     
    public function adminServices(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string'],
            'category_id' => ['nullable', 'integer'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $services = Service::with('category')
            ->where('is_deleted', false)

            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->input('search');

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('category', fn ($category) => $category->where('name', 'like', "%{$search}%"));
                });
            })

            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->input('category_id'));
            })

            ->when($request->input('status') === 'active', function ($query) {
                $query->where('is_active', true);
            })

            ->when($request->input('status') === 'inactive', function ($query) {
                $query->where('is_active', false);
            })

            ->latest()
            ->paginate(6)
            ->withQueryString()
            ->through(function (Service $service) {
                $image = $service->image;
                $path = ltrim($image ?? '', '/');
                $service->display_image_url = match (true) {
                    str_starts_with($image ?? '', 'https://'), str_starts_with($image ?? '', 'http://') => $image,
                    str_starts_with($path, 'assets/') && ! str_contains($path, '..') && is_file(public_path($path)) => asset($path),
                    $this->storedImagePath($image) !== null => route('admin.services.image', $service),
                    default => null,
                };

                return $service;
            });

        if ($request->routeIs('api.admin.services.index')) {
            $services->withPath(route('admin.admin-services'));

            return response()->json($services->toArray() + [
                'html' => view('pages.admin.catalog.services-parts.results', compact('services'))->render(),
            ]);
        }

        $categories = Category::where('is_deleted', false)
            ->orderBy('name')
            ->get();

        return view(
            'pages.admin.catalog.services',
            compact('services', 'categories')
        );
    }

    public function image(Service $service): StreamedResponse
    {
        abort_if($service->is_deleted, 404);
        $path = $this->storedImagePath($service->image);
        abort_unless($path, 404);

        $disk = Storage::disk('public');
        $type = $disk->mimeType($path);
        abort_unless(in_array($type, ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/avif'], true), 404);

        return $disk->response($path, null, [
            'Content-Type' => $type,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-cache',
        ]);
    }

    private function storedImagePath(?string $image): ?string
    {
        $path = ltrim(str_replace('\\', '/', $image ?? ''), '/');
        $path = str_starts_with($path, 'storage/') ? substr($path, 8) : $path;

        return ! str_contains($path, '..') && preg_match('/\.(jpe?g|png|webp|gif|avif)$/i', $path)
            && Storage::disk('public')->exists($path) ? $path : null;
    }

     
    public function addServices(Request $request)
    {
        $newServices = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],

            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('is_deleted', 0),
            ],

            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $imagePath = SiteImages::store($request->file('image'), 'services');

        try {
            $service = Service::create([
                'name' => $newServices['name'],
                'description' => $newServices['description'],
                'category_id' => $newServices['category_id'],
                'image' => $imagePath,
                'approval_status' => 'approved',
                'is_active' => true,
                'is_deleted' => false,
            ]);
        } catch (\Throwable $e) {
            SiteImages::delete($imagePath, 'services');
            throw $e;
        }

        if ($request->routeIs('api.admin.services.store')) {
            return response()->json(['data' => $service], 201);
        }

        return redirect()->back()->with('success', 'تمت إضافة الخدمة بنجاح');
    }

     
    public function editServices(Request $request, Service $service)
    {
        abort_if($service->is_deleted, 404);

        $newServices = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],

            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('is_deleted', 0),
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $oldImage = null;
        $newImage = null;

        if ($request->hasFile('image')) {
            $oldImage = $service->image;

            $newImage = SiteImages::store($request->file('image'), 'services');

            $newServices['image'] = $newImage;
        }

        try {
            $service->update($newServices);
        } catch (\Throwable $e) {
            if ($newImage) {
                SiteImages::delete($newImage, 'services');
            }

            throw $e;
        }

        if ($newImage && $oldImage
            && ! Service::where('image', $oldImage)->exists()
            && ! VendorService::where('image', $oldImage)->exists()) {
            SiteImages::delete($oldImage, 'services');
        }

        if ($request->routeIs('api.admin.services.update')) {
            return response()->json(['data' => $service]);
        }

        return redirect()->back()->with('success', 'تم تعديل الخدمة بنجاح');
    }

     
    public function toggleServices(Request $request, Service $service)
    {
        abort_if($service->is_deleted, 404);

        $api = $request->routeIs('api.admin.services.status');
        $service->is_active = $api
            ? $request->validate(['is_active' => ['required', 'boolean']])['is_active']
            : ! $service->is_active;

        $service->save();

        if ($api) {
            return response()->json(['data' => $service]);
        }

        return redirect()->back()->with(
            'success',
            $service->is_active
                ? 'تم تفعيل الخدمة بنجاح'
                : 'تم تعطيل الخدمة بنجاح'
        );
    }

     
    public function deleteServices(Service $service)
    {
        abort_if($service->is_deleted, 404);

        $service->is_deleted = true;

        $service->save();

        if (request()->routeIs('api.admin.services.destroy')) {
            return response()->noContent();
        }

        return redirect()->back()
            ->with('success', 'تم حذف الخدمة بنجاح');
    }
}
