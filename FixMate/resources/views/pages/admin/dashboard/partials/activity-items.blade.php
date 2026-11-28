@forelse ($entries as $entry)
    <article class="admin-feed-item">
        <div class="admin-feed-top">
            @if ($type === 'reviews')
                <strong>{{ $entry->reviewer?->first_name ?? 'مستخدم' }} {{ $entry->reviewer?->last_name }}</strong>
                <span class="admin-rating" aria-label="{{ $entry->rating }} من 5">★ {{ $entry->rating }}/5</span>
            @else
                <strong>طلب #{{ $entry->id }}</strong>
                <span class="admin-status">{{ ['pending' => __('قيد المراجعة'), 'accepted' => 'مقبول', 'rejected' => __('مرفوض')][$entry->status] ?? $entry->status }}</span>
            @endif
        </div>
        @if ($type === 'reviews')
            <p>{{ $entry->comment ?: 'تقييم بدون تعليق' }}</p>
            <small class="muted">للمستخدم {{ $entry->reviewedUser?->first_name ?? '—' }} {{ $entry->reviewedUser?->last_name }} · {{ $entry->created_at?->format('Y-m-d') ?? '—' }}</small>
        @else
            <p>{{ $entry->reason }}</p>
            <small class="muted">{{ $entry->customer?->first_name ?? '—' }} {{ $entry->customer?->last_name }} · الحجز #{{ $entry->booking_id }} · {{ $entry->created_at?->format('Y-m-d') ?? '—' }}</small>
        @endif
    </article>
@empty
    <p class="muted">{{ $type === 'reviews' ? 'لا توجد تقييمات بعد.' : 'لا توجد طلبات استرجاع بعد.' }}</p>
@endforelse
