<x-app-layout>
    <x-slot name="title">{{ $candidate->name }} · Candidate Profile</x-slot>

    @php($profile = $candidate->jobSeekerProfile)

    <div class="employer-candidate-profile-page">
        <a class="candidate-profile-back" href="{{ route('employer.applicants.index') }}">
            <span aria-hidden="true">←</span> Back to applicants
        </a>

        <header class="employer-candidate-hero">
            <div class="employer-candidate-identity-group">
                <div class="candidate-profile-avatar">
                    @if ($profile?->profile_photo)
                        <img src="{{ asset('storage/' . $profile->profile_photo) }}" alt="Profile photo of {{ $candidate->name }}">
                    @else
                        <span aria-hidden="true">{{ strtoupper(mb_substr($candidate->name, 0, 1)) }}</span>
                    @endif
                </div>
                <div class="candidate-profile-identity">
                    <p class="candidate-profile-eyebrow">APPLICANT PROFILE</p>
                    <h1>{{ $candidate->name }}</h1>
                    <p class="candidate-profile-headline">{{ $profile?->headline ?: 'Professional headline not provided' }}</p>
                    @if (filled($profile?->address))
                        <p class="candidate-profile-location"><span aria-hidden="true">⌖</span> {{ $profile->address }}</p>
                    @endif
                </div>
            </div>

            @if (filled($profile?->experience_level) || filled($profile?->preferred_job_type) || $candidate->skills->isNotEmpty())
                <div class="employer-candidate-highlights" aria-label="Professional highlights">
                    @if (filled($profile?->experience_level))
                        <div class="employer-candidate-highlight">
                            <span>Experience level</span>
                            <strong>{{ $profile->experience_level }}</strong>
                        </div>
                    @endif
                    @if (filled($profile?->preferred_job_type))
                        <div class="employer-candidate-highlight">
                            <span>Preferred work type</span>
                            <strong>{{ $profile->preferred_job_type }}</strong>
                        </div>
                    @endif
                    @if ($candidate->skills->isNotEmpty())
                        <div class="employer-candidate-highlight employer-candidate-highlight-skills">
                            <span>Key skills</span>
                            <div class="employer-candidate-key-skills">
                                @foreach ($candidate->skills->take(4) as $skill)
                                    <span>{{ $skill->name }}</span>
                                @endforeach
                                @if ($candidate->skills->count() > 4)
                                    <span>+{{ $candidate->skills->count() - 4 }}</span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </header>

        <div class="candidate-profile-content">
            <div class="candidate-profile-main-column">
                <section class="candidate-profile-card" aria-labelledby="candidate-summary-heading">
                    <div class="candidate-profile-card-heading">
                        <span class="candidate-profile-section-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6h13M8 12h13M8 18h13"/><path d="M3 6h.01M3 12h.01M3 18h.01"/></svg>
                        </span>
                        <h2 id="candidate-summary-heading">About</h2>
                    </div>
                    @if (filled($profile?->about_me))
                        <div class="candidate-profile-prose">{{ $profile->about_me }}</div>
                    @else
                        <p class="candidate-profile-empty">No professional summary has been added.</p>
                    @endif
                    @if (filled($profile?->career_objective))
                        <div class="candidate-profile-subsection">
                            <h3>Career Objective</h3>
                            <div class="candidate-profile-prose">{{ $profile->career_objective }}</div>
                        </div>
                    @endif
                </section>

                <section class="candidate-profile-card" aria-labelledby="candidate-skills-heading">
                    <div class="candidate-profile-card-heading">
                        <span class="candidate-profile-section-icon is-green" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"/></svg>
                        </span>
                        <h2 id="candidate-skills-heading">Skills</h2>
                    </div>
                    @if ($candidate->skills->isNotEmpty())
                        <ul class="candidate-profile-skills">
                            @foreach ($candidate->skills as $skill)
                                <li>{{ $skill->name }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="candidate-profile-empty">No skills have been added.</p>
                    @endif
                </section>

                <section class="candidate-profile-card" aria-labelledby="candidate-experience-heading">
                    <div class="candidate-profile-card-heading">
                        <span class="candidate-profile-section-icon is-blue" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18M10 12v2h4v-2"/></svg>
                        </span>
                        <h2 id="candidate-experience-heading">Work Experience</h2>
                    </div>
                    @forelse ($candidate->workExperiences as $experience)
                        <article class="candidate-profile-record">
                            <div class="candidate-profile-record-heading">
                                <div>
                                    <h3>{{ $experience->job_title }}</h3>
                                    <p>{{ $experience->company_name }}@if ($experience->employment_type) <span>·</span> {{ $experience->employment_type }}@endif</p>
                                </div>
                                <span class="candidate-profile-record-date">
                                    {{ $experience->start_date?->format('M Y') ?? 'Date not provided' }}
                                    –
                                    {{ $experience->currently_working ? 'Present' : ($experience->end_date?->format('M Y') ?? 'Present') }}
                                </span>
                            </div>
                            @if (filled($experience->description))
                                <div class="candidate-profile-prose">{{ $experience->description }}</div>
                            @endif
                        </article>
                    @empty
                        <p class="candidate-profile-empty">No work experience has been added.</p>
                    @endforelse
                </section>

                <section class="candidate-profile-card" aria-labelledby="candidate-snapshot-heading">
                    <div class="candidate-profile-card-heading">
                        <span class="candidate-profile-section-icon is-purple" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5M4 19h16"/><path d="m7 15 4-4 3 2 5-6"/></svg>
                        </span>
                        <h2 id="candidate-snapshot-heading">Career Snapshot</h2>
                    </div>
                    <div class="candidate-profile-snapshot-stats">
                        <div><strong>{{ $candidate->skills->count() }}</strong><span>Skills</span></div>
                        <div><strong>{{ $candidate->workExperiences->count() }}</strong><span>Roles</span></div>
                        <div><strong>{{ $candidate->education->count() }}</strong><span>Qualifications</span></div>
                    </div>
                    @if ($latestExperience || $latestEducation)
                        <div class="candidate-profile-snapshot-details">
                            @if ($latestExperience)
                                <p><span>Recent role</span><strong>{{ $latestExperience->job_title }} · {{ $latestExperience->company_name }}</strong></p>
                            @endif
                            @if ($latestEducation)
                                <p><span>Education</span><strong>{{ $latestEducation->degree }} · {{ $latestEducation->institution }}</strong></p>
                            @endif
                        </div>
                    @endif
                </section>
            </div>

            <aside class="candidate-profile-side-column" aria-label="Candidate qualifications and links">
                <section class="candidate-profile-card" aria-labelledby="candidate-education-heading">
                    <div class="candidate-profile-card-heading">
                        <span class="candidate-profile-section-icon is-amber" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m2 9 10-5 10 5-10 5-10-5Z"/><path d="M6 11v5c3.5 3 8.5 3 12 0v-5M22 9v6"/></svg>
                        </span>
                        <h2 id="candidate-education-heading">Education</h2>
                    </div>
                    @forelse ($candidate->education as $education)
                        <article class="candidate-profile-record">
                            <div class="candidate-profile-record-heading">
                                <div>
                                    <h3>{{ $education->degree }}</h3>
                                    <p>{{ $education->institution }}</p>
                                </div>
                                @if ($education->graduation_year)
                                    <span class="candidate-profile-record-date">{{ $education->graduation_year }}</span>
                                @endif
                            </div>
                            @if ($education->field_of_study)
                                <p class="candidate-profile-record-meta">{{ $education->field_of_study }}</p>
                            @endif
                            @if (filled($education->description))
                                <div class="candidate-profile-prose">{{ $education->description }}</div>
                            @endif
                        </article>
                    @empty
                        <p class="candidate-profile-empty">No education has been added.</p>
                    @endforelse
                </section>

                <section class="candidate-profile-card" aria-labelledby="candidate-links-heading">
                    <div class="candidate-profile-card-heading">
                        <span class="candidate-profile-section-icon is-purple" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M13 5h6v6M19 5l-9 9"/><path d="M19 13v5a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h5"/></svg>
                        </span>
                        <h2 id="candidate-links-heading">Professional Links</h2>
                    </div>
                    <div class="candidate-profile-links">
                        @foreach ([['LinkedIn', $profile?->linkedin_url], ['GitHub', $profile?->github_url], ['Portfolio', $profile?->portfolio_url]] as [$label, $url])
                            @if (filled($url))
                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $label }} <span aria-hidden="true">↗</span></a>
                            @endif
                        @endforeach
                    </div>
                    @if (blank($profile?->linkedin_url) && blank($profile?->github_url) && blank($profile?->portfolio_url))
                        <p class="candidate-profile-empty">No professional links have been added.</p>
                    @endif
                </section>

                <section class="candidate-profile-card" aria-labelledby="candidate-resume-heading">
                    <div class="candidate-profile-card-heading">
                        <span class="candidate-profile-section-icon is-red" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h8"/></svg>
                        </span>
                        <h2 id="candidate-resume-heading">Resume / CV</h2>
                    </div>
                    @if ($profile?->resume_path)
                        @php($resumeName = $profile->resume_original_name ?: basename($profile->resume_path))
                        @php($resumeType = strtoupper(pathinfo($resumeName, PATHINFO_EXTENSION) ?: 'FILE'))
                        <div class="candidate-profile-resume">
                            <span class="candidate-profile-resume-icon" aria-hidden="true">{{ $resumeType }}</span>
                            <span class="candidate-profile-resume-copy">
                                <strong>{{ $resumeName }}</strong>
                                <small>{{ $resumeType }} document</small>
                            </span>
                        </div>
                        <div class="candidate-profile-resume-actions">
                            <a href="{{ route('employer.applicants.resume', $candidate) }}" target="_blank" rel="noopener noreferrer">Open resume <span aria-hidden="true">↗</span></a>
                            <a href="{{ route('employer.applicants.resume', ['applicant' => $candidate->id, 'download' => 1]) }}">Download</a>
                        </div>
                    @else
                        <p class="candidate-profile-empty">No resume was shared with this application.</p>
                    @endif
                </section>

                <section class="candidate-profile-card" aria-labelledby="candidate-applications-heading">
                    <div class="candidate-profile-card-heading">
                        <span class="candidate-profile-section-icon is-blue" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6h13M8 12h13M8 18h13"/><path d="M3 6h.01M3 12h.01M3 18h.01"/></svg>
                        </span>
                        <h2 id="candidate-applications-heading">Application Activity</h2>
                    </div>
                    <div class="candidate-profile-applications">
                        @foreach ($employerApplications as $application)
                            <article class="candidate-profile-application">
                                <div>
                                    <h3>{{ $application->job?->title ?: 'Job listing' }}</h3>
                                    <p>{{ $application->created_at?->format('M j, Y') ?: 'Date not available' }}</p>
                                </div>
                                <span class="candidate-profile-application-status">{{ str($application->status)->replace('_', ' ')->title() }}</span>
                            </article>
                        @endforeach
                    </div>
                    @if ($employerApplicationCount > $employerApplications->count())
                        <p class="candidate-profile-application-more">+ {{ $employerApplicationCount - $employerApplications->count() }} more application{{ $employerApplicationCount - $employerApplications->count() === 1 ? '' : 's' }}</p>
                    @endif
                </section>

            </aside>
        </div>
    </div>
</x-app-layout>
