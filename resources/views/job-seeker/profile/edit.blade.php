<x-app-layout>
    <x-slot name="title">Edit Profile</x-slot>
    <x-slot name="header">
        <div class="profile-header-main profile-editor-header-main">
            <div class="profile-page-heading">
                <p class="profile-label">MY CAREER</p>
                <h1>Edit Profile</h1>
                <p>Update your personal details, career history, skills, and resume.</p>
            </div>
        </div>
    </x-slot>

    <div class="pro-edit-page">
        @if ($errors->any())
            <div class="pro-edit-alert" role="alert">
                <span class="pro-edit-alert-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
                </span>
                <div>
                    <strong>Please review the highlighted information</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form id="profile-edit-form" class="pro-edit-form" method="POST" action="{{ route('job-seeker.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Top Editor Toolbar --}}
            <div class="pro-edit-toolbar">
                <div class="pro-edit-toolbar-left">
                    <div class="pro-edit-toolbar-avatar">
                        @if ($profile?->profile_photo)
                            <img src="{{ asset('storage/' . $profile->profile_photo) }}" alt="{{ $user->name }}">
                        @else
                            <span>{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        @endif
                    </div>
                    <div class="pro-edit-toolbar-copy">
                        <strong>{{ $user->name }}</strong>
                        <span>{{ $profile?->headline ?: $user->email }}</span>
                    </div>
                </div>

                <div class="pro-edit-toolbar-actions">
                    <a href="{{ route('job-seeker.profile.show') }}" class="pro-edit-cancel-btn">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                        Back to Profile
                    </a>
                    <button type="submit" class="pro-edit-save-btn">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        Save Changes
                    </button>
                </div>
            </div>

            {{-- Balanced 2-Column Workspace --}}
            <div class="pro-edit-workspace">
                {{-- Left Column: Identity, Summary, Skills & Links --}}
                <div class="pro-edit-col">
                    {{-- 1. Photo & Personal Details --}}
                    <section id="section-photo" class="pro-edit-card">
                        <div class="pro-edit-card-header">
                            <div class="pro-edit-title-group">
                                <span class="pro-edit-icon">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                </span>
                                <div>
                                    <h2>Photo &amp; Personal Details</h2>
                                    <p>Your profile photo, name, and primary contact information.</p>
                                </div>
                            </div>
                        </div>

                        <div class="pro-edit-photo-box">
                            <div class="pro-edit-avatar-wrap">
                                @if ($profile?->profile_photo)
                                    <img class="pro-edit-avatar" src="{{ asset('storage/' . $profile->profile_photo) }}" alt="Current profile photo">
                                @else
                                    <span class="pro-edit-avatar placeholder" aria-hidden="true">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                                @endif
                            </div>
                            <div class="pro-edit-photo-meta">
                                <strong>Profile Photo</strong>
                                <p>Clear headshot · JPG, PNG, or WebP up to 4 MB.</p>
                                <div class="pro-edit-file-row">
                                    <label class="pro-edit-file-trigger">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                                        <span>Choose Photo</span>
                                        <input type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" onchange="this.closest('.pro-edit-file-row').querySelector('.pro-file-chosen').textContent = this.files[0]?.name || 'No file selected'">
                                    </label>
                                    <span class="pro-file-chosen">Appears after saving</span>
                                </div>
                            </div>
                        </div>

                        <div class="pro-edit-grid">
                            <label class="pro-edit-field">
                                <span>Full Name <em class="req">*</em></span>
                                <input name="name" value="{{ old('name', $user->name) }}" required autocomplete="name" placeholder="Your full name">
                            </label>
                            <label class="pro-edit-field">
                                <span>Email Address <em class="req">*</em></span>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email" placeholder="you@example.com">
                            </label>
                            <label class="pro-edit-field">
                                <span>Phone Number</span>
                                <input type="tel" name="phone" value="{{ old('phone', $profile?->phone) }}" autocomplete="tel" placeholder="+977 98XXXXXXXX">
                            </label>
                            <label class="pro-edit-field">
                                <span>Date of Birth</span>
                                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $profile?->date_of_birth?->format('Y-m-d')) }}">
                            </label>
                            <label class="pro-edit-field full">
                                <span>Location / Address</span>
                                <input name="address" value="{{ old('address', $profile?->address) }}" autocomplete="street-address" placeholder="e.g. Kathmandu, Nepal">
                            </label>
                        </div>
                    </section>

                    {{-- 2. Professional Summary & Preferences --}}
                    <section id="section-summary" class="pro-edit-card">
                        <div class="pro-edit-card-header">
                            <div class="pro-edit-title-group">
                                <span class="pro-edit-icon indigo">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/></svg>
                                </span>
                                <div>
                                    <h2>Professional Summary &amp; Preferences</h2>
                                    <p>Define your headline, career focus, and job search availability.</p>
                                </div>
                            </div>
                        </div>

                        <div class="pro-edit-grid">
                            <label class="pro-edit-field full">
                                <span>Professional Headline</span>
                                <input name="headline" value="{{ old('headline', $profile?->headline) }}" maxlength="160" placeholder="e.g. Junior Full-Stack Developer · Laravel &amp; React">
                            </label>

                            <div class="pro-edit-grid-3 full">
                                <label class="pro-edit-field">
                                    <span>Experience Level</span>
                                    <select name="experience_level">
                                        <option value="">Select level</option>
                                        @foreach (['Entry level', 'Mid level', 'Senior', 'Executive'] as $level)
                                            <option value="{{ $level }}" @selected(old('experience_level', $profile?->experience_level) === $level)>{{ $level }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                <label class="pro-edit-field">
                                    <span>Availability</span>
                                    <select name="employment_status">
                                        <option value="">Select status</option>
                                        @foreach (['Actively looking', 'Open to opportunities', 'Employed', 'Not looking'] as $status)
                                            <option value="{{ $status }}" @selected(old('employment_status', $profile?->employment_status) === $status)>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                <label class="pro-edit-field">
                                    <span>Work Type</span>
                                    <select name="preferred_job_type">
                                        <option value="">Select type</option>
                                        @foreach (['Full-time', 'Part-time', 'Internship', 'Remote', 'Contract'] as $type)
                                            <option value="{{ $type }}" @selected(old('preferred_job_type', $profile?->preferred_job_type) === $type)>{{ $type }}</option>
                                        @endforeach
                                    </select>
                                </label>
                            </div>

                            <label class="pro-edit-field full">
                                <span>About Me</span>
                                <textarea name="about_me" rows="4" maxlength="5000" placeholder="Share a concise summary of your background, key projects, and core strengths.">{{ old('about_me', $profile?->about_me) }}</textarea>
                            </label>
                            <label class="pro-edit-field full">
                                <span>Career Objective</span>
                                <textarea name="career_objective" rows="3" maxlength="5000" placeholder="Describe the type of role, team, or impact you are looking for next.">{{ old('career_objective', $profile?->career_objective) }}</textarea>
                            </label>
                        </div>
                    </section>

                    {{-- 3. Skills, Links & Resume --}}
                    <section id="section-links" class="pro-edit-card">
                        <div class="pro-edit-card-header">
                            <div class="pro-edit-title-group">
                                <span class="pro-edit-icon emerald">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                </span>
                                <div>
                                    <h2>Skills, Links &amp; Resume</h2>
                                    <p>Add your core skills, portfolio URLs, and upload your latest CV.</p>
                                </div>
                            </div>
                        </div>

                        <div class="pro-edit-grid">
                            <label class="pro-edit-field full">
                                <span>Skills <small>Separate each skill with a comma (e.g. Laravel, React, UI/UX Design)</small></span>
                                <textarea name="skills" rows="3" placeholder="Communication, Project management, PHP, JavaScript">{{ old('skills', $skills) }}</textarea>
                            </label>

                            <div class="pro-edit-grid-3 full">
                                <label class="pro-edit-field">
                                    <span>LinkedIn URL</span>
                                    <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $profile?->linkedin_url) }}" placeholder="https://linkedin.com/in/...">
                                </label>
                                <label class="pro-edit-field">
                                    <span>GitHub URL</span>
                                    <input type="url" name="github_url" value="{{ old('github_url', $profile?->github_url) }}" placeholder="https://github.com/...">
                                </label>
                                <label class="pro-edit-field">
                                    <span>Portfolio URL</span>
                                    <input type="url" name="portfolio_url" value="{{ old('portfolio_url', $profile?->portfolio_url) }}" placeholder="https://...">
                                </label>
                            </div>

                            <div id="resume" class="pro-edit-field full">
                                <span>Resume / CV <small>PDF or Word (.pdf, .doc, .docx) · up to 10 MB</small></span>
                                <div class="pro-edit-resume-upload">
                                    <label class="pro-edit-file-trigger">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                                        <span>{{ $profile?->resume_path ? 'Replace Resume' : 'Upload Resume' }}</span>
                                        <input type="file" name="resume" accept=".pdf,.doc,.docx" onchange="this.closest('.pro-edit-resume-upload').querySelector('.pro-resume-status').textContent = this.files[0]?.name || 'No file selected'">
                                    </label>
                                    <span class="pro-resume-status">
                                        @if ($profile?->resume_path)
                                            Current: <strong>{{ $profile->resume_original_name ?? 'Resume uploaded' }}</strong>
                                        @else
                                            No resume uploaded yet
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </section>

                    @php
                        $profileChecklist = [
                            ['label' => 'Contact details', 'tip' => 'Add a phone number and location.', 'complete' => filled($profile?->phone) && filled($profile?->address), 'target' => '#section-photo'],
                            ['label' => 'Professional summary', 'tip' => 'Add a headline and short introduction.', 'complete' => filled($profile?->headline) && filled($profile?->about_me), 'target' => '#section-summary'],
                            ['label' => 'Skills', 'tip' => 'List skills that match your target roles.', 'complete' => filled($skills), 'target' => '#section-links'],
                            ['label' => 'Work experience', 'tip' => 'Add a role with its company name.', 'complete' => $workExperiences->isNotEmpty(), 'target' => '#section-experience'],
                            ['label' => 'Education', 'tip' => 'Add a qualification and institution.', 'complete' => $education->isNotEmpty(), 'target' => '#section-education'],
                            ['label' => 'Resume / CV', 'tip' => 'Upload a current PDF or Word resume.', 'complete' => filled($profile?->resume_path), 'target' => '#resume'],
                        ];
                    @endphp

                    <section class="pro-edit-card pro-edit-checklist-card" aria-labelledby="profile-checklist-title">
                        <div class="pro-edit-card-header">
                            <div class="pro-edit-title-group">
                                <span class="pro-edit-icon indigo" aria-hidden="true">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                                </span>
                                <div>
                                    <h2 id="profile-checklist-title">Profile Checklist</h2>
                                    <p>Quick checks to help employers understand your background.</p>
                                </div>
                            </div>
                        </div>

                        <div class="pro-edit-checklist-wrap">
                            <table class="pro-edit-checklist-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Section</th>
                                        <th scope="col">Helpful next step</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($profileChecklist as $item)
                                        <tr>
                                            <th scope="row"><a href="{{ $item['target'] }}">{{ $item['label'] }}</a></th>
                                            <td>{{ $item['tip'] }}</td>
                                            <td><span class="pro-edit-checklist-status {{ $item['complete'] ? 'is-complete' : '' }}">{{ $item['complete'] ? 'Added' : 'To add' }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>

                {{-- Right Column: Work Experience & Education --}}
                <div class="pro-edit-col">
                    {{-- 4. Work Experience --}}
                    <section id="section-experience" class="pro-edit-card">
                        <div class="pro-edit-card-header">
                            <div class="pro-edit-title-group">
                                <span class="pro-edit-icon sky">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                                </span>
                                <div>
                                    <h2>Work Experience</h2>
                                    <p>Manage existing roles or add a new position.</p>
                                </div>
                            </div>
                        </div>

                        <div class="pro-edit-records-stack">
                            @foreach ($workExperiences as $index => $experience)
                                <fieldset class="pro-edit-record">
                                    <div class="pro-edit-record-head">
                                        <legend>Position {{ $index + 1 }}</legend>
                                        <label class="pro-edit-remove-pill">
                                            <input type="checkbox" name="work_experiences[{{ $index }}][delete]" value="1">
                                            <span>Remove</span>
                                        </label>
                                    </div>
                                    <input type="hidden" name="work_experiences[{{ $index }}][id]" value="{{ $experience->id }}">
                                    <div class="pro-edit-grid">
                                        <label class="pro-edit-field">
                                            <span>Job Title</span>
                                            <input name="work_experiences[{{ $index }}][job_title]" value="{{ old("work_experiences.$index.job_title", $experience->job_title) }}">
                                        </label>
                                        <label class="pro-edit-field">
                                            <span>Company Name</span>
                                            <input name="work_experiences[{{ $index }}][company_name]" value="{{ old("work_experiences.$index.company_name", $experience->company_name) }}">
                                        </label>
                                        <label class="pro-edit-field">
                                            <span>Employment Type</span>
                                            <input name="work_experiences[{{ $index }}][employment_type]" value="{{ old("work_experiences.$index.employment_type", $experience->employment_type) }}" placeholder="e.g. Full-time">
                                        </label>
                                        <div class="pro-edit-field pro-edit-checkbox-wrap">
                                            <input type="hidden" name="work_experiences[{{ $index }}][currently_working]" value="0">
                                            <label class="pro-edit-checkbox">
                                                <input type="checkbox" name="work_experiences[{{ $index }}][currently_working]" value="1" @checked(old("work_experiences.$index.currently_working", $experience->currently_working))>
                                                <span>Currently working here</span>
                                            </label>
                                        </div>
                                        <label class="pro-edit-field">
                                            <span>Start Date</span>
                                            <input type="date" name="work_experiences[{{ $index }}][start_date]" value="{{ old("work_experiences.$index.start_date", $experience->start_date?->format('Y-m-d')) }}">
                                        </label>
                                        <label class="pro-edit-field">
                                            <span>End Date</span>
                                            <input type="date" name="work_experiences[{{ $index }}][end_date]" value="{{ old("work_experiences.$index.end_date", $experience->end_date?->format('Y-m-d')) }}">
                                        </label>
                                        <label class="pro-edit-field full">
                                            <span>Description &amp; Achievements</span>
                                            <textarea name="work_experiences[{{ $index }}][description]" rows="3">{{ old("work_experiences.$index.description", $experience->description) }}</textarea>
                                        </label>
                                    </div>
                                </fieldset>
                            @endforeach

                            @php($newExperienceIndex = $workExperiences->count())
                            <fieldset class="pro-edit-record is-new">
                                <div class="pro-edit-record-head">
                                    <legend>+ Add New Work Experience</legend>
                                </div>
                                <div class="pro-edit-grid">
                                    <label class="pro-edit-field">
                                        <span>Job Title</span>
                                        <input name="work_experiences[{{ $newExperienceIndex }}][job_title]" value="{{ old("work_experiences.$newExperienceIndex.job_title") }}" placeholder="e.g. Frontend Developer">
                                    </label>
                                    <label class="pro-edit-field">
                                        <span>Company Name</span>
                                        <input name="work_experiences[{{ $newExperienceIndex }}][company_name]" value="{{ old("work_experiences.$newExperienceIndex.company_name") }}" placeholder="e.g. Tech Studio Pvt. Ltd.">
                                    </label>
                                    <label class="pro-edit-field">
                                        <span>Employment Type</span>
                                        <input name="work_experiences[{{ $newExperienceIndex }}][employment_type]" value="{{ old("work_experiences.$newExperienceIndex.employment_type") }}" placeholder="e.g. Full-time, Remote">
                                    </label>
                                    <div class="pro-edit-field pro-edit-checkbox-wrap">
                                        <input type="hidden" name="work_experiences[{{ $newExperienceIndex }}][currently_working]" value="0">
                                        <label class="pro-edit-checkbox">
                                            <input type="checkbox" name="work_experiences[{{ $newExperienceIndex }}][currently_working]" value="1" @checked(old("work_experiences.$newExperienceIndex.currently_working"))>
                                            <span>Currently working here</span>
                                        </label>
                                    </div>
                                    <label class="pro-edit-field">
                                        <span>Start Date</span>
                                        <input type="date" name="work_experiences[{{ $newExperienceIndex }}][start_date]" value="{{ old("work_experiences.$newExperienceIndex.start_date") }}">
                                    </label>
                                    <label class="pro-edit-field">
                                        <span>End Date</span>
                                        <input type="date" name="work_experiences[{{ $newExperienceIndex }}][end_date]" value="{{ old("work_experiences.$newExperienceIndex.end_date") }}">
                                    </label>
                                    <label class="pro-edit-field full">
                                        <span>Description &amp; Achievements</span>
                                        <textarea name="work_experiences[{{ $newExperienceIndex }}][description]" rows="3" placeholder="Summarize your responsibilities and key accomplishments...">{{ old("work_experiences.$newExperienceIndex.description") }}</textarea>
                                    </label>
                                </div>
                            </fieldset>
                        </div>
                    </section>

                    {{-- 5. Education --}}
                    <section id="section-education" class="pro-edit-card">
                        <div class="pro-edit-card-header">
                            <div class="pro-edit-title-group">
                                <span class="pro-edit-icon amber">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                                </span>
                                <div>
                                    <h2>Education</h2>
                                    <p>Manage academic records or add a new qualification.</p>
                                </div>
                            </div>
                        </div>

                        <div class="pro-edit-records-stack">
                            @foreach ($education as $index => $item)
                                <fieldset class="pro-edit-record">
                                    <div class="pro-edit-record-head">
                                        <legend>Education {{ $index + 1 }}</legend>
                                        <label class="pro-edit-remove-pill">
                                            <input type="checkbox" name="education[{{ $index }}][delete]" value="1">
                                            <span>Remove</span>
                                        </label>
                                    </div>
                                    <input type="hidden" name="education[{{ $index }}][id]" value="{{ $item->id }}">
                                    <div class="pro-edit-grid">
                                        <label class="pro-edit-field">
                                            <span>Degree or Qualification</span>
                                            <input name="education[{{ $index }}][degree]" value="{{ old("education.$index.degree", $item->degree) }}">
                                        </label>
                                        <label class="pro-edit-field">
                                            <span>Institution</span>
                                            <input name="education[{{ $index }}][institution]" value="{{ old("education.$index.institution", $item->institution) }}">
                                        </label>
                                        <label class="pro-edit-field">
                                            <span>Field of Study</span>
                                            <input name="education[{{ $index }}][field_of_study]" value="{{ old("education.$index.field_of_study", $item->field_of_study) }}">
                                        </label>
                                        <label class="pro-edit-field">
                                            <span>Graduation Year</span>
                                            <input type="number" min="1950" max="{{ now()->year + 10 }}" name="education[{{ $index }}][graduation_year]" value="{{ old("education.$index.graduation_year", $item->graduation_year) }}">
                                        </label>
                                        <label class="pro-edit-field full">
                                            <span>Description</span>
                                            <textarea name="education[{{ $index }}][description]" rows="3">{{ old("education.$index.description", $item->description) }}</textarea>
                                        </label>
                                    </div>
                                </fieldset>
                            @endforeach

                            @php($newEducationIndex = $education->count())
                            <fieldset class="pro-edit-record is-new">
                                <div class="pro-edit-record-head">
                                    <legend>+ Add New Education</legend>
                                </div>
                                <div class="pro-edit-grid">
                                    <label class="pro-edit-field">
                                        <span>Degree or Qualification</span>
                                        <input name="education[{{ $newEducationIndex }}][degree]" value="{{ old("education.$newEducationIndex.degree") }}" placeholder="e.g. Bachelor of Computer Science">
                                    </label>
                                    <label class="pro-edit-field">
                                        <span>Institution</span>
                                        <input name="education[{{ $newEducationIndex }}][institution]" value="{{ old("education.$newEducationIndex.institution") }}" placeholder="e.g. Tribhuvan University">
                                    </label>
                                    <label class="pro-edit-field">
                                        <span>Field of Study</span>
                                        <input name="education[{{ $newEducationIndex }}][field_of_study]" value="{{ old("education.$newEducationIndex.field_of_study") }}" placeholder="e.g. Software Engineering">
                                    </label>
                                    <label class="pro-edit-field">
                                        <span>Graduation Year</span>
                                        <input type="number" min="1950" max="{{ now()->year + 10 }}" name="education[{{ $newEducationIndex }}][graduation_year]" value="{{ old("education.$newEducationIndex.graduation_year") }}" placeholder="e.g. {{ now()->year }}">
                                    </label>
                                    <label class="pro-edit-field full">
                                        <span>Description</span>
                                        <textarea name="education[{{ $newEducationIndex }}][description]" rows="3" placeholder="Relevant coursework, honors, or activities...">{{ old("education.$newEducationIndex.description") }}</textarea>
                                    </label>
                                </div>
                            </fieldset>
                        </div>
                    </section>

                    <section class="pro-edit-card pro-edit-resume-tips" aria-labelledby="resume-tips-title">
                        <div class="pro-edit-card-header">
                            <div>
                                <h2 id="resume-tips-title">Resume Tips</h2>
                                <p>Small improvements that make your CV easier to review.</p>
                            </div>
                        </div>
                        <ul>
                            <li>Tailor your resume to the role you want.</li>
                            <li>Show achievements with clear results or numbers.</li>
                            <li>Put your most relevant experience near the top.</li>
                            <li>Use consistent dates and proofread before uploading.</li>
                        </ul>
                    </section>
                </div>
            </div>

            {{-- Bottom Action Bar --}}
            <div class="pro-edit-bottom-bar">
                <a class="pro-edit-cancel-btn" href="{{ route('job-seeker.profile.show') }}">Cancel</a>
                <button class="pro-edit-save-btn" type="submit">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Save Profile
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
