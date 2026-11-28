<dialog class="hub-dialog" id="suggestion-form" aria-labelledby="suggestion-form-title" @if ($errors->suggestion->any()) data-auto-dialog @endif>
    <div class="dialog-head">
        <h2 id="suggestion-form-title">{{ __('اقتراح خدمة') }}</h2>
        <button type="button" class="btn btn-outline btn-sm" data-close-dialog>{{ __('إغلاق') }}</button>
    </div>
    @if ($errors->suggestion->any())
        <ul class="notice" role="alert">
            @foreach ($errors->suggestion->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    @endif
    @if ($categories->isEmpty())
        <p>{{ __('لا توجد أقسام متاحة لاختيارها.') }}</p>
    @else
        <p class="muted">إذا كانت الخدمة غير موجودة في الدليل، اختر القسم المناسب وأرسل اقتراحك إلى الإدارة.</p>
        <form action="{{ route('vendor.service-suggestions.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <x-forms.inline-choice name="category_id" label="القسم" placeholder="اختر القسم"
                :groups="['' => $categories]" :selected="old('category_id')" />
            <div class="field"><label for="suggestion-name">{{ __('اسم الخدمة الجديدة') }}</label><input id="suggestion-name" name="name" maxlength="255" value="{{ is_string(old('name')) ? old('name') : '' }}" required></div>
            @include('pages.vendor.services.partials.offer-fields', ['prefix' => 'suggestion'])
            <button type="submit" class="btn btn-yellow">{{ __('إرسال الاقتراح') }}</button>
        </form>
    @endif
</dialog>
