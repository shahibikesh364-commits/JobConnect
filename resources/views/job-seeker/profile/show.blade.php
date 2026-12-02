<x-app-layout>
    <x-slot name="title">My Profile</x-slot>
    <x-slot name="header">
        <div class="profile-header-main">
            <div class="profile-page-heading">
                <p class="profile-label">MY CAREER</p>
                <h1>My Profile</h1>
                <p>Manage your professional identity, experience, and application readiness.</p>
            </div>
        </div>
    </x-slot>

    @php
        $strengthLabel = match (true) {
            $completion >= 90 => 'All-Star',
            $completion >= 70 => 'Strong',
            $completion >= 40 => 'Intermediate',
            default => 'Getting Started',
        };
        $missingItems = [];
        if (blank($profile?->headline)) {
            $missingItems[] = 'Add a professional headline';
        }
        if (blank($profile?->about_me)) {
            $missingItems[] = 'Write an About summary';
        }
        if ($skills->isEmpty()) {
            $missingItems[] = 'Add your core skills';
        }
        if (blank($profile?->resume_path)) {
            $missingItems[] = 'Upload your Resume / CV';
        }
        if (blank($profile?->linkedin_url) && blank($profile?->github_url) && blank($profile?->portfolio_url)) {
            $missingItems[] = 'Link LinkedIn, GitHub, or Portfolio';
        }
        $isSeeking = $profile?->employment_status
            && in_array(mb_strtolower($profile->employment_status), ['actively looking', 'open to opportunities'], true);
    @endphp

    <div class="pro-profile-page">
        {{-- Top Profile Header Card --}}
        <section class="pro-hero-card" aria-labelledby="candidate-name">
            <div class="pro-hero-banner" aria-hidden="true">
                <div class="pro-hero-pattern"></div>
                <span class="pro-member-badge">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Member since {{ $user->created_at?->format('M Y') ?? date('M Y') }}
                </span>
            </div>

            <div class="pro-hero-body">
                <div class="pro-hero-avatar-wrap">
                    <div class="pro-hero-avatar">
                        @if ($profile?->profile_photo)
                            <img src="{{ asset('storage/' . $profile->profile_photo) }}" alt="Profile photo of {{ $user->name }}">
                        @else
                            <span aria-hidden="true">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        @endif
                    </div>
                    @if ($isSeeking)
                        <span class="pro-avatar-status-dot" title="{{ $profile->employment_status }}"></span>
                    @endif
                </div>

                <div class="pro-hero-main">
                    <div class="pro-hero-identity">
                        <div class="pro-name-row">
                            <h2 id="candidate-name">{{ $user->name }}</h2>
                            @if ($profile?->employment_status)
                                <span class="pro-status-pill {{ $isSeeking ? 'is-seeking' : '' }}">
                                    @if ($isSeeking)<span class="pro-pulse-dot" aria-hidden="true"></span>@endif
                                    {{ $profile->employment_status }}
                                </span>
                            @endif
                        </div>

                        @if ($profile?->headline)
                            <p class="pro-headline">{{ $profile->headline }}</p>
                        @else
                            <a href="{{ route('job-seeker.profile.edit') }}" class="pro-headline-placeholder">
                                + Add a professional headline (e.g. Full-Stack Developer, UI/UX Designer)
                            </a>
                        @endif

                        <div class="pro-meta-strip" aria-label="Quick details">
                            @if ($profile?->address)
                                <span class="pro-meta-item">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    {{ $profile->address }}
                                </span>
                            @endif
                            <span class="pro-meta-item">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                {{ $user->email }}
                            </span>
                            @if ($profile?->preferred_job_type)
                                <span class="pro-meta-item">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                                    {{ $profile->preferred_job_type }}
                                </span>
                            @endif
                            @if ($profile?->experience_level)
                                <span class="pro-meta-item">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                    {{ $profile->experience_level }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="pro-hero-actions">
                        <a href="{{ route('job-seeker.profile.edit') }}" class="pro-btn-primary">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                            Edit Profile
                        </a>
                        @if ($profile?->resume_path)
                            <a href="{{ asset('storage/' . $profile->resume_path) }}" target="_blank" rel="noopener noreferrer" class="pro-btn-secondary">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                                View Resume
                            </a>
                        @else
                            <a href="{{ route('job-seeker.profile.edit') }}#resume" class="pro-btn-secondary">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                                Upload Resume
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- Two-Column Profile Content --}}
        <div class="pro-layout-grid">
            {{-- Left Main Column --}}
            <div class="pro-main-col">
                {{-- About Section --}}
                <section class="pro-card" aria-labelledby="about-heading">
                    <div class="pro-card-header">
                        <div class="pro-card-title-group">
                            <span class="pro-section-icon">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </span>
                            <h3 id="about-heading">About</h3>
                        </div>
                        <a href="{{ route('job-seeker.profile.edit') }}" class="pro-card-edit-link">Edit</a>
                    </div>

                    @if ($profile?->about_me)
                        <div class="pro-prose">{!! nl2br(e($profile->about_me)) !!}</div>
                    @else
                        <div class="pro-empty-inline">
                            <div class="pro-empty-copy">
                                <strong>Introduce yourself to employers</strong>
                                <p>Share a concise summary of your background, core strengths, and the type of impact you want to make.</p>
                            </div>
                            <a href="{{ route('job-seeker.profile.edit') }}" class="pro-empty-cta">Add summary →</a>
                        </div>
                    @endif

                    @if ($profile?->career_objective)
                        <div class="pro-objective-box">
                            <span class="pro-objective-label">Career Objective</span>
                            <p>{{ $profile->career_objective }}</p>
                        </div>
                    @endif
                </section>

                {{-- Work Experience Section --}}
                <section class="pro-card" aria-labelledby="experience-heading">
                    <div class="pro-card-header">
                        <div class="pro-card-title-group">
                            <span class="pro-section-icon">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                            </span>
                            <h3 id="experience-heading">Work Experience</h3>
                            <span class="pro-count-badge">{{ $workExperiences->count() }}</span>
                        </div>
                        <a href="{{ route('job-seeker.profile.edit') }}" class="pro-card-edit-link">Manage</a>
                    </div>

                    @if ($workExperiences->isNotEmpty())
                        <div class="pro-timeline">
                            @foreach ($workExperiences as $experience)
                                <article class="pro-timeline-item">
                                    <div class="pro-timeline-marker" aria-hidden="true">
                                        <span></span>
                                    </div>
                                    <div class="pro-timeline-content">
                                        <div class="pro-timeline-top">
                                            <div>
                                                <h4>{{ $experience->job_title }}</h4>
                                                <div class="pro-timeline-sub">
                                                    <span class="pro-company-name">{{ $experience->company_name }}</span>
                                                    @if ($experience->employment_type)
                                                        <span class="pro-dot-sep" aria-hidden="true">·</span>
                                                        <span class="pro-type-badge">{{ $experience->employment_type }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <span class="pro-date-pill">
                                                {{ $experience->start_date?->format('M Y') ?? 'Date not set' }} – {{ $experience->currently_working ? 'Present' : ($experience->end_date?->format('M Y') ?? 'Present') }}
                                            </span>
                                        </div>
                                        @if ($experience->description)
                                            <div class="pro-timeline-desc">{!! nl2br(e($experience->description)) !!}</div>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="pro-empty-inline">
                            <div class="pro-empty-copy">
                                <strong>No work experience listed yet</strong>
                                <p>Add past roles, internships, or freelance projects to highlight your hands-on experience.</p>
                            </div>
                            <a href="{{ route('job-seeker.profile.edit') }}" class="pro-empty-cta">Add experience →</a>
                        </div>
                    @endif
                </section>

                {{-- Education Section --}}
                <section class="pro-card" aria-labelledby="education-heading">
                    <div class="pro-card-header">
                        <div class="pro-card-title-group">
                            <span class="pro-section-icon">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                            </span>
                            <h3 id="education-heading">Education</h3>
                            <span class="pro-count-badge">{{ $education->count() }}</span>
                        </div>
                        <a href="{{ route('job-seeker.profile.edit') }}" class="pro-card-edit-link">Manage</a>
                    </div>

                    @if ($education->isNotEmpty())
                        <div class="pro-timeline">
                            @foreach ($education as $item)
                                <article class="pro-timeline-item">
                                    <div class="pro-timeline-marker education" aria-hidden="true">
                                        <span></span>
                                    </div>
                                    <div class="pro-timeline-content">
                                        <div class="pro-timeline-top">
                                            <div>
                                                <h4>{{ $item->degree }}</h4>
                                                <div class="pro-timeline-sub">
                                                    <span class="pro-company-name">{{ $item->institution }}</span>
                                                    @if ($item->field_of_study)
                                                        <span class="pro-dot-sep" aria-hidden="true">·</span>
                                                        <span class="pro-type-badge">{{ $item->field_of_study }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            @if ($item->graduation_year)
                                                <span class="pro-date-pill">Class of {{ $item->graduation_year }}</span>
                                            @endif
                                        </div>
                                        @if ($item->description)
                                            <div class="pro-timeline-desc">{!! nl2br(e($item->description)) !!}</div>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="pro-empty-inline">
                            <div class="pro-empty-copy">
                                <strong>Add your academic background</strong>
                                <p>Include your degrees, certifications, or relevant coursework.</p>
                            </div>
                            <a href="{{ route('job-seeker.profile.edit') }}" class="pro-empty-cta">Add education →</a>
                        </div>
                    @endif
                </section>

                {{-- Skills Section --}}
                <section class="pro-card" aria-labelledby="skills-heading">
                    <div class="pro-card-header">
                        <div class="pro-card-title-group">
                            <span class="pro-section-icon">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            </span>
                            <h3 id="skills-heading">Skills &amp; Competencies</h3>
                            <span class="pro-count-badge">{{ $skills->count() }}</span>
                        </div>
                        <a href="{{ route('job-seeker.profile.edit') }}" class="pro-card-edit-link">Edit</a>
                    </div>

                    @if ($skills->isNotEmpty())
                        <div class="pro-skills-grid">
                            @foreach ($skills as $skill)
                                <span class="pro-skill-pill">{{ $skill->name }}</span>
                            @endforeach
                        </div>
                    @else
                        <div class="pro-empty-inline">
                            <div class="pro-empty-copy">
                                <strong>Highlight your technical &amp; soft skills</strong>
                                <p>Adding skills helps employers match your profile to relevant open roles.</p>
                            </div>
                            <a href="{{ route('job-seeker.profile.edit') }}" class="pro-empty-cta">Add skills →</a>
                        </div>
                    @endif
                </section>

                {{-- Career Activity & Applications --}}
                <section class="pro-card" aria-labelledby="activity-heading">
                    <div class="pro-card-header">
                        <div class="pro-card-title-group">
                            <span class="pro-section-icon">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                            </span>
                            <h3 id="activity-heading">Career Activity</h3>
                        </div>
                        <a href="{{ route('applications.mine') }}" class="pro-card-edit-link">View all →</a>
                    </div>

                    <div class="pro-activity-stats">
                        <a href="{{ route('applications.mine') }}" class="pro-activity-stat">
                            <small>Applications Sent</small>
                            <strong>{{ $applicationsCount }}</strong>
                            <span>Track application status</span>
                        </a>
                        <a href="{{ route('applications.mine') }}" class="pro-activity-stat">
                            <small>Shortlisted / Interviews</small>
                            <strong>{{ $interviewsCount }}</strong>
                            <span>Active employer interest</span>
                        </a>
                        <a href="{{ route('saved-jobs.index') }}" class="pro-activity-stat">
                            <small>Saved Jobs</small>
                            <strong>{{ $savedJobsCount }}</strong>
                            <span>Bookmarked opportunities</span>
                        </a>
                    </div>

                    @if ($recentApplications->isNotEmpty())
                        <div class="pro-recent-apps">
                            <span class="pro-sub-kicker">Recent Applications</span>
                            @foreach ($recentApplications as $application)
                                @if ($application->job)
                                    <a href="{{ route('jobs.show', $application->job) }}" class="pro-recent-app-row">
                                        <div class="pro-recent-app-copy">
                                            <strong>{{ $application->job->title }}</strong>
                                            <span>{{ $application->job->company_name }} · Applied {{ $application->created_at?->diffForHumans() }}</span>
                                        </div>
                                        <span class="pro-app-status-pill is-{{ str_replace('_', '-', $application->status ?? 'pending') }}">
                                            {{ ucfirst(str_replace('_', ' ', $application->status ?? 'submitted')) }}
                                        </span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="pro-empty-inline pro-activity-empty">
                            <div class="pro-empty-copy">
                                <strong>Ready to start applying?</strong>
                                <p>Your profile is set up to attach directly to job applications across JobConnect.</p>
                            </div>
                            <a href="{{ route('jobs.index') }}" class="pro-empty-cta">Browse open jobs →</a>
                        </div>
                    @endif
                </section>

                {{-- Recruiter Readiness Overview --}}
                @php
                    $readinessChecks = [
                        [
                            'label' => 'Identity & Headline',
                            'done' => filled($profile?->headline) && filled($profile?->address),
                            'detail' => filled($profile?->headline) ? 'Headline and location visible to recruiters' : 'Add a headline to stand out in search',
                        ],
                        [
                            'label' => 'About & Objective',
                            'done' => filled($profile?->about_me),
                            'detail' => filled($profile?->about_me) ? 'Summary ready for hiring managers' : 'Write a brief bio about your strengths',
                        ],
                        [
                            'label' => 'Experience & Skills',
                            'done' => ($workExperiences->isNotEmpty() || $education->isNotEmpty()) && $skills->isNotEmpty(),
                            'detail' => $skills->isNotEmpty() ? 'Skills and background indexed for matching' : 'Add skills so employers can match you',
                        ],
                        [
                            'label' => 'Resume / CV File',
                            'done' => filled($profile?->resume_path),
                            'detail' => filled($profile?->resume_path) ? 'CV attached automatically to applications' : 'Upload a PDF or DOCX resume',
                        ],
                    ];
                @endphp
                <section class="pro-card" aria-labelledby="readiness-heading">
                    <div class="pro-card-header">
                        <div class="pro-card-title-group">
                            <span class="pro-section-icon">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                            </span>
                            <h3 id="readiness-heading">Recruiter Visibility &amp; Readiness</h3>
                        </div>
                        <a href="{{ route('job-seeker.profile.edit') }}" class="pro-card-edit-link">Update</a>
                    </div>

                    <div class="pro-readiness-grid">
                        @foreach ($readinessChecks as $check)
                            <div class="pro-readiness-item {{ $check['done'] ? 'is-ready' : 'is-pending' }}">
                                <div class="pro-readiness-top">
                                    <span class="pro-readiness-icon" aria-hidden="true">
                                        @if ($check['done'])
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                        @else
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
                                        @endif
                                    </span>
                                    <strong>{{ $check['label'] }}</strong>
                                </div>
                                <p>{{ $check['detail'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

            {{-- Right Sidebar --}}
            <aside class="pro-side-col" aria-label="Profile sidebar">
                {{-- Profile Strength Card --}}
                <section class="pro-card pro-strength-card" aria-label="Profile strength">
                    <div class="pro-strength-head">
                        <div>
                            <span class="pro-side-kicker">Profile Strength</span>
                            <h4>{{ $strengthLabel }}</h4>
                        </div>
                        <span class="pro-strength-pct">{{ $completion }}%</span>
                    </div>
                    <div class="pro-progress-track" role="progressbar" aria-valuenow="{{ $completion }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="pro-progress-fill" style="width: {{ min(100, max(0, $completion)) }}%"></div>
                    </div>
                    @if (!empty($missingItems))
                        <ul class="pro-checklist">
                            @foreach (array_slice($missingItems, 0, 4) as $item)
                                <li>
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="16"/><line x1="8" x2="16" y1="12" y2="12"/></svg>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route('job-seeker.profile.edit') }}" class="pro-strength-btn">Complete profile →</a>
                    @else
                        <p class="pro-strength-done">Your profile is 100% complete and ready to impress recruiters.</p>
                    @endif
                </section>

                {{-- Resume / CV Card --}}
                <section class="pro-card" aria-labelledby="resume-heading">
                    <div class="pro-card-header compact">
                        <h3 id="resume-heading">Resume / CV</h3>
                        <a href="{{ route('job-seeker.profile.edit') }}" class="pro-card-edit-link">{{ $profile?->resume_path ? 'Update' : 'Upload' }}</a>
                    </div>

                    @if ($profile?->resume_path)
                        <div class="pro-resume-box">
                            <span class="pro-resume-ext">{{ strtoupper(pathinfo($profile->resume_original_name ?? $profile->resume_path, PATHINFO_EXTENSION) ?: 'PDF') }}</span>
                            <div class="pro-resume-info">
                                <strong>{{ $profile->resume_original_name ?? 'Resume document' }}</strong>
                                <small>Attached to job applications</small>
                            </div>
                        </div>
                        <a href="{{ asset('storage/' . $profile->resume_path) }}" target="_blank" rel="noopener noreferrer" class="pro-resume-open-btn">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" x2="21" y1="14" y2="3"/></svg>
                            Open Resume
                        </a>
                    @else
                        <div class="pro-side-empty">
                            <p>No resume uploaded yet. Attach your CV to apply faster.</p>
                            <a href="{{ route('job-seeker.profile.edit') }}">Upload Resume →</a>
                        </div>
                    @endif
                </section>

                {{-- Contact Information Card --}}
                <section class="pro-card" aria-labelledby="contact-heading">
                    <div class="pro-card-header compact">
                        <h3 id="contact-heading">Contact Details</h3>
                    </div>
                    <div class="pro-contact-list">
                        <div class="pro-contact-row">
                            <span class="pro-contact-icon">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            </span>
                            <div class="pro-contact-copy">
                                <small>Email</small>
                                <strong>{{ $user->email }}</strong>
                            </div>
                        </div>
                        <div class="pro-contact-row">
                            <span class="pro-contact-icon">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </span>
                            <div class="pro-contact-copy">
                                <small>Phone</small>
                                <strong class="{{ $profile?->phone ? '' : 'is-muted' }}">{{ $profile?->phone ?: 'Not provided' }}</strong>
                            </div>
                        </div>
                        <div class="pro-contact-row">
                            <span class="pro-contact-icon">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            </span>
                            <div class="pro-contact-copy">
                                <small>Location</small>
                                <strong class="{{ $profile?->address ? '' : 'is-muted' }}">{{ $profile?->address ?: 'Not provided' }}</strong>
                            </div>
                        </div>
                        @if ($profile?->date_of_birth)
                            <div class="pro-contact-row">
                                <span class="pro-contact-icon">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                                </span>
                                <div class="pro-contact-copy">
                                    <small>Date of Birth</small>
                                    <strong>{{ $profile->date_of_birth->format('M j, Y') }}</strong>
                                </div>
                            </div>
                        @endif
                    </div>
                </section>

                {{-- Career Preferences Card --}}
                <section class="pro-card" aria-labelledby="preferences-heading">
                    <div class="pro-card-header compact">
                        <h3 id="preferences-heading">Career Preferences</h3>
                        <a href="{{ route('job-seeker.profile.edit') }}" class="pro-card-edit-link">Edit</a>
                    </div>
                    <div class="pro-pref-list">
                        <div class="pro-pref-item">
                            <small>Availability</small>
                            <strong class="{{ $profile?->employment_status ? '' : 'is-muted' }}">{{ $profile?->employment_status ?: 'Not specified' }}</strong>
                        </div>
                        <div class="pro-pref-item">
                            <small>Preferred Work Type</small>
                            <strong class="{{ $profile?->preferred_job_type ? '' : 'is-muted' }}">{{ $profile?->preferred_job_type ?: 'Not specified' }}</strong>
                        </div>
                        <div class="pro-pref-item">
                            <small>Experience Level</small>
                            <strong class="{{ $profile?->experience_level ? '' : 'is-muted' }}">{{ $profile?->experience_level ?: 'Not specified' }}</strong>
                        </div>
                    </div>
                </section>

                {{-- Professional Links Card --}}
                <section class="pro-card" aria-labelledby="links-heading">
                    <div class="pro-card-header compact">
                        <h3 id="links-heading">Professional Links</h3>
                        <a href="{{ route('job-seeker.profile.edit') }}" class="pro-card-edit-link">Edit</a>
                    </div>
                    <div class="pro-links-list">
                        @foreach ([['LinkedIn', $profile?->linkedin_url], ['GitHub', $profile?->github_url], ['Portfolio', $profile?->portfolio_url]] as [$label, $url])
                            @php($iconName = strtolower($label))
                            @if ($url)
                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="pro-social-item">
                                    <span class="pro-social-icon {{ $iconName }}" aria-hidden="true">
                                        @include('job-seeker.profile.partials.social-icon', ['iconName' => $iconName])
                                    </span>
                                    <span class="pro-social-name">{{ $label }}</span>
                                    <svg class="pro-ext-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" x2="21" y1="14" y2="3"/></svg>
                                </a>
                            @else
                                <div class="pro-social-item is-missing">
                                    <span class="pro-social-icon {{ $iconName }}" aria-hidden="true">
                                        @include('job-seeker.profile.partials.social-icon', ['iconName' => $iconName])
                                    </span>
                                    <span class="pro-social-name">{{ $label }}</span>
                                    <small>Not added</small>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </section>

                {{-- Quick Shortcuts Card --}}
                <section class="pro-card" aria-labelledby="shortcuts-heading">
                    <div class="pro-card-header compact">
                        <h3 id="shortcuts-heading">Job Search Shortcuts</h3>
                    </div>
                    <div class="pro-shortcuts-list">
                        <a href="{{ route('jobs.index') }}" class="pro-shortcut-item">
                            <span>Browse Open Jobs</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                        </a>
                        <a href="{{ route('applications.mine') }}" class="pro-shortcut-item">
                            <span>My Applications ({{ $applicationsCount }})</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                        </a>
                        <a href="{{ route('saved-jobs.index') }}" class="pro-shortcut-item">
                            <span>Saved Jobs ({{ $savedJobsCount }})</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                        </a>
                    </div>
                </section>
            </aside>
        </div>
    </div>
</x-app-layout>
