<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-favicon />
    <title>{{ $job->title }} · Job Details | JobConnect</title>
    @vite(['resources/css/employer/jobs.css', 'resources/css/employer/job-details.css', 'resources/css/employer/sidebar.css', 'resources/css/employer/workspace.css', 'resources/css/notifications.css', 'resources/js/app.js'])
</head>
<body class="employer-workspace">
    <main class="employer-page-shell">
        <x-employer-sidebar />
        <div class="employer-page-content employer-job-details-page">
            <x-employer-workspace-toolbar />

            <nav class="employer-job-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('employer.jobs.index') }}">My Jobs</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $job->title }}</span>
            </nav>

            @if (session('status_message'))
                <div class="employer-flash" role="status">{{ session('status_message') }}</div>
            @endif

            <header class="employer-job-detail-hero">
                <div class="employer-job-detail-title">
                    <span class="employer-page-kicker">EMPLOYER LISTING</span>
                    <div class="employer-job-title-line">
                        <h1>{{ $job->title }}</h1>
                        <span class="employer-listing-status is-{{ $job->status }}"><span class="status-indicator"></span>{{ ucfirst($job->status) }}</span>
                    </div>
                    <p>{{ $job->company_name }} <span aria-hidden="true">·</span> {{ $job->location }}</p>
                </div>
                <div class="employer-job-detail-actions">
                    <a class="employer-action-secondary" href="{{ route('jobs.show', $job) }}" target="_blank" rel="noopener">View public listing ↗</a>
                    <a class="employer-action-primary" href="{{ route('employer.jobs.edit', $job) }}">Edit listing</a>
                </div>
            </header>

            <section class="employer-job-detail-stats" aria-label="Listing performance">
                <article><span>Applications</span><strong>{{ number_format($job->applications_count) }}</strong><a href="{{ route('employer.jobs.applicants', $job) }}">Review candidates →</a></article>
                <article><span>Listing views</span><strong>{{ number_format($job->views_count) }}</strong><small>Total public views</small></article>
                <article><span>Employment type</span><strong>{{ $job->job_type }}</strong><small>Position type</small></article>
                <article><span>Application deadline</span><strong>{{ $job->application_deadline?->format('M j, Y') ?? 'No deadline' }}</strong><small>{{ $job->application_deadline?->isPast() ? 'Deadline passed' : 'Candidate application deadline' }}</small></article>
            </section>

            <div class="employer-job-detail-grid">
                <div class="employer-job-detail-main">
                    <section class="employer-job-detail-card">
                        <h2>Job description</h2>
                        <div class="employer-job-detail-prose">{!! nl2br(e($job->description ?: 'No job description has been added.')) !!}</div>
                    </section>

                    <section class="employer-job-detail-card">
                        <h2>Requirements &amp; qualifications</h2>
                        <div class="employer-job-detail-prose">{!! nl2br(e($job->requirements ?: 'No requirements have been added.')) !!}</div>
                    </section>
                </div>

                <aside class="employer-job-detail-side">
                    <section class="employer-job-detail-card">
                        <h2>Listing information</h2>
                        <dl class="employer-job-detail-list">
                            <div><dt>Company</dt><dd>{{ $job->company_name }}</dd></div>
                            <div><dt>Location</dt><dd>{{ $job->location }}</dd></div>
                            <div><dt>Employment type</dt><dd>{{ $job->job_type }}</dd></div>
                            <div><dt>Monthly salary</dt><dd>
                                @if ($job->salary_min !== null || $job->salary_max !== null)
                                    NPR {{ $job->salary_min !== null ? number_format((float) $job->salary_min) : '—' }} – {{ $job->salary_max !== null ? number_format((float) $job->salary_max) : '—' }}
                                @else
                                    Not specified
                                @endif
                            </dd></div>
                            <div><dt>Posted</dt><dd>{{ $job->created_at?->format('M j, Y') ?? '—' }}</dd></div>
                            <div><dt>Deadline</dt><dd>{{ $job->application_deadline?->format('M j, Y') ?? 'No deadline' }}</dd></div>
                        </dl>
                    </section>
                    <a class="employer-action-primary employer-review-applicants" href="{{ route('employer.jobs.applicants', $job) }}">Review applicants ({{ $job->applications_count }})</a>
                    <a class="employer-back-to-listings" href="{{ route('employer.jobs.index') }}">← Back to My Jobs</a>
                </aside>
            </div>
        </div>
    </main>
</body>
</html>
