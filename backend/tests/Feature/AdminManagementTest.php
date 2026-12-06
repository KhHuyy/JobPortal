<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Company;
use App\Models\Job;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    // ------------------------------------------------------------------ helpers

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'status' => 'active']);
    }

    private function pendingJob(): Job
    {
        $recruiter = User::factory()->create(['role' => 'recruiter', 'status' => 'active']);
        $company   = Company::factory()->create(['user_id' => $recruiter->id]);
        $category  = Category::factory()->create();
        return Job::factory()->create([
            'company_id'  => $company->id,
            'category_id' => $category->id,
            'status'      => 'pending',
        ]);
    }

    // ------------------------------------------------------------------ dashboard

    public function test_admin_can_view_dashboard_stats(): void
    {
        $admin    = $this->admin();
        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/dashboard-stats');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'data' => [
                    'total_candidates',
                    'total_recruiters',
                    'total_jobs',
                    'active_jobs',
                    'pending_jobs',
                    'total_applications',
                ],
            ]);
    }

    // ------------------------------------------------------------------ jobs

    public function test_admin_can_list_all_jobs(): void
    {
        $admin    = $this->admin();
        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/jobs');

        $response->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_admin_can_filter_jobs_by_status(): void
    {
        $admin = $this->admin();
        $this->pendingJob();

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/jobs?status=pending');

        $response->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_admin_can_approve_job(): void
    {
        $admin = $this->admin();
        $job   = $this->pendingJob();

        $response = $this->actingAs($admin, 'sanctum')
            ->patchJson("/api/admin/jobs/{$job->id}/status", ['status' => 'active']);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_admin_can_reject_job(): void
    {
        $admin = $this->admin();
        $job   = $this->pendingJob();

        $response = $this->actingAs($admin, 'sanctum')
            ->patchJson("/api/admin/jobs/{$job->id}/status", ['status' => 'rejected']);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_admin_cannot_set_invalid_job_status(): void
    {
        $admin = $this->admin();
        $job   = $this->pendingJob();

        $response = $this->actingAs($admin, 'sanctum')
            ->patchJson("/api/admin/jobs/{$job->id}/status", ['status' => 'approved']);

        $response->assertStatus(422);
    }

    // ------------------------------------------------------------------ users

    public function test_admin_can_list_users(): void
    {
        $admin    = $this->admin();
        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/users');

        $response->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_admin_users_pagination_returns_all_roles_across_pages(): void
    {
        $admin = $this->admin();
        User::factory()->count(5)->create(['role' => 'recruiter', 'status' => 'active']);
        User::factory()->count(15)->create(['role' => 'candidate', 'status' => 'active']);

        // Total = 1 admin + 5 recruiters + 15 candidates = 21 users
        $page1 = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/users?page=1');

        $page1->assertStatus(200)
            ->assertJsonPath('data.current_page', 1)
            ->assertJsonPath('data.last_page', 2)
            ->assertJsonPath('data.per_page', 15)
            ->assertJsonPath('data.total', 21)
            ->assertJsonPath('data.from', 1)
            ->assertJsonPath('data.to', 15);

        $page2 = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/users?page=2');

        $page2->assertStatus(200)
            ->assertJsonPath('data.current_page', 2)
            ->assertJsonPath('data.from', 16)
            ->assertJsonPath('data.to', 21);

        $ids1 = collect($page1->json('data.data'))->pluck('id');
        $ids2 = collect($page2->json('data.data'))->pluck('id');
        $rolesAll = collect($page1->json('data.data'))
            ->merge($page2->json('data.data'))
            ->pluck('role')
            ->unique()
            ->values();

        $this->assertCount(15, $ids1);
        $this->assertCount(6, $ids2);
        $this->assertTrue($ids1->intersect($ids2)->isEmpty());
        $this->assertEqualsCanonicalizing(['admin', 'recruiter', 'candidate'], $rolesAll->all());
    }

    public function test_admin_users_pagination_works_with_role_and_keyword_filters(): void
    {
        $admin = $this->admin();
        User::factory()->create(['name' => 'Alpha Recruiter', 'email' => 'alpha.rec@example.com', 'role' => 'recruiter']);
        User::factory()->create(['name' => 'Beta Candidate', 'email' => 'alpha.cand@example.com', 'role' => 'candidate']);

        $res = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/users?role=recruiter&keyword=alpha&page=1');

        $res->assertStatus(200)
            ->assertJsonPath('data.total', 1)
            ->assertJsonPath('data.current_page', 1)
            ->assertJsonCount(1, 'data.data')
            ->assertJsonPath('data.data.0.email', 'alpha.rec@example.com');
    }

    public function test_admin_can_ban_user(): void
    {
        $admin     = $this->admin();
        $candidate = User::factory()->create(['role' => 'candidate', 'status' => 'active']);

        $response = $this->actingAs($admin, 'sanctum')
            ->patchJson("/api/admin/users/{$candidate->id}/toggle-ban");

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'banned');
    }

    public function test_admin_can_unban_user(): void
    {
        $admin     = $this->admin();
        $candidate = User::factory()->create(['role' => 'candidate', 'status' => 'banned']);

        $response = $this->actingAs($admin, 'sanctum')
            ->patchJson("/api/admin/users/{$candidate->id}/toggle-ban");

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'active');
    }

    public function test_admin_cannot_ban_another_admin(): void
    {
        $admin      = $this->admin();
        $otherAdmin = User::factory()->create(['role' => 'admin', 'status' => 'active']);

        $response = $this->actingAs($admin, 'sanctum')
            ->patchJson("/api/admin/users/{$otherAdmin->id}/toggle-ban");

        $response->assertStatus(403);
    }

    public function test_admin_can_delete_user(): void
    {
        $admin     = $this->admin();
        $candidate = User::factory()->create(['role' => 'candidate']);

        $response = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/admin/users/{$candidate->id}");

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('users', ['id' => $candidate->id]);
    }

    public function test_admin_cannot_delete_another_admin(): void
    {
        $admin      = $this->admin();
        $otherAdmin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/admin/users/{$otherAdmin->id}");

        $response->assertStatus(403);
        $this->assertDatabaseHas('users', ['id' => $otherAdmin->id]);
    }

    // ------------------------------------------------------------------ categories

    public function test_admin_can_create_category(): void
    {
        $admin    = $this->admin();
        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/admin/categories', ['name' => 'Test Category']);

        $response->assertStatus(201)
            ->assertJsonPath('success', true);
    }

    public function test_admin_can_update_category(): void
    {
        $admin    = $this->admin();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')
            ->putJson("/api/admin/categories/{$category->id}", ['name' => 'Updated Category']);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_admin_can_delete_empty_category(): void
    {
        $admin    = $this->admin();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/admin/categories/{$category->id}");

        $response->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_admin_cannot_delete_category_with_jobs(): void
    {
        $admin    = $this->admin();
        $category = Category::factory()->create();

        $recruiter = User::factory()->create(['role' => 'recruiter', 'status' => 'active']);
        $company   = Company::factory()->create(['user_id' => $recruiter->id]);
        Job::factory()->create([
            'company_id'  => $company->id,
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/admin/categories/{$category->id}");

        $response->assertStatus(409);
    }

    // ------------------------------------------------------------------ skills

    public function test_admin_can_create_skill(): void
    {
        $admin    = $this->admin();
        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/admin/skills', ['name' => 'TestSkill99']);

        $response->assertStatus(201)
            ->assertJsonPath('success', true);
    }

    public function test_admin_can_update_skill(): void
    {
        $admin = $this->admin();
        $skill = Skill::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')
            ->putJson("/api/admin/skills/{$skill->id}", ['name' => 'UpdatedSkill']);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_admin_can_delete_skill(): void
    {
        $admin = $this->admin();
        $skill = Skill::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/admin/skills/{$skill->id}");

        $response->assertStatus(200)
            ->assertJsonPath('success', true);
    }
}
