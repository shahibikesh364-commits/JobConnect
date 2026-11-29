<?php

namespace Tests\Feature;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicJobListingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_filters_sorting_and_pagination_are_preserved(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);

        for ($index = 1; $index <= 10; $index++) {
            $job = $this->createJob($employer, [
                'title' => "Engineer {$index}",
                'company_name' => 'North Star',
                'location' => 'Kathmandu',
                'job_type' => 'Full-time',
            ]);
            $job->forceFill(['created_at' => now()->subDays(11 - $index)])->save();
        }

        $this->createJob($employer, [
            'title' => 'Designer',
            'company_name' => 'Other Company',
            'location' => 'Pokhara',
            'job_type' => 'Part-time',
        ]);

        $this->get(route('jobs.index', [
            'search' => 'Engineer',
            'location' => 'Kathmandu',
            'job_type' => 'Full-time',
            'sort' => 'oldest',
            'page' => 2,
        ]))
            ->assertOk()
            ->assertSee('Engineer 10')
            ->assertDontSee('Designer')
            ->assertSee('Showing')
            ->assertSee('search=Engineer', false)
            ->assertSee('location=Kathmandu', false)
            ->assertSee('job_type=Full-time', false)
            ->assertSee('sort=oldest', false);
    }

    public function test_card_uses_real_application_count_and_closes_after_its_deadline(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $seeker = User::factory()->create(['role' => 'job_seeker']);
        $openJob = $this->createJob($employer, [
            'title' => 'Open Analyst',
            'location' => 'Kathmandu',
            'job_type' => 'Full-time',
            'salary_min' => 40000,
            'salary_max' => 65000,
        ]);
        $openJob->applications()->create(['user_id' => $seeker->id]);

        $expiredJob = $this->createJob($employer, [
            'title' => 'Expired Analyst',
            'application_deadline' => today()->subDay(),
        ]);

        $this->actingAs($seeker)
            ->get(route('jobs.index'))
            ->assertOk()
            ->assertSee('Open Analyst')
            ->assertSee('1 applicant')
            ->assertSee('NPR 40,000 – 65,000')
            ->assertSee(route('jobs.save', $openJob), false)
            ->assertSee(route('jobs.show', $openJob), false)
            ->assertSee(route('jobs.show', $openJob) . '#apply', false)
            ->assertSee('Expired Analyst')
            ->assertSee('Applications closed')
            ->assertDontSee(route('jobs.show', $expiredJob) . '#apply', false);
    }

    private function createJob(User $employer, array $attributes = []): JobListing
    {
        return $employer->jobListings()->create(array_merge([
            'title' => 'Analyst role',
            'company_name' => 'JobConnect',
            'location' => 'Kathmandu',
            'job_type' => 'Full-time',
            'description' => 'A role used for public listing tests.',
            'status' => 'open',
        ], $attributes));
    }
}
