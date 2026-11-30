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
    @php
        $deadlinePassed = $job->application_deadline?->lt(today()) ?? false;
        $conversionRate = $job->views_count > 0
            ? round(($job->applications_count / $job->views_count) * 100, 1)
            : null;
        $salaryText = ($job->salary_min !== null || $job->salary_max !== null)
            ? 'NPR ' . ($job->salary_min !== null ? number_format((float) $job->salary_min) : '—') . ' – ' . ($job->salary_max !== null ? number_format((float) $job->salary_max) : '—')
            : 'Not specified';
        $readinessItems = [
            ['label' => 'Job description', 'complete' => filled(trim((string) $job->description))],
            ['label' => 'Requirements', 'complete' => filled(trim((string) $job->requirements))],
            ['label' => 'Salary range', 'complete' => $job->salary_min !== null || $job->salary_max !== null],
            ['label' => 'Application deadline', 'complete' => $job->application_deadline !== null],
        ];
        $readinessCount = collect($readinessItems)->where('complete', true)->count();

        $requirementsText = html_entity_decode((string) ($job->requirements ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $requirementsText = preg_replace('/<\s*br\s*\/?>/i', "\n", $requirementsText);
        $requirementsText = preg_replace('/<\s*li\b[^>]*>/i', '', $requirementsText);
        $requirementsText = preg_replace('/<\s*\/\s*li\s*>/i', "\n", $requirementsText);
        $requirementsText = preg_replace('/<\s*\/\s*(?:p|li|div|h[1-6])\s*>/i', "\n", $requirementsText);
        $requirementsText = strip_tags($requirementsText);
        $requirements = collect(preg_split('/\R/u', trim($requirementsText)) ?: [])
            ->map(function ($line) {
                $line = trim($line);
                $line = preg_replace('/^(?:[-*•▪✓–—]+|\d+[.)])\s+/u', '', $line);
                $line = preg_replace('/^\*\*(.*?)\*\*$/u', '$1', $line);

                return trim($line);
            })
            ->filter()
            ->values();

        $descriptionBlocks = collect(preg_split('/\R/u', trim((string) $job->description)) ?: [])
            ->map(function ($line) {
                $line = trim($line);
                $isBullet = preg_match('/^(?:[-*•▪✓–—]+|\d+[.)])\s+/u', $line) === 1;
                $line = preg_replace('/^\*\*(.*?)\*\*$/u', '$1', $line);
                $line = preg_replace('/^(?:[-*•▪✓–—]+|\d+[.)])\s+/u', '', $line);

                return ['type' => $isBullet ? 'item' : 'text', 'text' => trim($line)];
            })
            ->filter()
            ->filter(fn ($block) => $block['text'] !== '')
            ->values();
    @endphp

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
                <div class="employer-company-mark" aria-hidden="true">{{ strtoupper(substr($job->company_name ?: 'J', 0, 1)) }}</div>
                <div class="employer-job-detail-heading">
                    <div class="employer-job-title-line">
                        <h1>{{ $job->title }}</h1>
                        <span class="employer-listing-status is-{{ $job->status }}"><span class="status-indicator"></span>{{ ucfirst($job->status) }}</span>
                    </div>
                    <p class="employer-job-company">{{ $job->company_name }}</p>
                    <div class="employer-job-meta" aria-label="Listing details">
                        <span><span aria-hidden="true">⌖</span>{{ $job->location }}</span>
                        <span><span aria-hidden="true">▣</span>{{ $job->job_type }}</span>
                        <span><span aria-hidden="true">◷</span>Posted {{ $job->created_at?->format('M j, Y') ?? '—' }}</span>
                        <span><span aria-hidden="true">▦</span>{{ $job->application_deadline?->format('M j, Y') ?? 'No deadline' }}</span>
                    </div>
                </div>
                <div class="employer-job-detail-header-actions">
                    <a class="employer-action-secondary" href="{{ route('jobs.show', $job) }}" target="_blank" rel="noopener">View public listing <span aria-hidden="true">↗</span></a>
                    <a class="employer-action-primary" href="{{ route('employer.jobs.edit', $job) }}">Edit listing</a>
                </div>
            </header>

            <section class="employer-job-detail-stats" aria-label="Job listing highlights">
                <article class="employer-detail-stat-card">
                    <span class="employer-detail-stat-icon" aria-hidden="true">♙</span>
                    <div><span class="employer-detail-stat-label">Applications</span><strong>{{ number_format($job->applications_count) }}</strong><a href="{{ route('employer.jobs.applicants', $job) }}">Review applicants <span aria-hidden="true">→</span></a></div>
                </article>
                <article class="employer-detail-stat-card">
                    <span class="employer-detail-stat-icon" aria-hidden="true">◉</span>
                    <div><span class="employer-detail-stat-label">Listing views</span><strong>{{ number_format($job->views_count) }}</strong><small>Candidate visits</small></div>
                </article>
                <article class="employer-detail-stat-card">
                    <span class="employer-detail-stat-icon" aria-hidden="true">▣</span>
                    <div><span class="employer-detail-stat-label">Employment type</span><strong class="employer-detail-stat-value">{{ $job->job_type }}</strong><small>Position type</small></div>
                </article>
                <article class="employer-detail-stat-card">
                    <span class="employer-detail-stat-icon" aria-hidden="true">▦</span>
                    <div><span class="employer-detail-stat-label">Application deadline</span><strong class="employer-detail-stat-value">{{ $job->application_deadline?->format('M j, Y') ?? 'No deadline' }}</strong><small>{{ $deadlinePassed ? 'Deadline passed' : ($job->status === 'open' ? 'Accepting applications' : 'Listing closed') }}</small></div>
                </article>
            </section>

            <div class="employer-job-detail-grid">
                <div class="employer-job-detail-main">
                    <section class="employer-job-detail-card">
                        <div class="employer-detail-section-heading">
                            <span class="employer-detail-section-icon" aria-hidden="true">▤</span>
                            <div><h2>Job description</h2><p>What candidates see about this role</p></div>
                        </div>
                        <div class="employer-job-detail-prose">
                            @forelse ($descriptionBlocks as $block)
                                @if ($block['type'] === 'item')
                                    <p class="employer-description-list-item"><span aria-hidden="true">•</span><span>{{ $block['text'] }}</span></p>
                                @else
                                    <p>{{ $block['text'] }}</p>
                                @endif
                            @empty
                                <p class="employer-detail-empty-copy">No job description has been added.</p>
                            @endforelse
                        </div>
                    </section>

                    <section class="employer-job-detail-card">
                        <div class="employer-detail-section-heading">
                            <span class="employer-detail-section-icon" aria-hidden="true">✓</span>
                            <div><h2>Requirements &amp; qualifications</h2><p>Skills and experience for this position</p></div>
                        </div>
                        @if ($requirements->isNotEmpty())
                            <ul class="employer-requirements-list">
                                @foreach ($requirements as $requirement)
                                    <li><span aria-hidden="true">✓</span><span>{{ $requirement }}</span></li>
                                @endforeach
                            </ul>
                        @else
                            <p class="employer-detail-empty-copy">No requirements have been added.</p>
                        @endif
                    </section>

                    <section class="employer-job-detail-card employer-performance-card">
                        <div class="employer-detail-section-heading">
                            <span class="employer-detail-section-icon" aria-hidden="true">↗</span>
                            <div><h2>Listing performance</h2><p>Candidate engagement with this listing</p></div>
                        </div>
                        <div class="employer-performance-metrics">
                            <div><span>Total views</span><strong>{{ number_format($job->views_count) }}</strong></div>
                            <div><span>Total applications</span><strong>{{ number_format($job->applications_count) }}</strong></div>
                            <div><span>Application conversion</span><strong>{{ $conversionRate !== null ? rtrim(rtrim(number_format($conversionRate, 1), '0'), '.') . '%' : '—' }}</strong></div>
                        </div>
                        @if ($conversionRate !== null)
                            <div class="employer-conversion-track" role="img" aria-label="{{ $conversionRate }} percent of listing views resulted in applications"><span style="width: {{ min(100, max(0, $conversionRate)) }}%"></span></div>
                            <p class="employer-performance-note">Applications as a share of recorded listing views.</p>
                        @else
                            <p class="employer-performance-empty">Performance will appear after this listing receives its first view.</p>
                        @endif
                    </section>
                </div>

                <aside class="employer-job-detail-side">
                    <section class="employer-job-detail-card employer-listing-info-card">
                        <div class="employer-detail-section-heading">
                            <span class="employer-detail-section-icon" aria-hidden="true">ⓘ</span>
                            <div><h2>Listing information</h2><p>Key details at a glance</p></div>
                        </div>
                        <dl class="employer-job-detail-list">
                            <div><dt>Company</dt><dd>{{ $job->company_name }}</dd></div>
                            <div><dt>Location</dt><dd>{{ $job->location }}</dd></div>
                            <div><dt>Employment type</dt><dd>{{ $job->job_type }}</dd></div>
                            <div><dt>Salary range</dt><dd>{{ $salaryText }}@if ($salaryText !== 'Not specified') <small>/ month</small>@endif</dd></div>
                            <div><dt>Posted</dt><dd>{{ $job->created_at?->format('M j, Y') ?? '—' }}</dd></div>
                            <div><dt>Deadline</dt><dd>{{ $job->application_deadline?->format('M j, Y') ?? 'No deadline' }}</dd></div>
                            <div><dt>Status</dt><dd><span class="employer-info-status is-{{ $job->status }}">{{ ucfirst($job->status) }}</span></dd></div>
                        </dl>
                    </section>

                    <section class="employer-job-detail-card employer-quick-actions-card">
                        <div class="employer-detail-section-heading">
                            <span class="employer-detail-section-icon" aria-hidden="true">⚡</span>
                            <div><h2>Quick actions</h2><p>Manage this job listing</p></div>
                        </div>
                        <a class="employer-action-primary employer-review-applicants" href="{{ route('employer.jobs.applicants', $job) }}">Review applicants <span>{{ number_format($job->applications_count) }}</span></a>
                        <a class="employer-action-secondary employer-quick-action-secondary" href="{{ route('employer.jobs.edit', $job) }}">Edit listing</a>
                        <a class="employer-action-secondary employer-quick-action-secondary" href="{{ route('jobs.show', $job) }}" target="_blank" rel="noopener">View public listing ↗</a>
                        @if ($job->status === 'closed' && in_array(auth()->user()->employerWorkspaceRole(), ['admin', 'recruiter'], true))
                            <form method="POST" action="{{ route('employer.jobs.status', $job) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="open">
                                <button class="employer-action-secondary employer-quick-action-secondary" type="submit">Reopen listing</button>
                            </form>
                        @endif
                    </section>

                    <section class="employer-job-detail-card employer-readiness-card">
                        <div class="employer-detail-section-heading">
                            <span class="employer-detail-section-icon" aria-hidden="true">✓</span>
                            <div><h2>Listing readiness</h2><p>Key information candidates look for</p></div>
                        </div>
                        <div class="employer-readiness-summary"><strong>{{ $readinessCount }} of {{ count($readinessItems) }}</strong><span>details included</span></div>
                        <div class="employer-readiness-track" role="img" aria-label="{{ $readinessCount }} of {{ count($readinessItems) }} key listing details included">
                            <span style="width: {{ ($readinessCount / count($readinessItems)) * 100 }}%"></span>
                        </div>
                        <ul class="employer-readiness-list">
                            @foreach ($readinessItems as $item)
                                <li class="{{ $item['complete'] ? 'is-complete' : 'is-missing' }}">
                                    <span aria-hidden="true">{{ $item['complete'] ? '✓' : '○' }}</span>
                                    <span>{{ $item['label'] }}</span>
                                    <small>{{ $item['complete'] ? 'Added' : 'Missing' }}</small>
                                </li>
                            @endforeach
                        </ul>
                        @if ($readinessCount < count($readinessItems))
                            <p class="employer-readiness-note">Add the missing details so candidates can better assess the role.</p>
                        @else
                            <p class="employer-readiness-note">Your listing includes the key details candidates need to assess the role.</p>
                        @endif
                    </section>

                    <section class="employer-job-detail-card employer-recruitment-next-card">
                        <div class="employer-detail-section-heading">
                            <span class="employer-detail-section-icon" aria-hidden="true">↗</span>
                            <div><h2>Recruitment next steps</h2><p>Keep your hiring process moving</p></div>
                        </div>
                        @if ($job->applications_count > 0)
                            <p>You have {{ number_format($job->applications_count) }} {{ \Illuminate\Support\Str::plural('application', $job->applications_count) }} to review. Check candidate profiles and update their status from the applicant list.</p>
                            <a href="{{ route('employer.jobs.applicants', $job) }}">Open applicant list <span aria-hidden="true">→</span></a>
                        @else
                            <p>No applications have been recorded yet. Keep the listing details current and check back as candidates respond.</p>
                            <a href="{{ route('employer.jobs.edit', $job) }}">Review listing details <span aria-hidden="true">→</span></a>
                        @endif
                    </section>
                </aside>
            </div>
        </div>
    </main>
</body>
</html>
