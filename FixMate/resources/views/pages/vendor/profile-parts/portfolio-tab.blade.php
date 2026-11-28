    @if ($tab === 'portfolio')
    <section class="section" id="portfolio">
        <div class="section-head">
            <h2>{{ __('معرض الأعمال') }}</h2>
            @if ($ownProfile)
                <button type="button" class="btn btn-yellow" data-open-dialog="project-form">{{ __('إضافة مشروع') }}</button>
            @endif
        </div>
        @if (session('status'))<div class="notice" role="status">{{ session('status') }}</div>@endif
        <div class="grid">
            @forelse ($projects as $project)
                <a class="card portfolio-card" href="{{ route('vendor.portfolio.show', $project->id) }}">
                    @if ($coverUrl = $project->coverImage?->displayUrl())
                        <img class="portfolio-cover" src="{{ $coverUrl }}" alt="" width="800" height="600" loading="lazy">
                    @endif
                    <div class="card-body">
                        <h3>{{ __($project->name) }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit($project->description, 110) }}</p>
                        @if ($project->completion_date)<time datetime="{{ $project->completion_date }}">{{ $project->completion_date }}</time>@endif
                        @if ($project->project_price !== null)<strong class="price">{{ number_format($project->project_price, 2) }} {{ __('د.أ') }}</strong>@endif
                        <span class="btn btn-outline btn-sm portfolio-details">عرض التفاصيل</span>
                    </div>
                </a>
            @empty
                <p class="muted">لا توجد أعمال سابقة.</p>
            @endforelse
        </div>
        {{ $projects->fragment('portfolio')->onEachSide(1)->links('components.shared.pager') }}
    </section>
    @endif
