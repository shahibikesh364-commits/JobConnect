<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <x-favicon />
    <title>JobConnect - Find Jobs</title>
    @vite(['resources/css/jobs/index.css', 'resources/css/shared/notifications.css', 'resources/js/app.js'])
</head>

<body class="jobs-list-page">
    <div class="dashboard-shell">
        <x-job-seeker-sidebar active="jobs" />

        <div class="dashboard-main">
            <header class="topbar">
                <div class="opportunity-summary" aria-live="polite">
                    <span class="opportunity-summary-icon" aria-hidden="true">▤</span>
                    <span class="opportunity-summary-copy">
                        <strong>
                            {{ $jobs->total() }}
                            {{ \Illuminate\Support\Str::plural('open role', $jobs->total()) }} found
                        </strong>
                        <small>Use the filters below to find the right fit</small>
                    </span>
                </div>
                <div class="topbar-actions">
                    @auth
                        <x-notification-bell />
                    @endauth
                    <x-theme-toggle />
                    <x-job-seeker-profile-menu />
                </div>
            </header>

            <main class="jobs-dashboard">
                <div class="dashboard-heading">
                    <div>
                        <p class="eyebrow"><span aria-hidden="true">✦</span> YOUR JOB SEARCH</p>
                        <h1>Find your next opportunity</h1>

                        <p class="heading-subtitle">
                            Find roles that fit your skills and goals.
                        </p>
                        <a class="jobs-hero-button" href="#job-search">Explore jobs <span
                                aria-hidden="true">↓</span></a>
                    </div>
                </div>
                <div id="job-results">

                    {{-- Position, company, location, job type, and sorting filters --}}
                    <form class="filter-form" id="job-search" method="GET" action="{{ route('jobs.index') }}">
                        <div class="filter-field">
                            <label for="search">Position or company</label>
                            <input type="search" id="search" name="search" value="{{ $search ?? '' }}"
                                placeholder="e.g. Designer or Acme">
                        </div>

                        <div class="filter-field">
                            <label for="location">Location</label>
                            <input type="text" id="location" name="location" value="{{ $location ?? '' }}"
                                placeholder="e.g. Kathmandu">
                        </div>

                        <div class="filter-field">
                            <label for="job_type">Job type</label>
                            <select id="job_type" name="job_type">
                                <option value="">All job types</option>

                                @foreach (['Full-time', 'Part-time', 'Internship', 'Remote', 'Contract'] as $type)
                                    <option value="{{ $type }}" @selected(($jobType ?? '') === $type)>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-field">
                            <label for="sort">Sort by</label>
                            <select id="sort" name="sort">
                                <option value="newest" @selected(($sort ?? 'newest') === 'newest')>
                                    Newest first
                                </option>

                                <option value="oldest" @selected(($sort ?? 'newest') === 'oldest')>
                                    Oldest first
                                </option>
                            </select>
                        </div>

                        <div class="filter-actions">
                            <button type="submit">Apply filters</button>
                            <a href="{{ route('jobs.index') }}">Clear filters</a>
                        </div>
                    </form>

                    {{-- Search results summary --}}
                    @if (!empty($search) || !empty($location) || !empty($jobType) || ($sort ?? 'newest') !== 'newest')
                        <div class="results-summary">
                            <span>
                                {{ $jobs->total() }}
                                {{ \Illuminate\Support\Str::plural('job', $jobs->total()) }} found
                            </span>

                            <a href="{{ route('jobs.index') }}">Clear filters</a>
                        </div>
                    @endif

                    {{-- Job cards --}}
                    <section class="job-grid" aria-label="Open jobs">
                        @forelse ($jobs as $job)
                            @php
                                $logoPath = $job->employer?->employerSetting?->company_logo;
                                $logoUrl = $logoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($logoPath)
                                    ? \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath)
                                    : null;
                                $canApply = $job->status === 'open' && !($job->application_deadline?->lt(today()) ?? false);
                                $isRemote = $job->job_type === 'Remote'
                                    || str_contains(strtolower($job->location ?? ''), 'remote');
                                $isSaved = in_array($job->id, $savedJobIds);
                            @endphp
                            <article class="job-card">
                                <div class="card-heading">
                                    <span class="company-avatar" aria-hidden="true">
                                        @if ($logoUrl)
                                            <img src="{{ $logoUrl }}" alt="">
                                        @else
                                            {{ strtoupper(substr($job->company_name ?: 'J', 0, 1)) }}
                                        @endif
                                    </span>

                                    <div class="card-title-block">
                                        <h2>{{ $job->title }}</h2>
                                        <p class="company-name">{{ $job->company_name }}</p>
                                    </div>

                                    <div class="card-heading-actions">
                                        <span class="job-status {{ $canApply ? 'is-open' : 'is-closed' }}">
                                            {{ $canApply ? 'Open' : 'Closed' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="job-information{{ $job->application_deadline ? ' has-deadline' : '' }}">
                                    <span class="job-fact location-fact">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.25"/></svg>
                                        <span class="job-fact-copy"><small>Location</small><strong>{{ $job->location }}</strong></span>
                                    </span>
                                    <span class="job-fact salary-fact">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v18m4-14.5c-.7-1-2-1.5-4-1.5-2.2 0-3.5 1.1-3.5 2.7 0 4.4 7.5 1.8 7.5 6.3 0 1.9-1.6 3-4 3-1.8 0-3.5-.7-4.5-1.9"/></svg>
                                        <span class="job-fact-copy"><small>Salary range</small><strong>
                                            @if ($job->salary_min !== null || $job->salary_max !== null)
                                                NPR {{ $job->salary_min !== null ? number_format((float) $job->salary_min) : '—' }} – {{ $job->salary_max !== null ? number_format((float) $job->salary_max) : '—' }} <small>/ month</small>
                                            @else
                                                Not specified
                                            @endif
                                        </strong></span>
                                    </span>
                                    @if ($job->application_deadline)
                                        <span class="job-fact deadline-fact">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path d="M7.5 3v4m9-4v4M3.5 9.5h17m-12 4h2m3 0h2m-7 3h2"/></svg>
                                            <span class="job-fact-copy"><small>Application deadline</small><strong>{{ $job->application_deadline->format('M j, Y') }}</strong></span>
                                        </span>
                                    @endif
                                    @if ($job->job_type !== 'Remote')
                                        <span class="job-fact type-fact">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="6" width="17" height="13" rx="2"/><path d="M8 6V4.5h8V6m-12.5 5h17M10 11v2h4v-2"/></svg>
                                            <span class="job-fact-copy"><small>Employment type</small><strong>{{ $job->job_type }}</strong></span>
                                        </span>
                                    @endif
                                    @if ($isRemote)
                                        <span class="job-fact arrangement-fact">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4.5" width="18" height="12" rx="2"/><path d="M8 20h8m-4-3.5V20"/></svg>
                                            <span class="job-fact-copy"><small>Work arrangement</small><strong>Remote</strong></span>
                                        </span>
                                    @endif
                                </div>

                                <div class="job-description-block">
                                    <p class="job-description">{{ \Illuminate\Support\Str::limit(\Illuminate\Support\Str::of($job->description ?? '')->replaceMatches('/(\*\*|__|~~|`)/', '')->toString(), 160) }}</p>
                                    @if (\Illuminate\Support\Str::length($job->description ?? '') > 160)
                                        <a class="read-more-link" href="{{ route('jobs.show', $job) }}">Read more</a>
                                    @endif
                                </div>

                                <div class="card-meta">
                                    <time datetime="{{ $job->created_at?->toIso8601String() }}">
                                        {{ $job->created_at?->diffForHumans() ?? 'Recently' }}
                                    </time>
                                    <span>{{ $job->applications_count }} {{ \Illuminate\Support\Str::plural('applicant', $job->applications_count) }}</span>
                                </div>

                                {{-- Job actions --}}
                                <div class="card-actions">
                                    <a class="details-button"
                                        href="{{ route('jobs.show', $job) }}?return_to={{ urlencode(url()->full()) }}">
                                        View Details
                                    </a>

                                    @auth
                                        @if (auth()->user()->isJobSeeker())
                                            <form method="POST" action="{{ route('jobs.save', $job) }}" class="bookmark-form">
                                                @csrf
                                                <button type="submit" class="save-job-button{{ $isSaved ? ' is-saved' : '' }}"
                                                    aria-pressed="{{ $isSaved ? 'true' : 'false' }}"
                                                    aria-label="{{ $isSaved ? 'Unsave' : 'Save' }} {{ $job->title }}"
                                                    title="{{ $isSaved ? 'Remove saved job' : 'Save job' }}">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6.75 3.75h10.5a1.5 1.5 0 0 1 1.5 1.5v15l-6.75-4.5-6.75 4.5v-15a1.5 1.5 0 0 1 1.5-1.5Z" /></svg>
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <a class="save-job-button" href="{{ route('login') }}" aria-label="Sign in to save {{ $job->title }}" title="Sign in to save job">
                                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6.75 3.75h10.5a1.5 1.5 0 0 1 1.5 1.5v15l-6.75-4.5-6.75 4.5v-15a1.5 1.5 0 0 1 1.5-1.5Z" /></svg>
                                        </a>
                                    @endauth

                                    @if ($canApply)
                                        @auth
                                            @if (auth()->user()->isJobSeeker())
                                                <a class="apply-button" href="{{ route('jobs.show', $job) }}#apply">
                                                    Apply Now
                                                </a>
                                            @endif
                                        @else
                                            <a class="apply-button" href="{{ route('jobs.apply.start', $job) }}">
                                                Apply Now
                                            </a>
                                        @endauth
                                    @else
                                        <span class="closed-action" aria-label="Applications closed">Closed</span>
                                    @endif
                                </div>
                            </article>
                        @empty
                            <p class="empty-message">
                                No open jobs match your search. Try changing your keywords or filters.
                            </p>
                        @endforelse
                    </section>

                    {{-- Pagination --}}
                    @if ($jobs->hasPages())
                        @php
                            $firstPage = max(1, $jobs->currentPage() - 2);
                            $lastPage = min($jobs->lastPage(), $jobs->currentPage() + 2);
                        @endphp

                        <nav class="pagination-bar" aria-label="Job listing pages">
                            <p class="pagination-summary">
                                Showing
                                <strong>{{ $jobs->firstItem() }}–{{ $jobs->lastItem() }}</strong>
                                of
                                <strong>{{ $jobs->total() }}</strong>
                                jobs
                            </p>

                            <div class="pagination-controls">
                                @if ($jobs->onFirstPage())
                                    <span class="pagination-control disabled" aria-disabled="true">
                                        ← <span>Previous</span>
                                    </span>
                                @else
                                    <a class="pagination-control" href="{{ $jobs->previousPageUrl() }}">
                                        ← <span>Previous</span>
                                    </a>
                                @endif

                                @for ($page = $firstPage; $page <= $lastPage; $page++)
                                    @if ($page === $jobs->currentPage())
                                        <span class="pagination-page active" aria-current="page">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a class="pagination-page" href="{{ $jobs->url($page) }}">
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endfor

                                @if ($jobs->hasMorePages())
                                    <a class="pagination-control" href="{{ $jobs->nextPageUrl() }}">
                                        <span>Next</span> →
                                    </a>
                                @else
                                    <span class="pagination-control disabled" aria-disabled="true">
                                        <span>Next</span> →
                                    </span>
                                @endif
                            </div>
                        </nav>
                    @endif
                </div>
            </main>
        </div>
    </div>

    @include('components.footer')
</body>

</html>
