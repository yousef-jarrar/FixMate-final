                <form method="GET" action="{{ route('admin.admin.Users') }}" class="admin-users-filters">

                    <div class="admin-filter-field admin-search-field">
                        <label for="userSearch">البحث عن مستخدم</label>

                        <input type="search" id="userSearch" name="search" value="{{ request('search') }}"
                            placeholder="ابحث بالاسم أو البريد الإلكتروني...">
                    </div>

                    <div class="admin-filter-field">
                        <label for="roleFilter">الدور</label>

                        <select id="roleFilter" name="role">
                            <option value="">جميع الأدوار</option>
                            <option value="customer" @selected(request('role') === 'customer')>
                                {{ __('عميل') }}
                            </option>
                            <option value="vendor" @selected(request('role') === 'vendor')>
                                {{ __('فني') }}
                            </option>
                            <option value="admin" @selected(request('role') === 'admin')>
                                أدمن
                            </option>
                        </select>
                    </div>

                    <div class="admin-filter-field">
                        <label for="genderFilter">{{ __('الجنس') }}</label>

                        <select id="genderFilter" name="gender">
                            <option value="">جميع الأجناس</option>
                            <option value="male" @selected(request('gender') === 'male')>
                                {{ __('ذكر') }}
                            </option>
                            <option value="female" @selected(request('gender') === 'female')>
                                {{ __('أنثى') }}
                            </option>
                        </select>
                    </div>

                    <div class="admin-filter-field">
                        <label for="statusFilter">{{ __('الحالة') }}</label>

                        <select id="statusFilter" name="status">
                            <option value="">{{ __('جميع الحالات') }}</option>
                            <option value="active" @selected(request('status') === 'active')>
                                فعال
                            </option>
                            <option value="inactive" @selected(request('status') === 'inactive')>
                                غير فعال
                            </option>
                        </select>
                    </div>

                    <div class="admin-filter-actions">
                        <button type="submit" class="admin-action-button btn btn-primary" title="{{ __('بحث') }}">
                            <x-admin.action-icon name="search" />
                            <span class="sr-only" data-admin-action-label>{{ __('بحث') }}</span>
                        </button>

                        <a href="{{ route('admin.admin.Users') }}" class="admin-action-button btn btn-outline" title="{{ __('إعادة ضبط') }}">
                            <x-admin.action-icon name="reset" />
                            <span class="sr-only" data-admin-action-label>{{ __('إعادة ضبط') }}</span>
                        </a>
                    </div>

                </form>
