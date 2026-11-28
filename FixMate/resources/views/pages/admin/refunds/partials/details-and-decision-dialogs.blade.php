            @foreach ($refunds ?? [] as $refund)
                @php
                    $booking = $refund->booking;
                    $customer = $refund->customer;
                    $vendor = $booking?->vendorService?->vendor;

                    $amount = (float) ($booking?->payment?->amount ?? $booking?->original_price ?? 0);

                    $customerRefund = $amount * 0.70;
                    $vendorAcceptedShare = $amount * 0.15;
                    $platformShare = $amount * 0.15;
                    $vendorNormalShare = $amount * 0.85;
                @endphp

                <dialog
                    id="refund-details-{{ $refund->id }}"
                    class="panel refund-dialog"
                    aria-labelledby="refund-title-{{ $refund->id }}"
                >
                    <div class="section-head">
                        <div>
                            <span class="small muted">
                                تفاصيل طلب الاسترداد
                            </span>

                            <h2 id="refund-title-{{ $refund->id }}">
                                الطلب #{{ $refund->id }}
                            </h2>
                        </div>

                        <button
                            type="button"
                            class="admin-action-button btn btn-outline"
                            data-close-refund
                         title="{{ __('إغلاق') }}">
                            <x-admin.action-icon name="close" />
                            <span class="sr-only" data-admin-action-label>{{ __('إغلاق') }}</span>
                        </button>
                    </div>

                    <div class="refund-details-content">

                        
                        <section>
                            <h3>معلومات الحجز</h3>

                            <div class="refund-info-grid">
                                <p>
                                    <span class="muted">{{ __('رقم الحجز') }}</span>
                                    <strong>#{{ $booking?->id ?? '—' }}</strong>
                                </p>

                                <p>
                                    <span class="muted">{{ __('الخدمة') }}</span>
                                    <strong>
                                        {{ $booking?->service_name ?? $booking?->vendorService?->service?->name ?? '—' }}
                                    </strong>
                                </p>

                                <p>
                                    <span class="muted">{{ __('العميل') }}</span>
                                    <strong>
                                        {{ $customer?->first_name }}
                                        {{ $customer?->last_name }}
                                    </strong>
                                </p>

                                <p>
                                    <span class="muted">{{ __('مقدم الخدمة') }}</span>
                                    <strong>
                                        {{ $vendor?->first_name }}
                                        {{ $vendor?->last_name }}
                                    </strong>
                                </p>

                                <p>
                                    <span class="muted">مبلغ الحجز</span>
                                    <strong>
                                        {{ number_format($amount, 2) }} {{ __('د.أ') }}
                                    </strong>
                                </p>

                                <p>
                                    <span class="muted">تاريخ إكمال الخدمة</span>
                                    <strong>
                                        {{ $booking?->completed_at?->format('Y/m/d H:i') ?? '—' }}
                                    </strong>
                                </p>

                                <p>
                                    <span class="muted">تاريخ تقديم الاعتراض</span>
                                    <strong>
                                        {{ $refund->created_at?->format('Y/m/d H:i') ?? '—' }}
                                    </strong>
                                </p>

                                <p>
                                    <span class="muted">{{ __('حالة الطلب') }}</span>
                                    <strong>
                                        {{ $statusLabels[$refund->status] ?? $refund->status }}
                                    </strong>
                                </p>
                            </div>
                        </section>

                        <hr>

                        
                        <section>
                            <h3>{{ __('سبب الاعتراض') }}</h3>

                            <p>
                                {{ $refund->reason ?: 'لم يتم تقديم سبب.' }}
                            </p>
                        </section>

                        
                        <section>
                            <h3>الإثباتات المرفقة</h3>

                            @if ($refund->evidence_path)
                                <a
                                    href="{{ route(request()->attributes->has('admin.page_url') ? 'api.admin.refunds.evidence' : 'admin.refunds.evidence', $refund) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="admin-action-button btn btn-outline"
                                 title="{{ __('عرض الإثبات المرفق') }}">
                                    <x-admin.action-icon name="file" />
                                    <span class="sr-only" data-admin-action-label>{{ __('عرض الإثبات المرفق') }}</span>
                                </a>
                            @else
                                <p class="muted">
                                    لا توجد إثباتات مرفقة بهذا الطلب.
                                </p>
                            @endif
                        </section>

                        <hr>

                        
                        <section>
                            <h3>التوزيع المالي عند اتخاذ القرار</h3>

                            @if ($refund->is_no_show)
                                <p>هذا بلاغ عدم حضور. عند قبوله يُردّ كامل العربون <bdi>{{ number_format($amount, 2) }} JOD</bdi>. عند رفضه يعود الحجز إلى مؤكد.</p>
                            @else
                            <div class="refund-financial-grid">
                                <div class="panel">
                                    <h4>في حال قبول الاعتراض</h4>

                                    <p>
                                        استرداد العميل (70%):
                                        <strong>
                                            {{ number_format($customerRefund, 2) }} {{ __('د.أ') }}
                                        </strong>
                                    </p>

                                    <p>
                                        حصة مقدم الخدمة (15%):
                                        <strong>
                                            {{ number_format($vendorAcceptedShare, 2) }} {{ __('د.أ') }}
                                        </strong>
                                    </p>

                                    <p>
                                        حصة المنصة (15%):
                                        <strong>
                                            {{ number_format($platformShare, 2) }} {{ __('د.أ') }}
                                        </strong>
                                    </p>
                                </div>

                                <div class="panel">
                                    <h4>في حال رفض الاعتراض</h4>

                                    <p>
                                        حصة مقدم الخدمة (85%):
                                        <strong>
                                            {{ number_format($vendorNormalShare, 2) }} {{ __('د.أ') }}
                                        </strong>
                                    </p>

                                    <p>
                                        حصة المنصة (15%):
                                        <strong>
                                            {{ number_format($platformShare, 2) }} {{ __('د.أ') }}
                                        </strong>
                                    </p>
                                </div>
                            </div>

                            <p class="small muted">
                                يتم احتساب النسب من المبلغ المدفوع.
                                تبقى مستحقات مقدم الخدمة معلقة حتى اتخاذ
                                القرار بشأن الاعتراض.
                            </p>
                            @endif
                        </section>

                        
                        @if ($refund->status === 'pending')
                            <div class="moderation-actions">
                                <button
                                    type="button"
                                    class="admin-action-button btn btn-yellow"
                                    data-refund-confirm="{{ $refund->id }}"
                                    data-decision="accepted"
                                 title="{{ __('قبول الاعتراض') }}">
                                    <x-admin.action-icon name="check" />
                                    <span class="sr-only" data-admin-action-label>{{ __('قبول الاعتراض') }}</span>
                                </button>

                                <button
                                    type="button"
                                    class="admin-action-button btn btn-danger"
                                    data-refund-confirm="{{ $refund->id }}"
                                    data-decision="rejected"
                                 title="{{ __('رفض الاعتراض') }}">
                                    <x-admin.action-icon name="close" />
                                    <span class="sr-only" data-admin-action-label>{{ __('رفض الاعتراض') }}</span>
                                </button>
                            </div>
                        @else
                            <div class="notice">
                                تمت مراجعة هذا الاعتراض واتخاذ القرار.
                            </div>

                            @if ($refund->reviewed_at)
                                <p class="small muted">
                                    تاريخ القرار:
                                    {{ $refund->reviewed_at->format('Y/m/d H:i') }}
                                </p>
                            @endif
                            @if ($refund->refund_amount !== null)
                                <p class="small muted">مبلغ الاسترداد: <bdi>{{ number_format($refund->refund_amount, 2) }}</bdi> د.أ</p>
                            @endif
                        @endif
                    </div>
                </dialog>

                
                @if ($refund->status === 'pending')
                    <dialog
                        id="refund-confirm-{{ $refund->id }}"
                        @if ($refund->is_no_show) data-no-show @endif
                        class="panel refund-dialog refund-confirm-dialog"
                        aria-labelledby="refund-confirm-title-{{ $refund->id }}"
                    >
                        <h2 id="refund-confirm-title-{{ $refund->id }}">
                            تأكيد القرار
                        </h2>

                        <p data-confirm-message>
                            هل أنت متأكد من اتخاذ هذا القرار؟
                        </p>

                        <p class="small muted">
                            رقم طلب الاسترداد: #{{ $refund->id }}
                        </p>

                        <div class="moderation-actions">
                            <button
                                type="button"
                                class="admin-action-button btn btn-outline"
                                data-close-refund
                             title="{{ __('رجوع') }}">
                                <x-admin.action-icon name="previous" />
                                <span class="sr-only" data-admin-action-label>{{ __('رجوع') }}</span>
                            </button>

                            <form method="POST"
                                  action="{{ route('admin.refunds.decide', $refund) }}"
                                  data-refund-decision-form>
                                @csrf
                                <input type="hidden" name="decision" value="" data-refund-decision-input>
                                <button type="submit" class="admin-action-button btn btn-yellow" data-confirm-final title="{{ __('تأكيد') }}">
                                    <x-admin.action-icon name="check" />
                                    <span class="sr-only" data-admin-action-label>{{ __('تأكيد') }}</span>
                                </button>
                            </form>
                        </div>
                    </dialog>
                @endif
            @endforeach
