<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\SiteImages;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['q' => ['nullable', 'string']]);
        $search = trim((string) $request->query('q', ''));

        $query = Category::where('is_deleted', false)
            ->withCount(['services' => function ($services) {
                $services->where('is_deleted', false)->where('is_active', true);
            }]);

        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $categories = $query->latest('id')->paginate(10)->withQueryString();

        $totalCategories = Category::where('is_deleted', false)->count();


        if ($request->routeIs('api.admin.categories.index')) {
            app()->setLocale($request->hasSession() && $request->session()->get('locale') === 'en' ? 'en' : 'ar');
            $payload = $categories->toArray();
            $categories->withPath(route('admin.categories'));

            return response()->json($payload + [
                'html' => view('pages.admin.catalog.categories.partials.results', compact('categories', 'search', 'totalCategories'))->render(),
            ]);
        }

        return view('pages.admin.catalog.categories.index', compact('categories', 'search', 'totalCategories'));
    }

    public function create()
    {
        return view('pages.admin.catalog.categories.form', ['category' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->where('is_deleted', 0),
            ],
            'description' => ['required', 'string', 'max:1000'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], $this->validationMessages());

        $validated['image'] = SiteImages::store($request->file('image'), 'categories');
        try {
            $category = Category::create($validated);
        } catch (\Throwable $exception) {
            SiteImages::delete($validated['image'], 'categories');
            throw $exception;
        }

        if ($request->routeIs('api.admin.categories.store')) {
            return response()->json(['data' => $category], 201);
        }

        return redirect()
            ->route('admin.categories')
            ->with('success', 'تمت إضافة القسم بنجاح.');
    }

    public function edit(Category $category)
    {
        abort_if($category->is_deleted, 404);

        return view('pages.admin.catalog.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        abort_if($category->is_deleted, 404);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->where('is_deleted', 0)->ignore($category->id),
            ],
            'description' => ['required', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], $this->validationMessages());

        $previous = $category->image;
        $image = $request->hasFile('image') ? SiteImages::store($request->file('image'), 'categories') : null;
        unset($validated['image']);

        try {
            $category->update($validated + ($image ? ['image' => $image] : []));
        } catch (\Throwable $exception) {
            SiteImages::delete($image, 'categories');
            throw $exception;
        }

        if ($image && ! Category::where('image', $previous)->exists()) {
            SiteImages::delete($previous, 'categories');
        }

        if ($request->routeIs('api.admin.categories.update')) {
            return response()->json(['data' => $category], 200);
        }

        return redirect()
            ->route('admin.categories')
            ->with('success', 'تم تعديل القسم بنجاح.');
    }

    public function destroy(Category $category)
    {
        abort_if($category->is_deleted, 404);

        $category->update([
            'is_deleted' => true,
        ]);

        if (request()->routeIs('api.admin.categories.destroy')) {
            return response()->noContent();
        }

        return redirect()
            ->route('admin.categories')
            ->with('success', 'تم حذف القسم ' . $category->name . ' بنجاح.');
    }

    private function validationMessages(): array
    {
        return [
            'name.required' => 'اسم القسم مطلوب.',
            'name.max' => 'اسم القسم يجب ألا يزيد عن 255 حرفاً.',
            'name.unique' => 'يوجد قسم آخر بنفس الاسم.',
            'description.required' => 'وصف القسم مطلوب.',
            'description.max' => 'وصف القسم يجب ألا يزيد عن 1000 حرف.',
            'image.required' => 'صورة القسم مطلوبة.',
            'image.image' => 'الملف المختار يجب أن يكون صورة.',
            'image.mimes' => 'الصور المسموحة: JPG أو PNG أو WEBP.',
            'image.max' => 'حجم الصورة يجب ألا يزيد عن 2 ميغابايت.',
        ];
    }
}
