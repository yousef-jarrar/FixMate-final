@extends('layouts.app')

@section('title', __('المستخدمون'))
@section('page_id', 'admin-users')

@section('content')

    @include('components.navigation.navbar')

    <div class="container layout">

        @include('components.navigation.sidebars.admin')

        <div>
            <div class="dash-title">
                <div>
                    <span class="small muted">{{ __('لوحة الإدارة') }}</span>
                    <h1>{{ __('المستخدمون') }}</h1>
                </div>

                <span class="demo">{{ __('بيانات تجريبية') }}</span>
            </div>


            @if (session('success'))
                <div class="admin-alert admin-alert-success" role="status">
                    <span class="admin-alert-icon">✓</span>
                    <div>
                        <strong>تمت العملية بنجاح</strong>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="admin-alert admin-alert-error" role="alert">
                    <span class="admin-alert-icon">!</span>
                    <div>
                        <strong>حدث خطأ</strong>
                        <p>{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="admin-alert admin-alert-error" role="alert">
                    <span class="admin-alert-icon">!</span>
                    <div>
                        <strong>يرجى مراجعة الأخطاء التالية</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif


            <div class="panel">
                <h3>{{ __('المستخدمون') }}</h3>
                <p>إدارة حسابات العملاء والفنيين وحالة الحساب.</p>

                @include('pages.admin.users.partials.filters')

                <div class="table-wrap">
                    @include('pages.admin.users.partials.table')
                </div>
                {{ $users->onEachSide(1)->links('components.shared.pager') }}


                <div id="statusUserModal" class="user-modal" role="dialog" aria-modal="true"
                    aria-labelledby="statusUserTitle" hidden>
                    <div class="user-modal-content">
                        <div class="user-modal-header">
                            <h3 id="statusUserTitle">تأكيد تغيير حالة المستخدم</h3>
                            <button type="button" class="admin-action-button modal-close" aria-label="{{ __('إغلاق') }}"
                                data-user-close="statusUserModal" title="{{ __('إغلاق') }}">
                                <x-admin.action-icon name="close" />
                                <span class="sr-only" data-admin-action-label>{{ __('إغلاق') }}</span>
                            </button>
                        </div>
                        <p>هل أنت متأكد من <strong id="statusUserAction"></strong> المستخدم
                            <strong id="statusUserName"></strong>؟
                        </p>
                        <form id="statusUserForm" data-action-template="{{ route('admin.users.toggle-status', ['user' => '__USER_ID__']) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" id="statusUserValue">
                            <input type="hidden" name="user_id" id="statusUserId">
                            <div class="modal-actions">
                                <button type="button" class="admin-action-button btn btn-outline"
                                    data-user-close="statusUserModal" title="{{ __('إلغاء') }}">
                                    <x-admin.action-icon name="close" />
                                    <span class="sr-only" data-admin-action-label>{{ __('إلغاء') }}</span>
                                </button>
                                <button type="submit" id="confirmStatusUserButton" class="admin-action-button btn btn-primary" title="{{ __('تأكيد') }}">
                                    <x-admin.action-icon name="check" />
                                    <span class="sr-only" data-admin-action-label>{{ __('تأكيد') }}</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                
                <div id="deleteUserModal" class="user-modal" role="dialog" aria-modal="true"
                    aria-labelledby="deleteUserTitle" hidden>

                    <div class="user-modal-content">

                        <div class="user-modal-header">
                            <h3 id="deleteUserTitle">تأكيد حذف المستخدم</h3>

                            <button type="button" class="admin-action-button modal-close" aria-label="{{ __('إغلاق') }}"
                                data-user-close="deleteUserModal" title="{{ __('إغلاق') }}">
                                <x-admin.action-icon name="close" />
                                <span class="sr-only" data-admin-action-label>{{ __('إغلاق') }}</span>
                            </button>
                        </div>

                        <p>
                            هل أنت متأكد من رغبتك في حذف المستخدم
                            <strong id="deleteUserName"></strong>؟
                        </p>

                        <form id="deleteUserForm" data-action-template="{{ route('admin.users.destroy', ['user' => '__USER_ID__']) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <div class="modal-actions">
                                <button type="button" class="admin-action-button btn btn-outline" data-user-close="deleteUserModal" title="{{ __('إلغاء') }}">
                                    <x-admin.action-icon name="close" />
                                    <span class="sr-only" data-admin-action-label>{{ __('إلغاء') }}</span>
                                </button>

                                <button type="submit" class="admin-action-button btn btn-danger" title="{{ __('تأكيد الحذف') }}">
                                    <x-admin.action-icon name="delete" />
                                    <span class="sr-only" data-admin-action-label>{{ __('تأكيد الحذف') }}</span>
                                </button>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    @include('components.navigation.footer')
    @include('components.navigation.mobile-nav', ['mobileNavRole' => 'admin'])


@endsection
