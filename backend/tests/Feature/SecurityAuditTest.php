<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Category;
use App\Models\Company;
use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityAuditTest extends TestCase
{
    use RefreshDatabase;

    private function candidate(): User
    {
        return User::factory()->create([
            'role'   => 'candidate',
            'status' => 'active',
        ]);
    }

    private function recruiterWithCompany(): array
    {
        $user    = User::factory()->create(['role' => 'recruiter', 'status' => 'active']);
        $company = Company::factory()->create(['user_id' => $user->id]);
        return [$user, $company];
    }

    private function activeJob(int $companyId, int $categoryId): Job
    {
        return Job::factory()->create([
            'company_id'  => $companyId,
            'category_id' => $categoryId,
            'status'      => 'active',
            'deadline'    => now()->addDays(30)->toDateString(),
            'slug'        => 'senior-dev-' . uniqid(),
            'salary_min'  => 1000,
            'salary_max'  => 2000,
        ]);
    }

    /**
     * [SEC-01] Duplicate applications must be blocked and return 409 Conflict.
     */
    public function test_duplicate_application_fails_with_unique_constraint_or_409(): void
    {
        Storage::fake('local');
        [$recruiter, $company] = $this->recruiterWithCompany();
        $category = Category::factory()->create();
        $job = $this->activeJob($company->id, $category->id);
        $candidate = $this->candidate();

        // 1st application succeeds
        $res1 = $this->actingAs($candidate, 'sanctum')
            ->postJson("/api/candidate/jobs/{$job->id}/apply", [
                'cv_file' => UploadedFile::fake()->create('cv1.pdf', 100, 'application/pdf'),
            ]);
        $res1->assertStatus(201);

        // 2nd application to the same job must fail with 409
        $res2 = $this->actingAs($candidate, 'sanctum')
            ->postJson("/api/candidate/jobs/{$job->id}/apply", [
                'cv_file' => UploadedFile::fake()->create('cv2.pdf', 100, 'application/pdf'),
            ]);
        $res2->assertStatus(409)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'You have already applied for this job.');
    }

    /**
     * [SEC-02] IDOR: Candidate A cannot download Candidate B's CV.
     */
    public function test_candidate_cannot_download_another_candidate_cv_idor(): void
    {
        Storage::fake('local');
        [$recruiter, $company] = $this->recruiterWithCompany();
        $category = Category::factory()->create();
        $job = $this->activeJob($company->id, $category->id);

        $candidateA = $this->candidate();
        $candidateB = $this->candidate();

        // Candidate B applies
        Storage::disk('local')->put('cvs/candidate_b.pdf', 'PDF-CONTENT-B');
        $appB = Application::create([
            'job_id'       => $job->id,
            'candidate_id' => $candidateB->id,
            'cv_file_path' => 'cvs/candidate_b.pdf',
            'status'       => 'pending',
        ]);

        // Candidate A tries to access Candidate B's CV
        $response = $this->actingAs($candidateA, 'sanctum')
            ->getJson("/api/candidate/applications/{$appB->id}/cv");

        $response->assertStatus(404);
    }

    /**
     * [SEC-02] IDOR: Recruiter from Company A cannot download CV for an application belonging to Company B.
     */
    public function test_recruiter_cannot_download_cv_for_another_company_job_idor(): void
    {
        Storage::fake('local');
        [$recruiterA, $companyA] = $this->recruiterWithCompany();
        [$recruiterB, $companyB] = $this->recruiterWithCompany();

        $category = Category::factory()->create();
        $jobB = $this->activeJob($companyB->id, $category->id);
        $candidate = $this->candidate();

        Storage::disk('local')->put('cvs/candidate_secret.pdf', 'CANDIDATE-SECRET-CV');
        $appB = Application::create([
            'job_id'       => $jobB->id,
            'candidate_id' => $candidate->id,
            'cv_file_path' => 'cvs/candidate_secret.pdf',
            'status'       => 'pending',
        ]);

        // Recruiter A tries to download Candidate CV from Recruiter B's job application
        $response = $this->actingAs($recruiterA, 'sanctum')
            ->getJson("/api/recruiter/applications/{$appB->id}/cv");

        $response->assertStatus(404);
    }

    /**
     * [BUG-01] Recruiter without company receives graceful JSON 404 rather than 500 error.
     */
    public function test_recruiter_without_company_gets_404_not_500(): void
    {
        $recruiterWithoutCompany = User::factory()->create([
            'role'   => 'recruiter',
            'status' => 'active',
        ]);

        $resIndex = $this->actingAs($recruiterWithoutCompany, 'sanctum')
            ->getJson('/api/recruiter/jobs/1/applications');
        $resIndex->assertStatus(404)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Company profile not found. Please set up your company profile first.');

        $resUpdate = $this->actingAs($recruiterWithoutCompany, 'sanctum')
            ->putJson('/api/recruiter/jobs/1', ['title' => 'Updated Title']);
        $resUpdate->assertStatus(404)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Company profile not found. Please set up your company profile first.');

        $resDelete = $this->actingAs($recruiterWithoutCompany, 'sanctum')
            ->deleteJson('/api/recruiter/jobs/1');
        $resDelete->assertStatus(404)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Company profile not found. Please set up your company profile first.');
    }

    /**
     * [SEC-03] Public user cannot access unapproved (pending) or expired job by slug.
     */
    public function test_public_user_cannot_access_unapproved_or_rejected_job_by_slug(): void
    {
        [$recruiter, $company] = $this->recruiterWithCompany();
        $category = Category::factory()->create();

        // 1. Pending approval job
        $pendingJob = Job::factory()->create([
            'company_id'  => $company->id,
            'category_id' => $category->id,
            'status'      => 'pending',
            'deadline'    => now()->addDays(20)->toDateString(),
            'slug'        => 'pending-secret-job',
        ]);

        $resPending = $this->getJson('/api/jobs/' . $pendingJob->slug);
        $resPending->assertStatus(404)
            ->assertJsonPath('success', false);

        // 2. Expired job
        $expiredJob = Job::factory()->create([
            'company_id'  => $company->id,
            'category_id' => $category->id,
            'status'      => 'active',
            'deadline'    => now()->subDays(5)->toDateString(),
            'slug'        => 'expired-job-posting',
        ]);

        $resExpired = $this->getJson('/api/jobs/' . $expiredJob->slug);
        $resExpired->assertStatus(404)
            ->assertJsonPath('success', false);
    }

    /**
     * [BUG-05] Recruiter job update validates deadline not in past and salary_max >= salary_min.
     */
    public function test_recruiter_cannot_update_job_with_past_deadline_or_invalid_salary_max(): void
    {
        [$recruiter, $company] = $this->recruiterWithCompany();
        $category = Category::factory()->create();
        $job = $this->activeJob($company->id, $category->id);

        // Past deadline
        $resDeadline = $this->actingAs($recruiter, 'sanctum')
            ->putJson("/api/recruiter/jobs/{$job->id}", [
                'deadline' => now()->subDay()->toDateString(),
            ]);
        $resDeadline->assertStatus(422)
            ->assertJsonValidationErrors(['deadline']);

        // Salary max less than salary min (salary_min is 1000)
        $resSalary = $this->actingAs($recruiter, 'sanctum')
            ->putJson("/api/recruiter/jobs/{$job->id}", [
                'salary_max' => 500,
            ]);
        $resSalary->assertStatus(422)
            ->assertJsonValidationErrors(['salary_max']);
    }

    /**
     * [PERF-01] ModelNotFoundException returns clean JSON 404 instead of HTML 500.
     */
    public function test_model_not_found_returns_clean_json_404(): void
    {
        $candidate = $this->candidate();

        $response = $this->actingAs($candidate, 'sanctum')
            ->postJson('/api/candidate/jobs/999999/toggle-save');

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Resource not found.',
                'data'    => null,
                'errors'  => null,
            ]);
    }
}
