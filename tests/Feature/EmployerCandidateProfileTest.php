<?php

namespace Tests\Feature;

use App\Models\Education;
use App\Models\EmployerTeamMember;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\JobSeekerProfile;
use App\Models\Skill;
use App\Models\User;
use App\Models\WorkExperience;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployerCandidateProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_employer_can_view_an_applicants_professional_profile_without_private_account_details(): void
    {
        Storage::fake('public');
        $employer = User::factory()->create(['role' => 'employer']);
        $candidate = User::factory()->create([
            'role' => 'job_seeker',
            'name' => 'Jordan Candidate',
            'email' => 'jordan-private@example.test',
        ]);
        $job = $this->createJob($employer);
        $job->applications()->create(['user_id' => $candidate->id]);

        JobSeekerProfile::create([
            'user_id' => $candidate->id,
            'phone' => '+977-9800000000',
            'address' => 'Kathmandu, Nepal',
            'date_of_birth' => '1990-04-12',
            'headline' => 'Senior Product Designer',
            'experience_level' => 'Senior level',
            'preferred_job_type' => 'Remote',
            'about_me' => str_repeat('Product designer focused on accessible experiences. ', 18),
            'career_objective' => 'Build useful tools for growing teams.',
            'profile_photo' => 'profile-photos/jordan.png',
            'resume_path' => 'resumes/jordan-cv.pdf',
            'resume_original_name' => 'Jordan-CV.pdf',
            'linkedin_url' => 'https://linkedin.com/in/jordan-candidate',
            'github_url' => 'https://github.com/jordan-candidate',
            'portfolio_url' => 'https://jordan.example.test',
        ]);
        Storage::disk('public')->put('resumes/jordan-cv.pdf', 'shared resume content');
        $candidate->skills()->sync([
            Skill::create(['name' => 'Product Design', 'category' => 'Design'])->id,
        ]);
        WorkExperience::create([
            'user_id' => $candidate->id,
            'company_name' => 'Design Studio',
            'job_title' => 'Product Designer',
            'employment_type' => 'Full-time',
            'start_date' => '2021-01-01',
            'currently_working' => true,
            'description' => 'Led accessible product redesigns.',
        ]);
        WorkExperience::create([
            'user_id' => $candidate->id,
            'company_name' => 'Creative Labs',
            'job_title' => 'UX Designer',
            'employment_type' => 'Contract',
            'start_date' => '2018-03-01',
            'end_date' => '2020-12-01',
            'currently_working' => false,
            'description' => 'Improved onboarding and research workflows.',
        ]);
        Education::create([
            'user_id' => $candidate->id,
            'degree' => 'Bachelor of Design',
            'institution' => 'City University',
            'field_of_study' => 'Interaction Design',
            'graduation_year' => 2020,
            'description' => 'Graduated with honors.',
        ]);
        Education::create([
            'user_id' => $candidate->id,
            'degree' => 'Certificate in Accessibility',
            'institution' => 'Open Learning Institute',
            'field_of_study' => 'Digital Accessibility',
            'graduation_year' => 2022,
        ]);

        $this->actingAs($employer)
            ->get(route('employer.applicants.profile', $candidate))
            ->assertOk()
            ->assertViewIs('employer.applicants.profile')
            ->assertSee('Jordan Candidate')
            ->assertSee('Senior Product Designer')
            ->assertSee('Experience level')
            ->assertSee('Senior level')
            ->assertSee('Preferred work type')
            ->assertSee('Remote')
            ->assertSee('Key skills')
            ->assertSee('Kathmandu, Nepal')
            ->assertSee(str_repeat('Product designer focused on accessible experiences. ', 18))
            ->assertSee('Build useful tools for growing teams.')
            ->assertSee('Product Design')
            ->assertSee('Design Studio')
            ->assertSee('Creative Labs')
            ->assertSee('City University')
            ->assertSee('Open Learning Institute')
            ->assertSee('Career Snapshot')
            ->assertSee('Recent role')
            ->assertSee('Qualifications')
            ->assertSee('LinkedIn')
            ->assertSee('GitHub')
            ->assertSee('Portfolio')
            ->assertSee('Jordan-CV.pdf')
            ->assertSee('Application Activity')
            ->assertSee('Submitted')
            ->assertDontSee('jordan-private@example.test')
            ->assertDontSee('+977-9800000000')
            ->assertDontSee('1990-04-12');

        $this->actingAs($employer)
            ->get(route('employer.applicants.resume', $candidate))
            ->assertOk();

        $this->actingAs($employer)
            ->get(route('employer.applicants.resume', ['applicant' => $candidate->id, 'download' => 1]))
            ->assertOk()
            ->assertHeader('content-disposition', 'attachment; filename=Jordan-CV.pdf');
    }

    public function test_employer_cannot_view_a_candidate_who_has_not_applied_to_their_workspace(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $candidate = User::factory()->create(['role' => 'job_seeker']);

        $this->actingAs($employer)
            ->get(route('employer.applicants.profile', $candidate))
            ->assertNotFound();

        $this->actingAs($employer)
            ->get(route('employer.applicants.resume', $candidate))
            ->assertNotFound();
    }

    public function test_employer_cannot_view_another_workspaces_applicant(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $otherEmployer = User::factory()->create(['role' => 'employer']);
        $candidate = User::factory()->create(['role' => 'job_seeker']);
        $otherJob = $this->createJob($otherEmployer);
        $otherJob->applications()->create(['user_id' => $candidate->id]);

        $this->actingAs($employer)
            ->get(route('employer.applicants.profile', $candidate))
            ->assertNotFound();
    }

    public function test_active_workspace_recruiter_can_view_an_applicant_and_missing_profile_sections_are_handled(): void
    {
        $owner = User::factory()->create(['role' => 'employer']);
        $recruiter = User::factory()->create([
            'role' => 'employer',
            'employer_workspace_id' => $owner->id,
        ]);
        EmployerTeamMember::create([
            'employer_id' => $owner->id,
            'member_user_id' => $recruiter->id,
            'name' => $recruiter->name,
            'email' => $recruiter->email,
            'role' => 'recruiter',
            'status' => 'active',
        ]);
        $candidate = User::factory()->create(['role' => 'job_seeker', 'name' => 'New Candidate']);
        $this->createJob($owner)->applications()->create(['user_id' => $candidate->id]);

        $this->actingAs($recruiter)
            ->get(route('employer.applicants.profile', $candidate))
            ->assertOk()
            ->assertSee('New Candidate')
            ->assertSee('No professional summary has been added.')
            ->assertSee('No work experience has been added.')
            ->assertSee('No skills have been added.')
            ->assertSee('No education has been added.')
            ->assertSee('No resume was shared with this application.');
    }

    public function test_short_about_and_missing_links_and_resume_render_without_empty_controls(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $candidate = User::factory()->create(['role' => 'job_seeker', 'name' => 'Brief Candidate']);
        $this->createJob($employer)->applications()->create(['user_id' => $candidate->id]);
        JobSeekerProfile::create([
            'user_id' => $candidate->id,
            'about_me' => 'Short professional summary.',
        ]);

        $this->actingAs($employer)
            ->get(route('employer.applicants.profile', $candidate))
            ->assertOk()
            ->assertSee('Short professional summary.')
            ->assertSee('No professional links have been added.')
            ->assertSee('No resume was shared with this application.')
            ->assertDontSee('Download</a>');
    }

    public function test_applicant_lists_link_to_candidate_profiles_and_keep_existing_actions(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $candidate = User::factory()->create(['role' => 'job_seeker', 'name' => 'Taylor Candidate']);
        $job = $this->createJob($employer);
        $application = $job->applications()->create(['user_id' => $candidate->id]);

        $this->actingAs($employer)
            ->get(route('employer.applicants.index'))
            ->assertOk()
            ->assertSee(route('employer.applicants.profile', $candidate), false)
            ->assertSee(route('employer.applications.update', [$job, $application]), false)
            ->assertSee(route('employer.messages.start-for-applicant', [$job, $candidate]), false);

        $this->actingAs($employer)
            ->get(route('employer.jobs.applicants', $job))
            ->assertOk()
            ->assertSee(route('employer.applicants.profile', $candidate), false)
            ->assertSee(route('employer.applications.update', [$job, $application]), false);
    }

    public function test_unknown_candidate_urls_are_rejected(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);

        $this->actingAs($employer)
            ->get(route('employer.applicants.profile', 999999))
            ->assertNotFound();
    }

    private function createJob(User $employer): JobListing
    {
        return $employer->jobListings()->create([
            'title' => 'Product Designer',
            'company_name' => 'JobConnect',
            'location' => 'Remote',
            'job_type' => 'Full-time',
            'description' => 'A test role for employer candidate profile access.',
            'status' => 'open',
        ]);
    }
}
