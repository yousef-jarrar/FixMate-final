<div class="panel">
    <div class="panel-head">
        <h3>قائمة الأقسام</h3>
        <span class="results-count">
            @if ($search !== '')
                {{ $categories->total() }} نتيجة من أصل {{ $totalCategories }} قسم
            @else
                {{ $totalCategories }} قسم نشط
            @endif
        </span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>{{ __('الرقم') }}</th>
                    <th>{{ __('القسم') }}</th>
                    <th>الخدمات النشطة</th>
                    <th>{{ __('الحالة') }}</th>
                    <th>{{ __('الإجراءات') }}</th>
                </tr>
            </thead>

            <tbody id="category-rows">
                @forelse ($categories as $category)
                    <tr data-category-id="{{ $category->id }}">
                        <td>#{{ $category->id }}</td>
                        <td>
                            <div class="category-cell">
                                <x-catalog.directory-photo :picture="$category->image" :trade="$category->name" kind="category" />
                                <div>
                                    <span class="cell-title">{{ __($category->name) }}</span>
                                    <span class="cell-sub">{{ \Illuminate\Support\Str::limit($category->description, 60) }}</span>
                                </div>
                            </div>
                        </td>
                        <td data-services-count>{{ $category->services_count }}</td>
                        <td><span class="pill green">{{ __('نشط') }}</span></td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="admin-action-button btn btn-outline btn-sm" title="{{ __('تعديل') }}">
                                    <x-admin.action-icon name="edit" />
                                    <span class="sr-only" data-admin-action-label>{{ __('تعديل') }}</span>
                                </a>
                                <x-shared.archive-button
                                    :action="route('admin.categories.destroy', $category)"
                                    :message="'هل تريد حذف قسم ' . $category->name . '؟ سيختفي القسم من الموقع، وتبقى الخدمات والحجوزات المرتبطة به محفوظة.'"
                                    label="حذف" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                @if ($search !== '')
                                    <strong>لا توجد أقسام مطابقة للبحث</strong>
                                    جرّب كلمة بحث أخرى أو امسح البحث.
                                @else
                                    <strong>لا توجد أقسام بعد</strong>
                                    ابدأ بإضافة أول قسم من زر "إضافة قسم جديد".
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="category-pagination">
    {{ $categories->onEachSide(1)->links('components.shared.pager') }}
</div>
