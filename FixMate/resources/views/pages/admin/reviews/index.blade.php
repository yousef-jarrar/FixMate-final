@extends('layouts.app')
@section('title', __('التقييمات'))
@section('page_id', 'admin-reviews')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@section('content')
    @include('components.navigation.navbar')

    <div class="container layout">
        @include('components.navigation.sidebars.admin')

        <div>
            
            <div class="dash-title">
                <div>
                    <span class="small muted">{{ __('لوحة الإدارة') }}</span>
                    <h1>{{ __('التقييمات') }}</h1>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success" style="background: #e6f9e6; color: #1e7e34; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                    {{ session('success') }}
                </div>
            @endif

            
            <div class="panel" style="background: var(--surface); border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <h3 style="margin-top: 0; margin-bottom: 6px;">{{ __('التقييمات') }}</h3>
                <p class="muted" style="margin-top: 0; margin-bottom: 20px;">مراجعة التقييمات وحذف المخالف منها أو تغيير حالة ظهوره.</p>

                <div class="table-wrap">
                    <table style="width: 100%; border-collapse: collapse; text-align: right;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--line); color: var(--muted); font-size: 0.9rem;">
                                <th style="padding: 14px 10px;">{{ __('الرقم') }}</th>
                                <th style="padding: 14px 10px;">{{ __('العميل') }}</th>
                                <th style="padding: 14px 10px;">{{ __('الفني') }}</th>
                                <th style="padding: 14px 10px;">{{ __('التقييم') }}</th>
                                <th style="padding: 14px 10px;">التعليق</th>
                                <th style="padding: 14px 10px;">{{ __('الحالة') }}</th>
                                <th style="padding: 14px 10px;">{{ __('الإجراء') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reviews as $review)
                                <tr style="border-bottom: 1px solid #f8fafc; font-size: 0.92rem;">
                                    <td style="padding: 16px 10px; color: var(--muted);">
                                        {{ $loop->iteration + ($reviews->currentPage() - 1) * $reviews->perPage() }}
                                    </td>
                                    <td style="padding: 16px 10px; font-weight: 500;">
                                        {{ $review->reviewer->first_name  ?? 'مستخدم محذوف' }}
                                        {{ $review->reviewer->last_name  ?? 'مستخدم محذوف' }}
                                    </td>
                                    <td style="padding: 16px 10px; color: var(--ink-2);">
                                        {{ $review->reviewedUser->first_name  ?? 'فني محذوف' }}
                                        {{ $review->reviewedUser->last_name  ?? 'فني محذوف' }}
                                    </td>
                                    <td style="padding: 16px 10px;">
                                        <span style="color: #f59e0b; font-weight: bold; letter-spacing: 1px;">
                                            {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                                        </span>
                                    </td>
                                    <td style="padding: 16px 10px; color: var(--muted); max-width: 260px;">
                                        <div>{{ $review->comment ?? 'لا يوجد تعليق' }}</div>
                                    </td>
                                    <td style="padding: 16px 10px;">
                                        @if($review->is_active)
                                            <span style="background: #dcfce7; color: #15803d; padding: 4px 16px; border-radius: 9999px; font-size: 0.82rem; font-weight: bold; display: inline-block;">
                                                فعال
                                            </span>
                                        @else
                                            <span style="background: #fee2e2; color: #b91c1c; padding: 4px 16px; border-radius: 9999px; font-size: 0.82rem; font-weight: bold; display: inline-block;">
                                                معطل
                                            </span>
                                        @endif
                                    </td>
                                    <td style="padding: 16px 10px;">
                                        <div style="display: flex; gap: 8px; align-items: center;">
                                                 
<form action="{{ route('admin.reviews.update', $review->id) }}" method="POST" style="margin: 0;">
    @csrf
    @method('PUT')
    <input type="hidden" name="is_active" value="{{ $review->is_active ? '0' : '1' }}">
    <button type="submit" 
        title="{{ $review->is_active ? 'إخفاء التقييم' : 'تفعيل وإظهار التقييم' }}" class="admin-action-button btn btn-outline" aria-label="{{ $review->is_active ? 'إخفاء التقييم' : 'تفعيل وإظهار التقييم' }}">
        <x-admin.action-icon name="view" />
    </button>
</form>

                                            
                                            <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" style="margin: 0;" data-confirm-review-delete>
    @csrf
    @method('DELETE')
    <button type="submit" title="{{ __('حذف') }}" class="admin-action-button btn btn-danger" aria-label="{{ __('حذف') }}">
        <x-admin.action-icon name="delete" />
    </button>
</form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 35px; color: #94a3b8;">
                                        لا توجد تقييمات مسجلة في النظام حتى الآن.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

               @if ($reviews->hasPages())
    <div style="display: flex; justify-content: center; align-items: center; gap: 15px; margin-top: 25px;">
        
        
        @if ($reviews->onFirstPage())
            <span style="padding: 6px 14px; border: 1px solid #e2e8f0; border-radius: 6px; color: var(--line-strong); cursor: not-allowed; font-size: 0.85rem;">
                &laquo; السابق
            </span>
        @else
            <a href="{{ $reviews->previousPageUrl() }}" style="padding: 6px 14px; border: 1px solid var(--line-strong); border-radius: 6px; color: var(--ink); text-decoration: none; font-size: 0.85rem; background: var(--surface);">
                &laquo; السابق
            </a>
        @endif

        <span style="font-size: 0.85rem; color: var(--muted); font-weight: bold;">
            صفحة {{ $reviews->currentPage() }} من {{ $reviews->lastPage() }}
        </span>

        
        @if ($reviews->hasMorePages())
            <a href="{{ $reviews->nextPageUrl() }}" style="padding: 6px 14px; border: 1px solid var(--line-strong); border-radius: 6px; color: var(--ink); text-decoration: none; font-size: 0.85rem; background: var(--surface);">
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
