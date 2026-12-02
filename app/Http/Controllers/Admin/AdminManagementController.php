<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\EmployerSetting;
use App\Notifications\EmployerSettingsNotification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class AdminManagementController extends Controller
{
    public function users(Request $request): View|string
    {
        $users = User::whereIn('role', ['job_seeker', 'employer'])
            ->with('jobSeekerProfile')
            ->withCount(['applications', 'jobListings'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('role'), function ($query) use ($request) {
                $query->where('role', $request->input('role'));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        if ($request->ajax()) {
            return view('admin.partials._users-table', compact('users'))->render();
        }

        return view('admin.users.index', compact('users'));
    }

    public function employers(Request $request): View
    {
        $employers = User::where('role', 'employer')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->addSelect([
                'company_logo_path' => EmployerSetting::query()
                    ->select('company_logo')
                    ->whereColumn('employer_id', 'users.id')
                    ->limit(1),
                'company_profile_name' => EmployerSetting::query()
                    ->select('company_name')
                    ->whereColumn('employer_id', 'users.id')
                    ->limit(1),
                'total_jobs_count' => JobListing::query()
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('employer_id', 'users.id'),
                'active_jobs_count' => JobListing::query()
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('employer_id', 'users.id')
                    ->where('status', 'open'),
                'applications_count' => JobApplication::query()
                    ->selectRaw('COUNT(*)')
                    ->whereIn(
                        'job_listing_id',
                        JobListing::query()
                            ->select('id')
                            ->whereColumn('employer_id', 'users.id')
                    ),
            ])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.employers.index', compact('employers'));
    }
    public function jobSeekers(Request $request): View|JsonResponse
    {
        $jobSeekers = User::where('role', 'job_seeker')
            ->with(['jobSeekerProfile', 'skills'])
            ->withCount(['applications', 'savedJobs'])
            ->withMax('applications', 'created_at')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('admin.partials._job-seekers-table', compact('jobSeekers'))->render(),
            ]);
        }

        return view('admin.job-seekers.index', compact('jobSeekers'));
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse|JsonResponse
    {
        abort_if($user->role === 'admin', 403, 'Administrator roles cannot be changed here.');

        $validated = $request->validate([
            'role' => ['required', 'in:job_seeker,employer'],
        ]);

        $user->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'User role updated successfully.',
                'role' => $user->role,
                'role_label' => str_replace('_', ' ', ucfirst($user->role)),
            ]);
        }

        return back();
    }

    public function destroyUser(Request $request, User $user): RedirectResponse|JsonResponse
    {
        abort_if(
            $user->id === $request->user()->id || $user->role === 'admin',
            403,
            'Administrator accounts cannot be deleted here.'
        );

        $user->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully.',
            ]);
        }

        return back();
    }

    public function jobs(Request $request): View|JsonResponse|string
    {
        $jobSummary = [
            'total' => JobListing::count(),
            'open' => JobListing::where('status', 'open')->count(),
            'closed' => JobListing::where('status', 'closed')->count(),
            'applications' => JobApplication::count(),
        ];

        $jobs = JobListing::with('employer')
            ->withCount(['applications', 'views', 'savedJobs'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(fn($q) => $q->where('title', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%"));
            })
            ->when($request->filled('employer'), fn($query) => $query->where('employer_id', $request->integer('employer')))
            ->when($request->filled('status'), function ($query) use ($request) {
                $status = $request->input('status');
                if ($status === 'applications' || $status === 'has_applications') {
                    $query->has('applications');
                } else {
                    $query->where('status', $status);
                }
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        if ($request->ajax()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'html' => view('admin.partials._jobs-table', compact('jobs'))->render(),
                    'total' => $jobs->total(),
                    'total_formatted' => number_format($jobs->total()) . ' ' . \Illuminate\Support\Str::plural('result', $jobs->total()),
                    'status' => $request->input('status', ''),
                ]);
            }

            return view('admin.partials._jobs-table', compact('jobs'))->render();
        }

        return view('admin.jobs.index', compact('jobs', 'jobSummary'));
    }

    public function updateJobStatus(Request $request, JobListing $job): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,closed'],
        ]);
        $job->update($validated);
        $job->employer?->notify(new EmployerSettingsNotification(
            'job_moderation',
            'Job listing status updated',
            "{$job->title} is now marked {$validated['status']}.",
            ['job_id' => $job->id, 'status' => $validated['status']],
        ));

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Job listing status updated successfully.',
                'status' => $job->status,
            ]);
        }

        return back();
    }

    public function destroyJob(Request $request, JobListing $job): RedirectResponse|JsonResponse
    {
        $job->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Job listing deleted successfully.',
            ]);
        }

        return back();
    }

    public function applications(Request $request): View|JsonResponse|string
    {
        $applications = JobApplication::with(['job.employer', 'applicant.jobSeekerProfile'])
            ->when($request->filled('status'), fn($query) => $query->where('status', $request->input('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        if ($request->ajax()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'html' => view('admin.partials._applications-table', compact('applications'))->render(),
                    'total' => $applications->total(),
                    'status' => $request->input('status', ''),
                ]);
            }

            return view('admin.partials._applications-table', compact('applications'))->render();
        }

        return view('admin.applications.index', compact('applications'));
    }

    public function updateApplicationStatus(Request $request, JobApplication $application): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:submitted,reviewing,shortlisted,rejected'],
        ]);
        $application->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Application review status updated.',
                'status' => $application->status,
            ]);
        }

        return back();
    }
}
