<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-favicon />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Applicants - {{ $job->title }} | JobConnect</title>
    @vite([
        'resources/css/jobs/management.css',
        'resources/css/employer/jobs.css',
        'resources/css/employer/sidebar.css',
        'resources/css/employer/workspace.css',
        'resources/css/shared/notifications.css',
        'resources/js/app.js',
    ])
</head>

<body class="employer-workspace">
    <main class="management-container">
        <x-employer-sidebar />
        <x-employer-workspace-toolbar :subtitle="$job->title . ' · ' . $job->company_name" />

        <header class="management-header">
            <div class="header-title">
                <span class="eyebrow">TALENT PIPELINE</span>
                <h1>{{ $job->title }}</h1>
                <p>{{ $job->company_name }} &middot; {{ $job->location }} &middot; {{ $job->job_type }}</p>
            </div>

            <div class="header-actions">
                <a class="button secondary" href="{{ route('employer.applicants.index') }}">
                    &larr; All applicants
                </a>
                <a class="button secondary" href="{{ route('employer.jobs.index') }}">
                    Manage jobs
                </a>
            </div>
        </header>

        @if ($errors->any())
            <div class="alert error-message" role="alert">
                <strong>Please check the following:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Interactive Pipeline Stats Strip --}}
        @php
            $currentFilterStatus = request('status');
        @endphp
        <section class="employer-stats applicant-stats" aria-label="Application status overview">
            <a href="{{ route('employer.jobs.applicants', array_filter(['job' => $job, 'search' => request('search')])) }}"
               class="employer-stat stat-clickable {{ empty($currentFilterStatus) ? 'is-active' : '' }}"
               title="View all applications">
                <span class="employer-stat-icon blue" aria-hidden="true">▤</span>
                <div>
                    <p>Total applications</p>
                    <strong>{{ $statusCounts->sum() }}</strong>
                    <small>All candidate submissions</small>
                </div>
            </a>

            <a href="{{ route('employer.jobs.applicants', array_filter(['job' => $job, 'status' => 'submitted', 'search' => request('search')])) }}"
               class="employer-stat stat-clickable {{ $currentFilterStatus === 'submitted' ? 'is-active' : '' }}"
               title="Filter new applications">
                <span class="employer-stat-icon violet" aria-hidden="true">✦</span>
                <div>
                    <p>New</p>
                    <strong>{{ $statusCounts->get('submitted', 0) }}</strong>
                    <small>Awaiting initial review</small>
                </div>
            </a>

            <a href="{{ route('employer.jobs.applicants', array_filter(['job' => $job, 'status' => 'reviewing', 'search' => request('search')])) }}"
               class="employer-stat stat-clickable {{ $currentFilterStatus === 'reviewing' ? 'is-active' : '' }}"
               title="Filter in-review applications">
                <span class="employer-stat-icon amber" aria-hidden="true">◷</span>
                <div>
                    <p>In review</p>
                    <strong>{{ $statusCounts->get('reviewing', 0) }}</strong>
                    <small>Currently being evaluated</small>
                </div>
            </a>

            <a href="{{ route('employer.jobs.applicants', array_filter(['job' => $job, 'status' => 'shortlisted', 'search' => request('search')])) }}"
               class="employer-stat stat-clickable {{ $currentFilterStatus === 'shortlisted' ? 'is-active' : '' }}"
               title="Filter shortlisted candidates">
                <span class="employer-stat-icon green" aria-hidden="true">✓</span>
                <div>
                    <p>Shortlisted</p>
                    <strong>{{ $statusCounts->get('shortlisted', 0) }}</strong>
                    <small>Selected for next steps</small>
                </div>
            </a>

            <a href="{{ route('employer.jobs.applicants', array_filter(['job' => $job, 'status' => 'rejected', 'search' => request('search')])) }}"
               class="employer-stat stat-clickable {{ $currentFilterStatus === 'rejected' ? 'is-active' : '' }}"
               title="Filter closed applications">
                <span class="employer-stat-icon red" aria-hidden="true">×</span>
                <div>
                    <p>Rejected</p>
                    <strong>{{ $statusCounts->get('rejected', 0) }}</strong>
                    <small>Applications closed</small>
                </div>
            </a>
        </section>

        {{-- Main Listings Section --}}
        <section class="listings-section">
            <div class="section-heading">
                <div>
                    <h2>Candidate applications</h2>
                    <p>Review candidate profiles, qualifications, and manage pipeline status.</p>
                </div>
                <span class="count-pill">
                    {{ $applications->total() }} {{ \Illuminate\Support\Str::plural('application', $applications->total()) }}
                </span>
            </div>

            {{-- Query Toolbar: Search & Quick Filters --}}
            <div class="job-applicants-toolbar">
                <form class="job-applicants-search-form" method="GET" action="{{ route('employer.jobs.applicants', $job) }}">
                    <div class="job-applicants-search-field">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input type="search" name="search" value="{{ request('search') }}"
                               placeholder="Search candidate name or email...">
                        @if (request('search'))
                            <a href="{{ route('employer.jobs.applicants', array_filter(['job' => $job, 'status' => $currentFilterStatus])) }}"
                               class="job-applicants-clear-btn" title="Clear search">✕</a>
                        @endif
                    </div>
                    @if ($currentFilterStatus)
                        <input type="hidden" name="status" value="{{ $currentFilterStatus }}">
                    @endif
                    <button type="submit" class="job-applicants-search-submit">Search</button>
                </form>

                <div class="job-applicants-filter-pills">
                    <a href="{{ route('employer.jobs.applicants', array_filter(['job' => $job, 'search' => request('search')])) }}"
                       class="job-filter-pill {{ empty($currentFilterStatus) ? 'is-active' : '' }}">
                        All <span class="pill-count">{{ $statusCounts->sum() }}</span>
                    </a>
                    <a href="{{ route('employer.jobs.applicants', array_filter(['job' => $job, 'status' => 'submitted', 'search' => request('search')])) }}"
                       class="job-filter-pill {{ $currentFilterStatus === 'submitted' ? 'is-active' : '' }}">
                        New <span class="pill-count">{{ $statusCounts->get('submitted', 0) }}</span>
                    </a>
                    <a href="{{ route('employer.jobs.applicants', array_filter(['job' => $job, 'status' => 'reviewing', 'search' => request('search')])) }}"
                       class="job-filter-pill {{ $currentFilterStatus === 'reviewing' ? 'is-active' : '' }}">
                        In review <span class="pill-count">{{ $statusCounts->get('reviewing', 0) }}</span>
                    </a>
                    <a href="{{ route('employer.jobs.applicants', array_filter(['job' => $job, 'status' => 'shortlisted', 'search' => request('search')])) }}"
                       class="job-filter-pill {{ $currentFilterStatus === 'shortlisted' ? 'is-active' : '' }}">
                        Shortlisted <span class="pill-count">{{ $statusCounts->get('shortlisted', 0) }}</span>
                    </a>
                    <a href="{{ route('employer.jobs.applicants', array_filter(['job' => $job, 'status' => 'rejected', 'search' => request('search')])) }}"
                       class="job-filter-pill {{ $currentFilterStatus === 'rejected' ? 'is-active' : '' }}">
                        Rejected <span class="pill-count">{{ $statusCounts->get('rejected', 0) }}</span>
                    </a>
                </div>
            </div>

            {{-- Candidate Cards List --}}
            @forelse ($applications as $application)
                @php
                    $applicant = $application->applicant;
                    $profile = $applicant?->jobSeekerProfile;
                    $skills = $applicant?->skills ?? collect();
                    $experiences = $applicant?->workExperiences ?? collect();
                @endphp

                <article class="employer-applicant-card card-state-{{ $application->status }}">
                    <div class="applicant-card-grid">

                        {{-- Zone 1: Candidate Identity & Contact --}}
                        <div class="applicant-col-candidate">
                            <x-user-avatar :user="$applicant" class="employer-candidate-avatar" />
                            <div class="candidate-text-block">
                                <div class="candidate-name-row">
                                    <h3 class="candidate-name">
                                        @if ($applicant)
                                            <a class="candidate-profile-name-link" href="{{ route('employer.applicants.profile', $applicant) }}">{{ $applicant->name }}</a>
                                        @else
                                            Candidate account unavailable
                                        @endif
                                    </h3>
                                </div>

                                <p class="candidate-email">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                        <polyline points="22,6 12,13 2,6"/>
                                    </svg>
                                    @if ($applicant?->email)
                                        <a href="mailto:{{ $applicant->email }}">{{ $applicant->email }}</a>
                                    @else
                                        <span>No email provided</span>
                                    @endif
                                </p>

                                @if ($profile?->phone)
                                    <p class="candidate-contact-item">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                        </svg>
                                        <span>{{ $profile->phone }}</span>
                                    </p>
                                @endif

                                @if ($profile?->address)
                                    <p class="candidate-contact-item">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                            <circle cx="12" cy="10" r="3"/>
                                        </svg>
                                        <span>{{ $profile->address }}</span>
                                    </p>
                                @endif
                            </div>
                        </div>

                        {{-- Zone 2: Candidate Qualifications, Skills & Resume --}}
                        <div class="applicant-col-qualifications">
                            <div class="qualifications-card-inner">
                                @if ($profile?->headline)
                                    <div class="candidate-headline-line">
                                        <span class="candidate-headline-icon" aria-hidden="true">🎯</span>
                                        <span class="candidate-headline-text">{{ $profile->headline }}</span>
                                    </div>
                                @else
                                    <div class="candidate-headline-line">
                                        <span class="candidate-headline-icon" aria-hidden="true">👤</span>
                                        <span class="candidate-headline-text text-muted">Job Candidate Profile</span>
                                    </div>
                                @endif

                                <div class="candidate-meta-badges">
                                    @if ($profile?->experience_level)
                                        <span class="candidate-badge experience">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="8" r="7"/>
                                                <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/>
                                            </svg>
                                            {{ ucfirst($profile->experience_level) }} level
                                        </span>
                                    @endif

                                    @if ($profile?->preferred_job_type)
                                        <span class="candidate-badge job-type">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                                            </svg>
                                            {{ $profile->preferred_job_type }}
                                        </span>
                                    @endif

                                    @if ($skills->isNotEmpty())
                                        @foreach ($skills->take(3) as $skill)
                                            <span class="candidate-badge skill">{{ $skill->name }}</span>
                                        @endforeach
                                        @if ($skills->count() > 3)
                                            <span class="candidate-badge skill-more">+{{ $skills->count() - 3 }}</span>
                                        @endif
                                    @endif
                                </div>

                                <div class="candidate-resume-and-date">
                                    @if ($profile?->resume_path)
                                        <a href="{{ route('employer.applicants.resume', $applicant) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="candidate-resume-btn"
                                           title="Download or view candidate resume (PDF/Word)">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                                <polyline points="14 2 14 8 20 8"/>
                                                <line x1="16" y1="13" x2="8" y2="13"/>
                                                <line x1="16" y1="17" x2="8" y2="17"/>
                                            </svg>
                                            <span>{{ $profile->resume_original_name ?? 'View Resume (PDF)' }}</span>
                                            <span class="ext-arrow" aria-hidden="true">↗</span>
                                        </a>
                                    @else
                                        <span class="no-resume-indicator">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="10"/>
                                                <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/>
                                            </svg>
                                            <span>No resume uploaded</span>
                                        </span>
                                    @endif

                                    <span class="applied-date-badge">
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="12" r="10"/>
                                            <polyline points="12 6 12 12 16 14"/>
                                        </svg>
                                        Applied {{ $application->created_at->format('M j, Y') }} ({{ $application->created_at->diffForHumans() }})
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Zone 3: Status & Action Controls --}}
                        <div class="applicant-col-actions">
                            <div class="actions-status-row">
                                <span class="applicant-status-badge is-{{ $application->status }}">
                                    <span class="status-indicator"></span>
                                    {{ $application->status === 'submitted' ? 'New Application' : ucfirst($application->status) }}
                                </span>
                            </div>

                            <div class="actions-toolbar-row">
                                @if ($applicant)
                                    <a class="applicant-btn btn-profile" href="{{ route('employer.applicants.profile', $applicant) }}">
                                        <span>View Profile</span>
                                    </a>

                                    <a class="applicant-btn btn-message"
                                       href="{{ route('employer.messages.start-for-applicant', [$job, $applicant]) }}"
                                       title="Chat with {{ $applicant->name }}">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                        </svg>
                                        <span>Message</span>
                                    </a>
                                @endif

                                <form class="applicant-status-form" method="POST"
                                      action="{{ route('employer.applications.update', [$job, $application]) }}">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status" class="applicant-select" required aria-label="Update application status">
                                        @if ($application->status === 'submitted')
                                            <option value="submitted" disabled selected>New</option>
                                        @endif
                                        @foreach (['reviewing', 'shortlisted', 'rejected'] as $status)
                                            <option value="{{ $status }}" @selected($application->status === $status)>
                                                {{ $status === 'reviewing' ? 'In review' : ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <button class="applicant-btn-primary" type="submit">
                                        Update
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Collapsible Details / Cover Letter Footer Drawer --}}
                    <details class="applicant-card-drawer">
                        <summary class="drawer-summary-btn">
                            <div class="drawer-summary-left">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                    <line x1="16" y1="13" x2="8" y2="13"/>
                                    <line x1="16" y1="17" x2="8" y2="17"/>
                                </svg>
                                <span>View cover letter & candidate dossier</span>
                            </div>
                            <svg class="chevron-arrow" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </summary>

                        <div class="drawer-content-box">
                            <div class="drawer-meta-line">
                                <span><strong>Candidate:</strong> {{ $applicant?->name ?? 'Candidate' }}</span>
                                <span class="bullet">·</span>
                                <span><strong>Email:</strong> {{ $applicant?->email ?? 'N/A' }}</span>
                                @if ($profile?->phone)
                                    <span class="bullet">·</span>
                                    <span><strong>Phone:</strong> {{ $profile->phone }}</span>
                                @endif
                                @if ($profile?->address)
                                    <span class="bullet">·</span>
                                    <span><strong>Location:</strong> {{ $profile->address }}</span>
                                @endif
                                <span class="bullet">·</span>
                                <span><strong>Submitted:</strong> {{ $application->created_at->format('M j, Y - g:i A') }}</span>
                            </div>

                            @if ($profile && ($profile->linkedin_url || $profile->github_url || $profile->portfolio_url))
                                <div class="drawer-links-line">
                                    <span class="drawer-links-label">External Profiles:</span>
                                    @if ($profile->linkedin_url)
                                        <a href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="drawer-social-link">LinkedIn ↗</a>
                                    @endif
                                    @if ($profile->github_url)
                                        <a href="{{ $profile->github_url }}" target="_blank" rel="noopener noreferrer" class="drawer-social-link">GitHub ↗</a>
                                    @endif
                                    @if ($profile->portfolio_url)
                                        <a href="{{ $profile->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="drawer-social-link">Portfolio ↗</a>
                                    @endif
                                </div>
                            @endif

                            @if ($experiences->isNotEmpty())
                                <div class="drawer-experience-section">
                                    <span class="letter-label">Work Experience</span>
                                    <div class="drawer-experience-list">
                                        @foreach ($experiences->take(3) as $exp)
                                            <div class="drawer-experience-item">
                                                <strong>{{ $exp->job_title }}</strong> at {{ $exp->company_name }}
                                                @if ($exp->start_date)
                                                    <small class="exp-dates">
                                                        ({{ \Carbon\Carbon::parse($exp->start_date)->format('M Y') }} -
                                                        {{ $exp->is_current ? 'Present' : ($exp->end_date ? \Carbon\Carbon::parse($exp->end_date)->format('M Y') : 'N/A') }})
                                                    </small>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="drawer-letter-area">
                                <span class="letter-label">Cover letter</span>
                                @if (filled($application->cover_letter))
                                    <div class="letter-quote">
                                        {{ $application->cover_letter }}
                                    </div>
                                @else
                                    <p class="letter-empty-note">No cover letter was submitted with this application.</p>
                                @endif
                            </div>
                        </div>
                    </details>
                </article>
            @empty
                <div class="empty-state">
                    <div class="empty-icon" aria-hidden="true">♙</div>
                    @if (request()->hasAny(['search', 'status']))
                        <h3>No matching applications</h3>
                        <p>No candidates match your current filter or search criteria. Try clearing the filter to see all applicants.</p>
                        <a href="{{ route('employer.jobs.applicants', $job) }}" class="button secondary">Clear all filters</a>
                    @else
                        <h3>No applications yet</h3>
                        <p>There are no applications for this job at the moment. Candidates' applications will appear here when submitted.</p>
                        <a href="{{ route('employer.applicants.index') }}" class="button secondary">All applicants</a>
                    @endif
                </div>
            @endforelse

            @if ($applications->hasPages())
                <nav class="pagination-wrapper" aria-label="Application pages">
                    {{ $applications->links() }}
                </nav>
            @endif
        </section>

    </main>
    @include('components.footer')
</body>

</html>
