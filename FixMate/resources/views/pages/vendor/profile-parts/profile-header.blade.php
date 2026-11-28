    <header class="technician-hero">
        <x-account.account-picture :account="$profile" class="technician-avatar" aria-hidden="true" />
        <div class="technician-heading">
            @if ($profile->application_status === 'approved')<span class="pill yellow">{{ __('فني معتمد') }}</span>@endif
            <h1>{{ $profile->first_name }} {{ $profile->last_name }}</h1>
            <p class="technician-trade">{{ __($profile->work_type) }}</p>
            @if ($ownProfile && $profile->application_status !== 'approved')
                <a class="btn btn-outline btn-sm" href="{{ route('vendor.apply') }}">{{ __('حالة طلب الانضمام') }}</a>
            @endif
            <p>{{ $profile->bio }}</p>
            <ul class="profile-facts">
                <li>{{ $profile->location }}</li>
                <li>{{ $profile->experience_years }} سنوات خبرة</li>
                @if ($rating !== null)
                    @php
                        $profileStars = max(0, min(5, (int) round($rating)));
                    @endphp
                    <li class="rating-display" aria-label="{{ number_format((float) $rating, 1) }} من 5">{{ str_repeat('★', $profileStars).str_repeat('☆', 5 - $profileStars) }}</li>
                @endif
            </ul>
            @if ($ownProfile)
                @include('components.account.account-picture-editor')
                @include('components.account.account-details-editor', ['vendorDetails' => $profile])
            @endif
        </div>
    </header>
