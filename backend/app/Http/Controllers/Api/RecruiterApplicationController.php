<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RecruiterApplicationController extends Controller
{
    /**
     * GET /api/recruiter/jobs/{id}/applications
     * List all candidate applications for a specific job, filterable by status.
     */
    public function index(Request $request, int $id): JsonResponse
    {
        $company = $request->user()->company;

        if (! $company) {
            return $this->error('Company profile not found. Please set up your company profile first.', null, 404);
        }

        // Verify this job belongs to the recruiter's company
        $job = Job::where('id', $id)
            ->where('company_id', $company->id)
            ->firstOrFail();

        $query = Application::with([
            'candidate:id,name,email,phone,avatar',
            'candidate.candidateProfile',
        ])->where('job_id', $job->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $applications = $query->latest()->get()->map(function ($app) {
            return [
                'id'             => $app->id,
                'status'         => $app->status,
                'cover_letter'   => $app->cover_letter,
                'recruiter_note' => $app->recruiter_note,
                'cv_file_path'   => url('/api/recruiter/applications/' . $app->id . '/cv'),
                'created_at'     => $app->created_at,
                'updated_at'     => $app->updated_at,
                'candidate'      => [
                    'id'      => $app->candidate->id,
                    'name'    => $app->candidate->name,
                    'email'   => $app->candidate->email,
                    'phone'   => $app->candidate->phone,
                    'avatar'  => $app->candidate->avatar
                        ? asset('storage/' . $app->candidate->avatar)
                        : null,
                    'profile' => $app->candidate->candidateProfile,
                ],
            ];
        });

        return $this->success('Applications retrieved.', [
            'job'          => [
                'id'    => $job->id,
                'title' => $job->title,
                'slug'  => $job->slug,
            ],
            'applications' => $applications,
        ]);
    }

    /**
     * PATCH /api/recruiter/applications/{id}/status
     * Update application status and optionally save a recruiter note.
     * Allowed statuses: 'reviewed', 'interview', 'offered', 'rejected'.
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'status'         => 'required|in:reviewed,interview,offered,rejected',
            'recruiter_note' => 'sometimes|nullable|string|max:2000',
        ]);

        $company = $request->user()->company;

        if (! $company) {
            return $this->error('Company profile not found. Please set up your company profile first.', null, 404);
        }

        // Find the application, verify it belongs to this recruiter's jobs
        $application = Application::whereHas('job', function ($q) use ($company) {
            $q->where('company_id', $company->id);
        })->findOrFail($id);

        $application->status         = $validated['status'];
        $application->recruiter_note = $request->recruiter_note ?? $application->recruiter_note;
        $application->save();

        return $this->success('Application status updated.', $application);
    }

    /**
     * GET /api/recruiter/applications/{id}/cv
     * Securely download or view candidate's CV for a job belonging to this recruiter's company.
     */
    public function downloadCv(Request $request, int $id)
    {
        $company = $request->user()->company;

        if (! $company) {
            return $this->error('Company profile not found. Please set up your company profile first.', null, 404);
        }

        // Verify that this application belongs to a job posted by the recruiter's company
        $application = Application::whereHas('job', function ($q) use ($company) {
            $q->where('company_id', $company->id);
        })->findOrFail($id);

        $path = $application->cv_file_path;

        if (Storage::disk('local')->exists($path)) {
            return Storage::disk('local')->response(
                $path,
                'cv.pdf',
                ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'inline; filename="cv.pdf"']
            );
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->response(
                $path,
                'cv.pdf',
                ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'inline; filename="cv.pdf"']
            );
        }

        return $this->error('CV file not found.', null, 404);
    }
}

