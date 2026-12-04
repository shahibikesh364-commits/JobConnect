<x-app-layout>
    <x-slot name="title">{{ $candidate->name }} · Candidate Profile</x-slot>

    @php($profile = $candidate->jobSeekerProfile)

    <div class="employer-candidate-profile-page">
        <a class="candidate-profile-back" href="{{ route('employer.applicants.index') }}">
            <span aria-hidden="true">←</span> Back to applicants
        </a>

        <header class="candidate-profile-hero">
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
        </header>

        <div class="candidate-profile-content">
            <div class="candidate-profile-main-column">
                <section class="candidate-profile-card" aria-labelledby="candidate-summary-heading">
                    <div class="candidate-profile-card-heading">
                        <span class="candidate-profile-section-icon" aria-hidden="true">▤</span>
                        <h2 id="candidate-summary-heading">Professional Summary</h2>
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

                <section class="candidate-profile-card" aria-labelledby="candidate-experience-heading">
                    <div class="candidate-profile-card-heading">
                        <span class="candidate-profile-section-icon is-blue" aria-hidden="true">▣</span>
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
            </div>

            <aside class="candidate-profile-side-column" aria-label="Candidate qualifications and links">
                <section class="candidate-profile-card" aria-labelledby="candidate-skills-heading">
                    <div class="candidate-profile-card-heading">
                        <span class="candidate-profile-section-icon is-green" aria-hidden="true">✦</span>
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

                <section class="candidate-profile-card" aria-labelledby="candidate-education-heading">
                    <div class="candidate-profile-card-heading">
                        <span class="candidate-profile-section-icon is-amber" aria-hidden="true">⌂</span>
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
                        <span class="candidate-profile-section-icon is-purple" aria-hidden="true">↗</span>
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
                        <span class="candidate-profile-section-icon is-red" aria-hidden="true">▧</span>
                        <h2 id="candidate-resume-heading">Resume / CV</h2>
                    </div>
                    @if ($profile?->resume_path)
                        <a class="candidate-profile-resume" href="{{ route('employer.applicants.resume', $candidate) }}" target="_blank" rel="noopener noreferrer">
                            <span class="candidate-profile-resume-icon" aria-hidden="true">PDF</span>
                            <span class="candidate-profile-resume-copy">
                                <strong>{{ $profile->resume_original_name ?: 'Resume document' }}</strong>
                                <small>Open shared resume</small>
                            </span>
                            <span aria-hidden="true">↗</span>
                        </a>
                    @else
                        <p class="candidate-profile-empty">No resume was shared with this application.</p>
                    @endif
                </section>
            </aside>
        </div>
    </div>
</x-app-layout>
