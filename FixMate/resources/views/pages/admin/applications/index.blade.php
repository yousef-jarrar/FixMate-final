
@extends('layouts.app')

@section('title', __('طلبات انضمام الفنيين'))
@section('page_id', 'admin-applications')

@section('content')
    @include('components.navigation.navbar')

    <div class="container layout" id="admin-applications">
        @include('components.navigation.sidebars.admin')

        <main class="applications-main admin-request-review">
            <div class="requests-heading">
                <div>
                    <span class="small muted">{{ __('لوحة الإدارة') }}</span>
                    <h1>{{ __('طلبات انضمام الفنيين') }}</h1>
                    <p class="muted">{{ __('راجع بيانات الفنيين وتصاريح العمل قبل الموافقة أو الرفض.') }}</p>
                </div>
            </div>

            @if (session('success'))
                <div class="admin-alert admin-alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="admin-alert admin-alert-error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="admin-alert admin-alert-error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form class="panel hub-filters application-filters" method="GET" action="{{ route('admin.admin-applications') }}" aria-label="تصفية طلبات الانضمام">
                <div class="field">
                    <label for="applications-search">{{ __('بحث') }}</label>
                    <input id="applications-search" name="search" type="search" maxlength="100" value="{{ $filters['search'] ?? '' }}" placeholder="الاسم أو البريد أو النبذة">
                </div>
                <div class="field">
                    <label for="applications-status">{{ __('حالة الطلب') }}</label>
                    <select id="applications-status" name="status">
                        <option value="">{{ __('كل الحالات') }}</option>
                        @foreach (['pending' => 'قيد المراجعة', 'reviewed' => 'تمت مراجعتها', 'approved' => 'مقبولة', 'rejected' => 'مرفوضة'] as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['status'] ?? null) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="applications-work-type">{{ __('المهنة') }}</label>
                    <select id="applications-work-type" name="work_type">
                        <option value="">{{ __('كل المهن') }}</option>
                        @foreach ($workTypes as $workType)
                            <option value="{{ $workType }}" @selected(($filters['work_type'] ?? null) === $workType)>{{ $workType }}</option>
                        @endforeach
                    </select>
                </div>
                @foreach ([
                    'experience_from' => 'الخبرة من (سنوات)',
                    'experience_to' => 'الخبرة إلى (سنوات)',
                    'applied_from' => 'تاريخ التقديم من',
                    'applied_to' => 'تاريخ التقديم إلى',
                    'permit_from' => 'انتهاء التصريح من',
                    'permit_to' => 'انتهاء التصريح إلى',
                ] as $key => $label)
                    <div class="field">
                        <label for="applications-{{ $key }}">{{ $label }}</label>
                        <input id="applications-{{ $key }}" name="{{ $key }}" value="{{ $filters[$key] ?? '' }}"
                            type="{{ str_starts_with($key, 'experience') ? 'number' : 'date' }}" @if (str_starts_with($key, 'experience')) min="0" @endif>
                    </div>
                @endforeach
                <div class="filter-actions">
                    <button class="admin-action-button btn btn-yellow" type="submit" title="{{ __('تصفية') }}">
                        <x-admin.action-icon name="search" />
                        <span class="sr-only" data-admin-action-label>{{ __('تصفية') }}</span>
                    </button>
                    <a class="admin-action-button btn btn-outline" href="{{ route('admin.admin-applications') }}" title="{{ __('مسح') }}">
                        <x-admin.action-icon name="reset" />
                        <span class="sr-only" data-admin-action-label>{{ __('مسح') }}</span>
                    </a>
                </div>
            </form>

            <div class="requests-list">
                @forelse ($applications as $application)
                    @php
                        [$statusLabel, $statusTone] = match ($application->application_status) {
                            'pending' => ['قيد المراجعة', 'status-pending'],
                            'approved' => ['مقبول', 'status-active'],
                            'rejected' => ['مرفوض', 'status-rejected'],
                            default => ['حالة غير معروفة', ''],
                        };
                    @endphp

                    <article class="panel request-card">
                        <div class="request-top">
                            <div>
                                <h2>{{ $application->user?->first_name }} {{ $application->user?->last_name }}</h2>
                                <p class="muted">{{ __($application->work_type) }}</p>
                            </div>
                            <span class="request-status {{ $statusTone }}">{{ __($statusLabel) }}</span>
                        </div>

                        <button class="admin-action-button btn btn-outline btn-sm" type="button" data-open-dialog="application-review-{{ $application->id }}" title="{{ __('مراجعة الطلب') }}">
                            <x-admin.action-icon name="view" />
                            <span class="sr-only" data-admin-action-label>{{ __('مراجعة الطلب') }}</span>
                        </button>
                        <dialog class="hub-dialog" id="application-review-{{ $application->id }}" data-step-dialog aria-labelledby="application-review-title-{{ $application->id }}">
                            <div class="dialog-head">
                                <h2 id="application-review-title-{{ $application->id }}">مراجعة طلب {{ $application->user?->first_name }}</h2>
                                <button class="admin-action-button btn btn-outline btn-sm" type="button" data-close-dialog title="{{ __('إغلاق') }}">
                                    <x-admin.action-icon name="close" />
                                    <span class="sr-only" data-admin-action-label>{{ __('إغلاق') }}</span>
                                </button>
                            </div>
                            <section data-step>
                                <h3>١ من ٢ · الخبرة وتصريح العمل</h3>
                        @if (filled($application->bio))
                            <p class="request-description">{{ $application->bio }}</p>
                        @endif

                        <div class="request-details">
                            <span>الخبرة: {{ $application->experience_years }} سنة</span>
                            <span>تاريخ التقديم: <bdi>{{ $application->applied_at ? \Carbon\Carbon::parse($application->applied_at)->toDateString() : '—' }}</bdi></span>
                            @if ($application->nationality === 'jordanian')
                                <span>الجنسية: أردني</span>
                                <span>الرقم الوطني: <bdi>{{ $application->national_number ?: '—' }}</bdi></span>
                            @else
                            @if ($application->nationality === 'non_jordanian')
                                <span>الجنسية: غير أردني</span>
                            @endif
                            <span>انتهاء التصريح: <bdi>{{ $application->permit_expiry_date ? \Carbon\Carbon::parse($application->permit_expiry_date)->toDateString() : '—' }}</bdi></span>
                            @if ($application->work_permit_path && str_starts_with($application->work_permit_path, 'vendor-permits/') && \Illuminate\Support\Facades\Storage::disk('local')->exists($application->work_permit_path))
                                <a href="{{ route(request()->attributes->has('admin.page_url') ? 'api.admin.applications.permit' : 'admin.applications.permit', $application) }}" target="_blank" rel="noopener">{{ __('عرض التصريح') }}</a>
                            @else
                                <span class="muted">{{ __('التصريح غير متوفر') }}</span>
                            @endif
                            @endif
                        </div>

                            </section>
                            <section data-step>
                                <h3>٢ من ٢ · القرار</h3>
                        @if ($application->application_status === 'pending')
                            <div class="request-actions">
                                @foreach ([
                                    'approved' => ['موافقة', 'تأكيد الموافقة', 'هل تريد الموافقة على طلب انضمام', 'request-approve'],
                                    'rejected' => ['رفض', 'تأكيد الرفض', 'هل تريد رفض طلب انضمام', 'request-reject'],
                                ] as $decision => [$label, $title, $question, $tone])
                                    @php $dialogId = 'application-'.$application->id.'-'.$decision; @endphp
                                    <button type="button" class="admin-action-button btn {{ $tone }}" data-open-dialog="{{ $dialogId }}" title="{{ $label }}">
                                        <x-admin.action-icon :name="$decision === 'approved' ? 'check' : 'close'" />
                                        <span class="sr-only" data-admin-action-label>{{ $label }}</span>
                                    </button>
                                    <dialog class="hub-dialog application-decision-dialog" id="{{ $dialogId }}" aria-labelledby="{{ $dialogId }}-title" aria-describedby="{{ $dialogId }}-message">
                                        <div class="dialog-head">
                                            <h2 id="{{ $dialogId }}-title">{{ $title }}</h2>
                                        </div>
                                        <p id="{{ $dialogId }}-message">{{ $question }} <strong>{{ $application->user?->first_name }} {{ $application->user?->last_name }}</strong>؟</p>
                                        <form class="moderation-actions" action="{{ route('admin.admin-applications.'.$decision, $application) }}" method="POST" data-turbo="false">
                                            @csrf
                                            @method('PUT')
                                            @if ($decision === 'approved')
                                                <label><input type="checkbox" name="permit_reviewed" value="1" required> {{ $application->nationality === 'jordanian' ? 'راجعت الرقم الوطني وتحققت من مطابقته لهوية صاحب الطلب.' : 'راجعت تصريح العمل وتحققت من اسم صاحب الطلب وصلاحية التصريح.' }}</label>
                                            @endif
                                            <button type="button" class="admin-action-button btn btn-outline" data-close-dialog autofocus title="{{ __('إلغاء') }}">
                                                <x-admin.action-icon name="close" />
                                                <span class="sr-only" data-admin-action-label>{{ __('إلغاء') }}</span>
                                            </button>
                                            <button type="submit" class="admin-action-button btn {{ $tone }}" title="{{ $title }}">
                                                <x-admin.action-icon :name="$decision === 'approved' ? 'check' : 'close'" />
                                                <span class="sr-only" data-admin-action-label>{{ $title }}</span>
                                            </button>
                                        </form>
                                    </dialog>
                                @endforeach
                            </div>
                        @else
                            <p>{{ __($statusLabel) }}</p>
                        @endif
                            </section>
                            <div class="request-actions">
                                <button class="admin-action-button btn btn-outline" type="button" data-step-back title="{{ __('السابق') }}">
                                    <x-admin.action-icon name="previous" />
                                    <span class="sr-only" data-admin-action-label>{{ __('السابق') }}</span>
                                </button>
                                <button class="admin-action-button btn btn-yellow" type="button" data-step-next title="{{ __('التالي') }}">
                                    <x-admin.action-icon name="next" />
                                    <span class="sr-only" data-admin-action-label>{{ __('التالي') }}</span>
                                </button>
                            </div>
                        </dialog>
                    </article>
                @empty
                    <div class="panel requests-empty">{{ $filters ? 'لا توجد طلبات مطابقة للفلاتر.' : 'لا توجد طلبات انضمام حاليًا.' }}</div>
                @endforelse
            </div>

            @if ($applications->hasPages())
                <div class="requests-pagination">
                    {{ $applications->onEachSide(1)->links('components.shared.pager', ['showArrows' => false]) }}
                </div>
            @endif
        </main>
    </div>

    @include('components.navigation.footer')
    @include('components.navigation.mobile-nav', ['mobileNavRole' => 'admin'])
@endsection
