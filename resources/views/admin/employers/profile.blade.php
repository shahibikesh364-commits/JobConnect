@extends('admin.layouts.layout')

@section('title', $companyName . ' · Employer profile')

@section('content')
    <div class="admin-employer-profile">
        <a class="admin-employer-back" href="{{ route('admin.employers.index') }}">← Employer accounts</a>

        <section class="admin-employer-hero">
            <div class="admin-employer-brand" aria-hidden="true">
                @if ($logoUrl)
                    <img src="{{ $logoUrl }}" alt="">
                @else
                    {{ mb_strtoupper(mb_substr($companyName, 0, 1)) }}
                @endif
            </div>
            <div class="admin-employer-hero-copy">
                <p class="admin-employer-eyebrow">EMPLOYER ACCOUNT</p>
                <h1>{{ $companyName }}</h1>
                <p>{{ $settings?->tagline ?: 'Company profile and hiring activity.' }}</p>
                <div class="admin-employer-tags">
                    <span>{{ $settings?->industry ?: 'Industry not listed' }}</span>
                    @if ($settings?->city || $settings?->country)
                        <span>{{ collect([$settings?->city, $settings?->country])->filter()->implode(', ') }}</span>
                    @endif
                    <span class="{{ $settings ? ($settings->public_profile ? 'is-visible' : 'is-private') : '' }}">
                        {{ $settings ? ($settings->public_profile ? 'Public profile' : 'Private profile') : 'Profile not configured' }}
                    </span>
                </div>
            </div>
            <div class="admin-employer-hero-actions">
                @if ($websiteUrl)
                    <a href="{{ $websiteUrl }}" target="_blank" rel="noopener noreferrer">Company website ↗</a>
                @endif
                <a class="is-primary" href="{{ route('admin.jobs.index', ['employer' => $employer->id]) }}">Manage listings</a>
            </div>
        </section>

        <section class="admin-employer-metrics" aria-label="Employer activity summary">
            <article><span>Open positions</span><strong>{{ number_format($openJobCount) }}</strong><small>Accepting applications</small></article>
            <article><span>Published listings</span><strong>{{ number_format($publishedJobCount) }}</strong><small>Open and closed roles</small></article>
            <article><span>Applications</span><strong>{{ number_format($applicationCount) }}</strong><small>Across this employer’s jobs</small></article>
            <article><span>Company size</span><strong class="is-text">{{ $settings?->company_size ?: 'Not listed' }}</strong><small>{{ $settings?->founded_year ? 'Founded ' . $settings->founded_year : 'Team size' }}</small></article>
        </section>

        <div class="admin-employer-columns">
            <div class="admin-employer-main-column">
                <section class="admin-employer-panel" aria-labelledby="admin-employer-about-title">
                    <div class="admin-employer-panel-heading">
                        <div><p class="admin-employer-eyebrow">COMPANY INFORMATION</p><h2 id="admin-employer-about-title">About {{ $companyName }}</h2></div>
                    </div>
                    @if ($settings?->about_company)
                        <p class="admin-employer-about">{{ $settings->about_company }}</p>
                    @else
                        <p class="admin-employer-placeholder">No company description has been added to this profile.</p>
                    @endif
                    <dl class="admin-employer-details">
                        <div><dt>Account owner</dt><dd>{{ $employer->name }}</dd></div>
                        <div><dt>Email</dt><dd><a href="mailto:{{ $employer->email }}">{{ $employer->email }}</a></dd></div>
                        @if ($settings?->contact_person)<div><dt>Contact person</dt><dd>{{ $settings->contact_person }}</dd></div>@endif
                        @if ($settings?->contact_phone)<div><dt>Phone</dt><dd><a href="tel:{{ $settings->contact_phone }}">{{ $settings->contact_phone }}</a></dd></div>@endif
                        @if ($settings?->full_address || $settings?->city || $settings?->country)
                            <div><dt>Headquarters</dt><dd>{{ collect([$settings?->full_address, $settings?->city, $settings?->country])->filter()->unique()->implode(', ') }}</dd></div>
                        @endif
                        @if ($settings?->founded_year)<div><dt>Founded</dt><dd>{{ $settings->founded_year }}</dd></div>@endif
                    </dl>
                </section>

                <section class="admin-employer-panel" aria-labelledby="admin-employer-jobs-title">
                    <div class="admin-employer-panel-heading admin-employer-listings-heading">
                        <div><p class="admin-employer-eyebrow">LISTING MANAGEMENT</p><h2 id="admin-employer-jobs-title">Employer listings</h2><p>Open and closed jobs associated with this account.</p></div>
                        <span>{{ number_format($jobs->total()) }} {{ \Illuminate\Support\Str::plural('listing', $jobs->total()) }}</span>
                    </div>

                    <form class="admin-employer-job-filters" method="GET" action="{{ url()->current() }}">
                        <label><span>Search titles</span><input type="search" name="search" value="{{ $search }}" placeholder="Job title"></label>
                        <label><span>Job type</span><select name="job_type"><option value="">All job types</option>@foreach ($jobTypes as $type)<option value="{{ $type }}" @selected($jobType === $type)>{{ $type }}</option>@endforeach</select></label>
                        <label><span>Sort</span><select name="sort"><option value="newest" @selected($sort === 'newest')>Newest</option><option value="oldest" @selected($sort === 'oldest')>Oldest</option></select></label>
                        <button type="submit">Filter</button>
                        @if ($search !== '' || $jobType !== '' || $sort !== 'newest')<a href="{{ url()->current() }}">Clear</a>@endif
                    </form>

                    <div class="admin-employer-job-list">
                        @forelse ($jobs as $job)
                            @php($expired = $job->application_deadline?->lt(today()) ?? false)
                            <article class="admin-employer-job-row">
                                <div class="admin-employer-job-copy">
                                    <h3><a href="{{ route('jobs.show', $job) }}" target="_blank" rel="noopener noreferrer">{{ $job->title }}</a></h3>
                                    <p>{{ $job->company_name }} · {{ $job->location }}</p>
                                    <div class="admin-employer-job-meta">
                                        <span>{{ $job->job_type }}</span>
                                        <span>Posted {{ $job->created_at->format('M j, Y') }}</span>
                                        <span>Deadline {{ $job->application_deadline?->format('M j, Y') ?? 'not set' }}</span>
                                    </div>
                                </div>
                                <span @class(['admin-employer-job-status', 'is-closed' => $job->status !== 'open' || $expired])>
                                    {{ $expired ? 'Expired' : ucfirst($job->status) }}
                                </span>
                            </article>
                        @empty
                            <p class="admin-employer-placeholder">No listings match these filters.</p>
                        @endforelse
                    </div>
                    @if ($jobs->hasPages())<nav class="admin-employer-pagination" aria-label="Employer listings pages">{{ $jobs->links() }}</nav>@endif
                </section>
            </div>

            <aside class="admin-employer-aside">
                <section class="admin-employer-panel" aria-labelledby="admin-employer-hiring-title">
                    <p class="admin-employer-eyebrow">HIRING SNAPSHOT</p>
                    <h2 id="admin-employer-hiring-title">Open roles by type</h2>
                    @forelse ($openJobTypes as $type)
                        <div class="admin-employer-breakdown"><span>{{ $type->job_type }}</span><strong>{{ number_format($type->total) }}</strong></div>
                    @empty
                        <p class="admin-employer-placeholder">No current open positions.</p>
                    @endforelse
                    @if ($openJobLocations->isNotEmpty())
                        <h3 class="admin-employer-subheading">Hiring locations</h3>
                        @foreach ($openJobLocations as $location)
                            <div class="admin-employer-breakdown"><span>{{ $location->location }}</span><strong>{{ number_format($location->total) }}</strong></div>
                        @endforeach
                    @endif
                </section>

                <section class="admin-employer-panel admin-employer-account-panel">
                    <p class="admin-employer-eyebrow">ACCOUNT RECORD</p>
                    <h2>Employer account</h2>
                    <div class="admin-employer-breakdown"><span>Joined</span><strong>{{ $employer->created_at->format('M j, Y') }}</strong></div>
                    <div class="admin-employer-breakdown"><span>Workspace ID</span><strong>#{{ $employer->employerWorkspaceId() }}</strong></div>
                    @if ($websiteUrl)<a class="admin-employer-website" href="{{ $websiteUrl }}" target="_blank" rel="noopener noreferrer">{{ $websiteUrl }} ↗</a>@endif
                </section>
            </aside>
        </div>
    </div>
@endsection
