@extends('layouts.app')
@section('title', __('الإلغاءات'))
@section('page_id', 'admin-cancellations')

@section('content')
    @include('components.navigation.navbar')

    <div class="container layout">
        @include('components.navigation.sidebars.admin')

        <div>
            <div class="dash-title">
                <div>
                    <span class="small muted">{{ __('لوحة الإدارة') }}</span>
                    <h1>{{ __('الإلغاءات') }}</h1>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success" style="background: #e6f9e6; color: #1e7e34; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="panel" style="background: var(--surface); border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <h3 style="margin-top: 0; margin-bottom: 6px;">{{ __('سجل الحجوزات الملغاة') }}</h3>
                <p class="muted" style="margin-top: 0; margin-bottom: 20px;">يمكن إلغاء الحجز المدفوع خلال أول ساعتين من الدفع. عند الإلغاء، غرامة العميل 30٪ إذا ألغى العميل، وغرامة الفني 15٪ إذا ألغى الفني.</p>

                <div class="table-wrap">
                    <table style="width: 100%; border-collapse: collapse; text-align: right;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--line); color: var(--muted); font-size: 0.9rem;">
                                <th style="padding: 14px 10px;">{{ __('الرقم') }}</th>
                                <th style="padding: 14px 10px;">{{ __('الخدمة') }}</th>
                                <th style="padding: 14px 10px;">{{ __('العميل') }}</th>
                                <th style="padding: 14px 10px;">{{ __('تاريخ الحجز') }}</th>
                                <th style="padding: 14px 10px;">الملغي</th>
                                <th style="padding: 14px 10px;">تاريخ الإلغاء</th>
                                <th style="padding: 14px 10px;">الغرامة</th>
                                <th style="padding: 14px 10px;">{{ __('الإجراء') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cancellations as $cancellation)
                                <tr style="border-bottom: 1px solid #f8fafc; font-size: 0.92rem;">
                                    <td style="padding: 16px 10px; color: var(--muted);">
                                        {{ $loop->iteration + ($cancellations->currentPage() - 1) * $cancellations->perPage() }}
                                    </td>
                                    
                                    <td style="padding: 16px 10px; font-weight: bold; color: var(--ink);">
                                        {{ $cancellation->service_name ?? 'خدمة غير محددة' }}
                                        <div style="font-size: 0.8rem; color: var(--muted); font-weight: normal;">
                                            {{ number_format($cancellation->original_price, 2) }} {{ __('د.أ') }}
                                        </div>
                                    </td>

                                    <td style="padding: 16px 10px; color: var(--ink-2);">
                                        {{ $cancellation->customer->name ?? trim(($cancellation->customer->first_name ?? '') . ' ' . ($cancellation->customer->last_name ?? '')) ?: 'عميل غير مسجل' }}
                                    </td>

                                    <td style="padding: 16px 10px; color: var(--muted);">
                                        {{ optional($cancellation->booking_date)->format('Y-m-d') ?? '—' }}
                                    </td>

                                    <td style="padding: 16px 10px;">
    @if($cancellation->cancelled_by == $cancellation->customer_id)
        <span style="background: #e0f2fe; color: #0369a1; padding: 3px 10px; border-radius: 6px; font-size: 0.82rem; font-weight: bold;">
            {{ __('العميل') }}
        </span>
    @elseif($cancellation->cancelledByUser)
        <span style="background: #fef3c7; color: #b45309; padding: 3px 10px; border-radius: 6px; font-size: 0.82rem; font-weight: bold;">
        {{ __('الفني') }}
        </span>
    @else
        <span style="color: #94a3b8;">—</span>
    @endif
</td>

                                    <td style="padding: 16px 10px; color: var(--muted); font-size: 0.85rem;">
                                        {{ optional($cancellation->cancelled_at)->format('Y-m-d H:i') ?? '—' }}
                                    </td>

                                    <td style="padding: 16px 10px; font-weight: bold; color: {{ $cancellation->cancellation_penalty > 0 ? '#dc2626' : '#64748b' }};">
                                        <bdi>{{ number_format($cancellation->cancellation_penalty, 2) }}</bdi> د.أ
                                    </td>

                                    <td style="padding: 16px 10px;">
                                        <a class="admin-action-button btn btn-outline btn-sm" href="{{ route('admin.bookings.show', $cancellation) }}" title="{{ __('عرض الحجز') }}">
                                            <x-admin.action-icon name="calendar" />
                                            <span class="sr-only" data-admin-action-label>{{ __('عرض الحجز') }}</span>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" style="text-align: center; padding: 35px; color: #94a3b8;">
                                        لا توجد أي حجوزات ملغاة حتى الآن.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($cancellations->hasPages())
                    <div style="display: flex; justify-content: center; align-items: center; gap: 15px; margin-top: 25px;">
                        @if ($cancellations->onFirstPage())
                            <span style="padding: 6px 14px; border: 1px solid #e2e8f0; border-radius: 6px; color: var(--line-strong); cursor: not-allowed; font-size: 0.85rem;">
                                &laquo; السابق
                            </span>
                        @else
                            <a href="{{ $cancellations->previousPageUrl() }}" style="padding: 6px 14px; border: 1px solid var(--line-strong); border-radius: 6px; color: var(--ink); text-decoration: none; font-size: 0.85rem; background: var(--surface);">
                                &laquo; السابق
                            </a>
                        @endif

                        <span style="font-size: 0.85rem; color: var(--muted); font-weight: bold;">
                            صفحة {{ $cancellations->currentPage() }} من {{ $cancellations->lastPage() }}
                        </span>

                        @if ($cancellations->hasMorePages())
                            <a href="{{ $cancellations->nextPageUrl() }}" style="padding: 6px 14px; border: 1px solid var(--line-strong); border-radius: 6px; color: var(--ink); text-decoration: none; font-size: 0.85rem; background: var(--surface);">
                                التالي &raquo;
                            </a>
                        @else
                            <span style="padding: 6px 14px; border: 1px solid #e2e8f0; border-radius: 6px; color: var(--line-strong); cursor: not-allowed; font-size: 0.85rem;">
                                التالي &raquo;
                            </span>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    @include('components.navigation.footer')
    @include('components.navigation.mobile-nav', ['mobileNavRole' => 'admin'])
@endsection
