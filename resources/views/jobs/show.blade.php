<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <x-favicon />

    <meta name="description"
        content="Explore job details, requirements, salary information, and apply for opportunities on JobConnect.">

    <title>{{ $job->title }} - {{ $job->company_name }} | JobConnect</title>

    @vite(['resources/css/jobs/show.css', 'resources/css/notifications.css'])
</head>

<body>
    @php
        $backToJobs = request('return_to', route('jobs.index'));
        if (!str_starts_with($backToJobs, route('jobs.index'))) {
            $backToJobs = route('jobs.index');
        }

        // Smart text formatting for job description and requirements
        $formatJobProse = function ($text, $isChecklist = false) {
            if (empty(trim($text ?? ''))) {
                return '<p class="text-muted">No details provided.</p>';
            }

            // Split into paragraphs by multiple newlines
            $rawParagraphs = preg_split('/(\r\n|\n|\r){2,}/', trim($text));
            $html = '';

            foreach ($rawParagraphs as $para) {
                $para = trim($para);
                if (empty($para)) continue;

                $lines = array_filter(array_map('trim', preg_split('/(\r\n|\n|\r)/', $para)));
                if (empty($lines)) continue;

                // Check if paragraph starts with a subheading (e.g. "Responsibilities:", "Skills:")
                $subheading = null;
                $firstLine = reset($lines);
                if (str_ends_with($firstLine, ':') || in_array(strtolower($firstLine), ['responsibilities:', 'requirements:', 'skills and requirements', 'what you will do:', 'what we look for:'])) {
                    $subheading = array_shift($lines);
                }

                if ($subheading) {
                    $html .= '<h4 class="job-prose-subheading">' . e($subheading) . '</h4>';
                }

                // If remaining lines look like a list or we are formatting requirements
                if (count($lines) > 1 || $isChecklist) {
                    $html .= '<ul class="job-prose-checklist ' . ($isChecklist ? 'is-requirements' : '') . '">';
                    foreach ($lines as $line) {
                        $cleanLine = preg_replace('/^[\•\-\*\–\d+\.]\s*/u', '', $line);
                        if (!empty($cleanLine)) {
                            $html .= '<li>';
                            $html .= '<span class="checklist-bullet" aria-hidden="true">' . ($isChecklist ? '✓' : '•') . '</span>';
                            $html .= '<span class="checklist-text">' . e($cleanLine) . '</span>';
                            $html .= '</li>';
                        }
                    }
                    $html .= '</ul>';
                } else {
                    $html .= '<p class="job-prose-p">' . nl2br(e(reset($lines))) . '</p>';
                }
            }

            return $html;
        };
    @endphp

    <div class="job-show-shell">
        <x-job-seeker-sidebar active="jobs" />
        <div class="job-show-main">

            {{-- Header --}}
            <header class="page-header">
                <div class="header-inner">
                    <a href="{{ $backToJobs }}" class="site-name">
                        <span class="brand-icon">JC</span>
                        <span class="brand-copy">
                            <strong>JobConnect</strong>
                            <small>Your next opportunity starts here</small>
                        </span>
                    </a>

                    @guest
                        <nav class="header-actions" aria-label="Account navigation">
                            <a href="{{ $backToJobs }}" class="header-link">Find Jobs</a>
                            <a class="header-link" href="{{ route('login') }}">Log in</a>
                            <a class="header-button" href="{{ route('register') }}">Create Account</a>
                            <x-theme-toggle />
                        </nav>
                    @else
                        <div class="header-actions">
                            <x-notification-bell />
                            <x-theme-toggle />
                            <x-job-seeker-profile-menu />
                        </div>
                    @endguest
                </div>
            </header>

            <main class="details-container">

                {{-- Breadcrumb navigation --}}
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ $backToJobs }}">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                        <span>Jobs</span>
                    </a>
                    <span class="breadcrumb-separator" aria-hidden="true">/</span>
                    <span aria-current="page">{{ $job->title }}</span>
                </nav>

                {{-- Validation feedback --}}
                @if ($errors->any())
                    <div class="alert alert-error" role="alert">
                        <strong>Please check the following:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Hero Card --}}
                <section class="editorial-hero" aria-labelledby="job-title">
                    <div class="editorial-identity">
                        <div class="editorial-company-mark" aria-hidden="true">
                            @if ($companyLogoUrl)
                                <img src="{{ $companyLogoUrl }}" alt="{{ $job->company_name }}">
                            @else
                                <span>{{ strtoupper(substr($job->company_name ?? 'J', 0, 1)) }}</span>
                            @endif
                        </div>

                        <div class="editorial-heading-copy">
                            <div class="editorial-kicker-row">
                                <span class="editorial-kicker">Career Opportunity</span>
                                <span class="editorial-status {{ $acceptingApplications ? 'is-open' : 'is-closed' }}">
                                    <span class="status-dot-pulse" aria-hidden="true"></span>
                                    {{ $deadlinePassed ? 'Expired' : ($job->status === 'open' ? 'Actively Hiring' : ucfirst($job->status)) }}
                                </span>
                            </div>

                            <h1 id="job-title">{{ $job->title }}</h1>

                            <div class="editorial-company-line">
                                <span class="company-name-text">{{ $job->company_name }}</span>
                                @if ($companyProfileVisible && $job->employer_id)
                                    <a href="{{ route('job-seeker.companies.show', $job->employer_id) }}" class="company-badge-link" title="View company profile">
                                        View Company ↗
                                    </a>
                                @endif
                            </div>

                            <div class="editorial-meta-chips" aria-label="Key job attributes">
                                <span class="meta-chip">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span>{{ $job->location ?: 'Location not specified' }}</span>
                                </span>
                                <span class="meta-chip">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                                    <span>{{ $job->job_type }}</span>
                                </span>
                                @if ($job->created_at)
                                    <span class="meta-chip">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        <span>Posted {{ $job->created_at->diffForHumans() }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="editorial-hero-actions">
                        <div class="editorial-compensation-card">
                            <span class="comp-label">Estimated Monthly Salary</span>
                            <div class="comp-value">
                                @if ($job->salary_min !== null || $job->salary_max !== null)
                                    <strong>NPR {{ $job->salary_min !== null ? number_format((float) $job->salary_min) : '—' }} – {{ $job->salary_max !== null ? number_format((float) $job->salary_max) : '—' }}</strong>
                                    <span class="comp-period">/ month</span>
                                @else
                                    <strong class="comp-not-specified">Competitive Salary</strong>
                                @endif
                            </div>
                            <div class="comp-deadline">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                <span>Deadline: {{ $job->application_deadline?->format('M j, Y') ?? 'No deadline listed' }}</span>
                            </div>
                        </div>

                        <div class="editorial-actions-bar">
                            @if ($acceptingApplications)
                                @guest
                                    <a class="editorial-apply-button" href="{{ route('jobs.apply.start', $job) }}">
                                        <span>Apply Now</span>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                    </a>
                                @else
                                    @if (auth()->user()->isJobSeeker() && !$hasApplied)
                                        <a class="editorial-apply-button" href="#apply">
                                            <span>Apply Now</span>
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                        </a>
                                    @elseif (auth()->user()->isJobSeeker() && $hasApplied)
                                        <a class="editorial-apply-button btn-applied" href="{{ route('applications.mine') }}">
                                            <span>✓ Applied</span>
                                        </a>
                                    @elseif (auth()->user()->isEmployer() && $isOwner)
                                        <a class="editorial-apply-button btn-owner" href="{{ route('employer.jobs.edit', $job) }}">
                                            <span>Edit Listing</span>
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                        </a>
                                    @endif
                                @endguest
                            @else
                                <a class="editorial-apply-button is-closed" href="{{ route('jobs.index') }}">
                                    <span>Browse Open Jobs</span>
                                </a>
                            @endif

                            @auth
                                @if (auth()->user()->isJobSeeker())
                                    <form method="POST" action="{{ route('jobs.save', $job) }}" class="editorial-save-form">
                                        @csrf
                                        <button class="editorial-save-button{{ $isSaved ? ' is-saved' : '' }}" type="submit" aria-pressed="{{ $isSaved ? 'true' : 'false' }}" title="{{ $isSaved ? 'Remove from saved' : 'Save job' }}">
                                            <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M6.75 3.75h10.5a1.5 1.5 0 0 1 1.5 1.5v15l-6.75-4.5-6.75 4.5v-15a1.5 1.5 0 0 1 1.5-1.5Z"/></svg>
                                            <span>{{ $isSaved ? 'Saved' : 'Save Job' }}</span>
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a class="editorial-save-button" href="{{ route('login') }}" title="Log in to save job">
                                    <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M6.75 3.75h10.5a1.5 1.5 0 0 1 1.5 1.5v15l-6.75-4.5-6.75 4.5v-15a1.5 1.5 0 0 1 1.5-1.5Z"/></svg>
                                    <span>Save Job</span>
                                </a>
                            @endauth
                        </div>
                    </div>
                </section>

                <div class="editorial-layout">

                    {{-- Main Job Column --}}
                    <article class="editorial-content">

                        {{-- Quick Highlights Bar --}}
                        <div class="job-quick-facts-card">
                            <div class="fact-box">
                                <span class="fact-icon">💼</span>
                                <div>
                                    <small>Job Type</small>
                                    <strong>{{ $job->job_type }}</strong>
                                </div>
                            </div>
                            <div class="fact-box">
                                <span class="fact-icon">📍</span>
                                <div>
                                    <small>Location</small>
                                    <strong>{{ $job->location ?: 'Not specified' }}</strong>
                                </div>
                            </div>
                            <div class="fact-box">
                                <span class="fact-icon">💰</span>
                                <div>
                                    <small>Monthly Salary</small>
                                    <strong>{{ ($job->salary_min || $job->salary_max) ? 'NPR ' . number_format((float)($job->salary_min ?? 0)) . '+' : 'Competitive' }}</strong>
                                </div>
                            </div>
                            <div class="fact-box">
                                <span class="fact-icon">📅</span>
                                <div>
                                    <small>Apply Deadline</small>
                                    <strong>{{ $job->application_deadline?->format('M j, Y') ?? 'Ongoing' }}</strong>
                                </div>
                            </div>
                        </div>

                        {{-- Section 1: About the role --}}
                        <section class="job-detail-card" aria-labelledby="about-role-heading">
                            <div class="job-card-heading">
                                <span class="heading-badge-icon" aria-hidden="true">💼</span>
                                <h2 id="about-role-heading">About the role</h2>
                            </div>
                            <div class="job-prose-body">
                                {!! $formatJobProse($job->description ?? 'No job description has been provided yet.', false) !!}
                            </div>
                        </section>

                        {{-- Section 2: Requirements --}}
                        @if ($job->requirements)
                            <section class="job-detail-card" aria-labelledby="requirements-heading">
                                <div class="job-card-heading">
                                    <span class="heading-badge-icon" aria-hidden="true">🎯</span>
                                    <h2 id="requirements-heading">Requirements & Qualifications</h2>
                                </div>
                                <div class="job-prose-body">
                                    {!! $formatJobProse($job->requirements, true) !!}
                                </div>
                            </section>
                        @endif

                        {{-- Section 3: Application Form / Call to action --}}
                        <section class="job-detail-card application-card" id="apply" aria-labelledby="apply-heading">
                            <div class="application-card-header">
                                <span class="editorial-kicker">Take the next step</span>
                                <h2 id="apply-heading">Apply for this position</h2>
                                <p class="application-intro">Send your application directly to the hiring team at {{ $job->company_name }}.</p>
                            </div>

                            @if ($acceptingApplications)
                                @auth
                                    @if (auth()->user()->isJobSeeker())
                                        @if ($hasApplied)
                                            <div class="editorial-state is-applied" role="status">
                                                <div class="state-icon-box">✓</div>
                                                <div class="state-copy">
                                                    <h3>Application Submitted!</h3>
                                                    <p>Your application is currently under review by {{ $job->company_name }}. You can monitor updates directly from your dashboard.</p>
                                                </div>
                                                <a class="editorial-apply-button" href="{{ route('applications.mine') }}">
                                                    View My Applications →
                                                </a>
                                            </div>
                                        @else
                                            <form method="POST" action="{{ route('jobs.apply.store', $job) }}" class="editorial-form">
                                                @csrf

                                                <div class="application-resume-notice">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                                    <span>Your JobConnect profile and attached resume will automatically be submitted with this application.</span>
                                                </div>

                                                <div class="form-field-group">
                                                    <label for="cover_letter">
                                                        <span>Cover Letter</span>
                                                        <span class="label-hint">(optional but recommended)</span>
                                                    </label>
                                                    <p id="cover-letter-help" class="field-help-text">
                                                        Introduce yourself and explain why you're a strong fit for this {{ $job->title }} role.
                                                    </p>
                                                    <textarea id="cover_letter" name="cover_letter" rows="5" maxlength="5000"
                                                              aria-describedby="cover-letter-help{{ $errors->has('cover_letter') ? ' cover-letter-error' : '' }}"
                                                              placeholder="Dear Hiring Manager, I am writing to express my strong interest in the {{ $job->title }} role at {{ $job->company_name }}…">{{ old('cover_letter') }}</textarea>
                                                    @error('cover_letter')
                                                        <p class="editorial-error" id="cover-letter-error">{{ $message }}</p>
                                                    @enderror
                                                </div>

                                                <div class="editorial-form-footer">
                                                    <small class="char-limit-text">Max 5,000 characters</small>
                                                    <button class="editorial-apply-button" type="submit">
                                                        <span>Submit Application</span>
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                                    </button>
                                                </div>
                                            </form>
                                        @endif
                                    @elseif (auth()->user()->isEmployer() && $isOwner)
                                        <div class="editorial-state is-owner">
                                            <div class="state-icon-box">🏢</div>
                                            <div class="state-copy">
                                                <h3>You posted this listing</h3>
                                                <p>Review candidate applications and manage recruitment progress from your workspace.</p>
                                            </div>
                                            <a class="editorial-secondary-button" href="{{ route('employer.jobs.applicants', $job) }}">
                                                Review Applicants ({{ $job->applications()->count() }}) →
                                            </a>
                                        </div>
                                    @else
                                        <div class="editorial-state is-info">
                                            <div class="state-icon-box">ℹ</div>
                                            <div class="state-copy">
                                                <h3>Job Seeker Account Required</h3>
                                                <p>You are signed in with an employer account. Switch to a job seeker account to submit applications.</p>
                                            </div>
                                        </div>
                                    @endif
                                @else
                                    <div class="editorial-state is-guest">
                                        <div class="state-icon-box">🚀</div>
                                        <div class="state-copy">
                                            <h3>Ready to apply?</h3>
                                            <p>Sign in with your job seeker account or create one in under 2 minutes to apply for this position.</p>
                                        </div>
                                        <div class="guest-cta-row">
                                            <a class="editorial-apply-button" href="{{ route('jobs.apply.start', $job) }}">
                                                Sign In to Apply →
                                            </a>
                                            <a class="editorial-secondary-button" href="{{ route('register') }}">
                                                Create Account
                                            </a>
                                        </div>
                                    </div>
                                @endauth
                            @else
                                <div class="editorial-state is-closed" role="status">
                                    <div class="state-icon-box">✕</div>
                                    <div class="state-copy">
                                        <h3>{{ $deadlinePassed ? 'Application Deadline Has Passed' : 'Position Closed' }}</h3>
                                        <p>This job listing is no longer accepting new candidate submissions.</p>
                                    </div>
                                    <a class="editorial-secondary-button" href="{{ route('jobs.index') }}">
                                        Browse Open Jobs →
                                    </a>
                                </div>
                            @endif
                        </section>

                        <div class="editorial-bottom-nav">
                            <a href="{{ $backToJobs }}" class="editorial-back-link">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                                <span>Back to all job opportunities</span>
                            </a>
                        </div>
                    </article>

                    {{-- Sidebar Column --}}
                    <aside class="editorial-sidebar" aria-label="Job summary">
                        <section class="summary-panel">
                            <div class="summary-panel-header">
                                <span class="editorial-kicker">At a glance</span>
                                <h2>Job Summary</h2>
                            </div>

                            <dl class="summary-list">
                                <div class="summary-row">
                                    <dt>Employment type</dt>
                                    <dd><strong>{{ $job->job_type }}</strong></dd>
                                </div>
                                <div class="summary-row">
                                    <dt>Location</dt>
                                    <dd>{{ $job->location ?: 'Not specified' }}</dd>
                                </div>
                                <div class="summary-row">
                                    <dt>Salary</dt>
                                    <dd>
                                        @if ($job->salary_min !== null || $job->salary_max !== null)
                                            <strong>NPR {{ $job->salary_min !== null ? number_format((float) $job->salary_min) : '—' }} – {{ $job->salary_max !== null ? number_format((float) $job->salary_max) : '—' }}</strong>
                                            <small>/ month</small>
                                        @else
                                            <span>Not specified</span>
                                        @endif
                                    </dd>
                                </div>
                                @if ($job->created_at)
                                    <div class="summary-row">
                                        <dt>Posted</dt>
                                        <dd>{{ $job->created_at->format('M j, Y') }} ({{ $job->created_at->diffForHumans() }})</dd>
                                    </div>
                                @endif
                                <div class="summary-row">
                                    <dt>Deadline</dt>
                                    <dd>{{ $job->application_deadline?->format('M j, Y') ?? 'Ongoing' }}</dd>
                                </div>
                                <div class="summary-row">
                                    <dt>Status</dt>
                                    <dd>
                                        <span class="summary-status {{ $acceptingApplications ? 'is-open' : 'is-closed' }}">
                                            ● {{ $deadlinePassed ? 'Expired' : ucfirst($job->status) }}
                                        </span>
                                    </dd>
                                </div>
                            </dl>

                            {{-- Employer Widget --}}
                            <div class="summary-company">
                                <p class="company-card-label">About the Employer</p>
                                <div class="summary-company-identity">
                                    <span class="summary-company-mark" aria-hidden="true">
                                        @if ($companyLogoUrl)
                                            <img src="{{ $companyLogoUrl }}" alt="{{ $job->company_name }}">
                                        @else
                                            {{ strtoupper(substr($job->company_name ?? 'J', 0, 1)) }}
                                        @endif
                                    </span>
                                    <div class="summary-company-text">
                                        <strong>{{ $job->company_name }}</strong>
                                        <span>{{ $companySettings?->tagline ?: 'Employer on JobConnect' }}</span>
                                        @if ($companySettings?->industry)
                                            <small class="company-meta-item">{{ $companySettings->industry }}</small>
                                        @endif
                                    </div>
                                </div>
                                @if ($companyProfileVisible && $job->employer_id)
                                    <a href="{{ route('job-seeker.companies.show', $job->employer_id) }}" class="company-link-btn">
                                        <span>View Company Profile</span>
                                        <span aria-hidden="true">→</span>
                                    </a>
                                @endif
                            </div>

                            @if ($acceptingApplications)
                                @guest
                                    <a class="summary-apply-button" href="{{ route('jobs.apply.start', $job) }}">Apply Now →</a>
                                @else
                                    @if (auth()->user()->isJobSeeker() && !$hasApplied)
                                        <a class="summary-apply-button" href="#apply">Apply Now →</a>
                                    @elseif (auth()->user()->isJobSeeker() && $hasApplied)
                                        <a class="summary-apply-button secondary" href="{{ route('applications.mine') }}">View Application →</a>
                                    @elseif (auth()->user()->isEmployer() && $isOwner)
                                        <a class="summary-apply-button" href="{{ route('employer.jobs.edit', $job) }}">Edit Listing →</a>
                                    @endif
                                @endguest
                            @else
                                <a class="summary-apply-button secondary" href="{{ route('jobs.index') }}">Browse Open Jobs →</a>
                            @endif
                        </section>

                        {{-- Card 2: Application Guidance & Tips --}}
                        <section class="sidebar-info-card">
                            <div class="sidebar-card-header">
                                <span class="sidebar-card-icon" aria-hidden="true">💡</span>
                                <h3>Application Tips</h3>
                            </div>
                            <ul class="sidebar-tips-list">
                                <li>
                                    <span class="tip-icon">1</span>
                                    <div>
                                        <strong>Highlight key skills</strong>
                                        <p>Mention relevant tools, technologies, or past projects matching the requirements in your cover letter.</p>
                                    </div>
                                </li>
                                <li>
                                    <span class="tip-icon">2</span>
                                    <div>
                                        <strong>Resume automatically included</strong>
                                        <p>Your uploaded profile resume is automatically delivered with this submission for review.</p>
                                    </div>
                                </li>
                                <li>
                                    <span class="tip-icon">3</span>
                                    <div>
                                        <strong>Fast review window</strong>
                                        <p>Hiring managers typically evaluate new applicant submissions within 2 to 3 business days.</p>
                                    </div>
                                </li>
                            </ul>
                        </section>

                        {{-- Card 3: Hiring Process Timeline --}}
                        <section class="sidebar-info-card">
                            <div class="sidebar-card-header">
                                <span class="sidebar-card-icon" aria-hidden="true">⚡</span>
                                <h3>Hiring Process</h3>
                            </div>
                            <div class="hiring-timeline-list">
                                <div class="timeline-step">
                                    <span class="timeline-dot" aria-hidden="true"></span>
                                    <strong>1. Application Submitted</strong>
                                    <span>Profile & resume sent to hiring team</span>
                                </div>
                                <div class="timeline-step">
                                    <span class="timeline-dot" aria-hidden="true"></span>
                                    <strong>2. Initial Review</strong>
                                    <span>Qualifications & background screening</span>
                                </div>
                                <div class="timeline-step">
                                    <span class="timeline-dot" aria-hidden="true"></span>
                                    <strong>3. Interview & Discussion</strong>
                                    <span>Technical evaluation & culture fit</span>
                                </div>
                                <div class="timeline-step">
                                    <span class="timeline-dot" aria-hidden="true"></span>
                                    <strong>4. Offer & Onboarding</strong>
                                    <span>Candidate selection & joining details</span>
                                </div>
                            </div>
                        </section>

                        {{-- Card 4: Similar Opportunities --}}
                        @if (isset($similarJobs) && $similarJobs->isNotEmpty())
                            <section class="sidebar-info-card">
                                <div class="sidebar-card-header">
                                    <span class="sidebar-card-icon" aria-hidden="true">🔍</span>
                                    <h3>Similar Openings</h3>
                                </div>
                                <div class="similar-jobs-list">
                                    @foreach ($similarJobs as $similar)
                                        <a href="{{ route('jobs.show', $similar) }}" class="similar-job-item">
                                            <strong class="similar-title">{{ $similar->title }}</strong>
                                            <span class="similar-company">{{ $similar->company_name }}</span>
                                            <div class="similar-meta-row">
                                                @if ($similar->salary_min || $similar->salary_max)
                                                    <span class="similar-salary-pill">NPR {{ number_format((float)($similar->salary_min ?? 0)) }}+</span>
                                                @endif
                                                <span class="similar-type-pill">{{ $similar->job_type }}</span>
                                                @if ($similar->location)
                                                    <span class="similar-loc-pill">· {{ Str::limit($similar->location, 16) }}</span>
                                                @endif
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </section>
                        @endif

                        {{-- Card 5: Trust, Safety & Explore --}}
                        <div class="sidebar-trust-box">
                            <span class="trust-icon" aria-hidden="true">🛡️</span>
                            <div>
                                <strong>JobConnect Trust & Safety</strong>
                                <p>This role is posted directly by {{ $job->company_name }}. Never share payment or bank info for job applications.</p>
                            </div>
                        </div>

                        <div class="sidebar-secondary-links">
                            <a class="editorial-opportunities-link" href="{{ route('jobs.index') }}">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                <span>Explore more opportunities</span>
                            </a>
                        </div>
                    </aside>
                </div>
            </main>

        </div>
    </div>
    @include('components.footer')

</body>

</html>
