                    <table class="admin-users-table">
                        <thead>
                            <tr>
                                <th>{{ __('الرقم') }}</th>
                                <th>{{ __('الاسم') }}</th>
                                <th>{{ __('الحالة') }}</th>
                                <th>{{ __('الجنس') }}</th>
                                <th>الإيميل</th>
                                <th>الصلاحيات</th>
                                <th>{{ __('الإجراء') }}</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>{{ $users->firstItem() + $loop->index }}</td>

                                    <td>
                                        <a href="{{ route('users.profile.show', $user) }}"> {{ $user->first_name }}
                                            {{ $user->last_name }}</a>
                                    </td>

                                    <td>
                                        <span
                                            class="user-status {{ $user->status === 'active' ? 'status-active' : 'status-inactive' }}">
                                            {{ $user->status === 'active' ? 'فعال' : 'غير فعال' }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $user->gender === 'male' ? __('ذكر') : __('أنثى') }}
                                    </td>

                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->role === "customer" ? __('عميل') : ($user->role === 'admin' ? 'ادمين' : __('فني')) }}
                                    </td>
                                    <td>
                                        <div class="user-actions">

                                            
                                            <button type="button"
                                                class="admin-action-button action-btn {{ $user->status === 'active' ? 'deactivate-btn' : 'activate-btn' }}"
                                                aria-label="{{ $user->status === 'active' ? 'تعطيل المستخدم' : 'تفعيل المستخدم' }}"
                                                title="{{ $user->status === 'active' ? 'تعطيل المستخدم' : 'تفعيل المستخدم' }}"
                                                data-id="{{ $user->id }}"
                                                data-name="{{ $user->first_name }} {{ $user->last_name }}"
                                                data-status="{{ $user->status }}" data-user-status>
                                                <x-admin.action-icon name="power" />
                                            </button>

                                            
                                            <button type="button" class="admin-action-button action-btn delete-btn" aria-label="حذف المستخدم"
                                                title="حذف المستخدم" data-id="{{ $user->id }}"
                                                data-name="{{ $user->first_name }} {{ $user->last_name }}"
                                                data-user-delete>
                                                <x-admin.action-icon name="delete" />
                                            </button>

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="7" class="empty-users">
                                        لا يوجد مستخدمون حاليًا
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
