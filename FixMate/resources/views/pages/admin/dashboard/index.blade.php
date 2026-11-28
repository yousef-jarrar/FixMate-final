
@extends('layouts.app')

@section('title', __('لوحة الإدارة'))
@section('page_id', 'admin-dashboard')

@section('content')
@include('components.navigation.navbar')

<div class="container layout">
    @include('components.navigation.sidebars.admin')

    <main class="admin-overview">
        <div class="dash-title">
            <div>
                <span class="small muted">{{ __('لوحة الإدارة') }}</span>
                <h1>{{ __('نظرة عامة') }}</h1>
                <p class="muted">تابع الحجوزات والمدفوعات والطلبات التي تحتاج مراجعة.</p>
            </div>
            <a href="{{ route('admin.bookings.index') }}" class="admin-action-button btn btn-yellow" title="{{ __('إدارة الحجوزات') }}">
                <x-admin.action-icon name="calendar" />
                <span class="sr-only" data-admin-action-label>{{ __('إدارة الحجوزات') }}</span>
            </a>
        </div>

        
        <section class="admin-stat-grid fm-admin-metrics" aria-label="مؤشرات المنصة">
             <div class="admin-stat fm-admin-metric-featured">
                <span>{{ __('إجمالي المدفوعات') }}</span>
                <strong><bdi>{{ number_format($stats['paidAmount'], 2) }} JOD</bdi></strong>
                <small>قيمة المدفوعات المسجّلة بالدينار الأردني</small>
                <a href="{{ route('admin.payments.index') }}" class="admin-action-button admin-card-link" title="{{ __('عرض المدفوعات') }}">
                    <x-admin.action-icon name="payments" />
                    <span class="sr-only" data-admin-action-label>{{ __('عرض المدفوعات') }}</span>
                </a>
            </div>



            <div class="admin-stat fm-admin-metric-bookings">
                <span>إجمالي الحجوزات</span>
                <strong>{{ number_format($stats['bookings']) }}</strong>
                <small>جميع حالات الحجز</small>
                <a href="{{ route('admin.bookings.index') }}" class="admin-action-button admin-card-link" title="{{ __('عرض الحجوزات') }}">
                    <x-admin.action-icon name="calendar" />
                    <span class="sr-only" data-admin-action-label>{{ __('عرض الحجوزات') }}</span>
                </a>
            </div>

            <div class="admin-stat fm-admin-metric-applications">
                <span>طلبات الفنيين المعلقة</span>
                <strong>{{ number_format($stats['pendingVendors']) }}</strong>
                <small>بانتظار المراجعة</small>
                <a href="{{ route('admin.admin-applications') }}" class="admin-action-button admin-card-link" title="{{ __('مراجعة الطلبات') }}">
                    <x-admin.action-icon name="view" />
                    <span class="sr-only" data-admin-action-label>{{ __('مراجعة الطلبات') }}</span>
                </a>
            </div>

        </section>

        
        @php
            $peakBookings = max(1, ...$bookingChart['values']);
            $statusTotal = max(1, $statusChart['values']->sum());
            $statusLabels = [
                'pending' => 'بانتظار الرد', 'approved' => 'مقبول', 'awaiting_payment' => 'بانتظار الدفع',
                'paid' => 'مدفوع', 'confirmed' => 'مؤكد', 'in_progress' => 'قيد التنفيذ',
                'completed' => 'مكتمل', 'cancelled' => 'ملغى', 'refunded' => 'مسترد',
                'objection_pending' => 'اعتراض قيد المراجعة', 'rejected' => 'مرفوض', 'expired' => 'منتهي', 'closed' => 'مغلق',
            ];
        @endphp
        <section class="admin-chart-grid fm-admin-charts">
            <div class="panel">
                <div class="admin-section-heading">
                    <h3>{{ __('الحجوزات خلال آخر 7 أيام') }}</h3>
                </div>
                <p class="muted"><strong>{{ number_format(array_sum($bookingChart['values'])) }}</strong> حجز جديد خلال الفترة</p>
                <ul class="fm-admin-bars" aria-label="عدد الحجوزات الجديدة لكل يوم">
                    @foreach ($bookingChart['labels'] as $index => $day)
                        @php($count = $bookingChart['values'][$index])
                        <li style="--bar-size: {{ $count / $peakBookings * 100 }}%">
                            <bdi class="fm-bar-count">{{ $count }}</bdi>
                            <span class="fm-bar-track" aria-hidden="true"><span></span></span>
                            <time><bdi>{{ $day }}</bdi></time>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="panel">
                <div class="admin-section-heading">
                    <h3>{{ __('توزيع حالات الحجوزات') }}</h3>
                </div>
                <p class="muted">عدد الحجوزات حسب الحالة</p>
                <ul class="fm-admin-status-bars">
                    @forelse ($statusChart['labels'] as $index => $status)
                        @php($count = $statusChart['values'][$index])
                        <li style="--bar-size: {{ $count / $statusTotal * 100 }}%">
                            <span>{{ __($statusLabels[$status] ?? $status) }}</span>
                            <bdi>{{ $count }}</bdi>
                            <span class="fm-status-track" aria-hidden="true"><span></span></span>
                        </li>
                    @empty
                        <li>لا توجد حجوزات لعرضها.</li>
                    @endforelse
                </ul>
            </div>
        </section>

        
        <section class="admin-stat-grid fm-admin-metrics fm-admin-secondary" aria-label="الحسابات وطلبات الاسترداد">
            <div class="admin-stat fm-admin-metric-secondary">
                <span>إجمالي المستخدمين</span>
                <strong>{{ number_format($stats['users']) }}</strong>
                <small>جميع الحسابات</small>
                <a href="{{ route('admin.admin.Users') }}" class="admin-action-button admin-card-link" data-page="users" title="{{ __('عرض المستخدمين') }}">
                    <x-admin.action-icon name="users" />
                    <span class="sr-only" data-admin-action-label>{{ __('عرض المستخدمين') }}</span>
                </a>
            </div>
            <div class="admin-stat fm-admin-metric-secondary">
                <span>{{ __('الفنيون') }}</span>
                <strong>{{ number_format($stats['vendors']) }}</strong>
                <small>حسابات الفنيين</small>
                <a href="{{ route('admin.admin.Users', ['role' => 'vendor']) }}" class="admin-action-button admin-card-link" title="{{ __('عرض الفنيين') }}">
                    <x-admin.action-icon name="users" />
                    <span class="sr-only" data-admin-action-label>{{ __('عرض الفنيين') }}</span>
                </a>
            </div>
            <div class="admin-stat fm-admin-metric-secondary">
                <span>طلبات الاسترجاع المعلقة</span>
                <strong>{{ number_format($stats['pendingRefunds']) }}</strong>
                <small>تحتاج قرار الإدارة</small>
                <a href="{{ route('admin.refunds.index', ['status' => 'pending']) }}" class="admin-action-button admin-card-link" title="{{ __('عرض الاسترجاعات') }}">
                    <x-admin.action-icon name="view" />
                    <span class="sr-only" data-admin-action-label>{{ __('عرض الاسترجاعات') }}</span>
                </a>
            </div>
        </section>

        <section class="panel admin-section">
            <div class="admin-section-heading">
                    <h3>أحدث المستخدمين</h3>
                    <a href="{{ route('admin.admin.Users') }}" class="admin-action-button admin-section-link" data-page="users" title="{{ __('عرض المستخدمين') }}">
                        <x-admin.action-icon name="users" />
                        <span class="sr-only" data-admin-action-label>{{ __('عرض المستخدمين') }}</span>
                    </a>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('الاسم') }}</th>
                            <th>{{ __('البريد الإلكتروني') }}</th>
                            <th>الدور</th>
                            <th>تاريخ التسجيل</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestUsers as $user)
                            <tr>
                                <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->role }}</td>
                                <td>{{ $user->created_at?->format('Y-m-d') ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4">لا يوجد مستخدمون بعد.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        
        <div class="admin-feed-grid">
            @include('pages.admin.dashboard.partials.activity', ['title' => 'أحدث التقييمات', 'type' => 'reviews', 'entries' => $latestReviews])
            @include('pages.admin.dashboard.partials.activity', ['title' => 'أحدث طلبات الاسترجاع', 'type' => 'refunds', 'entries' => $latestRefunds])
        </div>

        <section class="panel admin-section">
            <div class="admin-section-heading">
                    <h3>أحدث طلبات انضمام الفنيين</h3>
                    <a href="{{ route('admin.admin-applications') }}" class="admin-action-button admin-section-link" title="{{ __('عرض الطلبات') }}">
                        <x-admin.action-icon name="view" />
                        <span class="sr-only" data-admin-action-label>{{ __('عرض الطلبات') }}</span>
                    </a>
                </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('الفني') }}</th>
                            <th>نوع العمل</th>
                            <th>{{ __('الحالة') }}</th>
                            <th>{{ __('تاريخ التقديم') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestVendorApplications as $application)
                            <tr>
                                <td>
                                    {{ $application->user?->first_name ?? '—' }}
                                    {{ $application->user?->last_name ?? '' }}
                                </td>
                                <td>{{ __($application->work_type) }}</td>
                                <td>{{ $application->application_status }}</td>
                                <td>
                                    {{ $application->applied_at
                                        ? \Carbon\Carbon::parse($application->applied_at)->format('Y-m-d')
                                        : '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4">لا توجد طلبات انضمام بعد.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

@include('components.navigation.footer')
@include('components.navigation.mobile-nav', ['mobileNavRole' => 'admin'])

@endsection
