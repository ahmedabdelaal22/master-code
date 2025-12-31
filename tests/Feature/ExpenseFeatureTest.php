<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_vendors_and_categories()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Vendor
        $response = $this->postJson('/api/vendors', [
            'name' => 'New Vendor',
            'is_active' => true,
        ]);
        $response->assertStatus(201);
        $this->assertDatabaseHas('vendors', ['name' => 'New Vendor']);

        // Category
        $response = $this->postJson('/api/categories', [
            'name' => 'New Category',
            'is_active' => true,
        ]);
        $response->assertStatus(201);
        $this->assertDatabaseHas('expense_categories', ['name' => 'New Category']);
    }

    public function test_staff_cannot_manage_vendors()
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $this->actingAs($staff);

        $response = $this->postJson('/api/vendors', ['name' => 'Fail Vendor']);
        $response->assertStatus(403);
    }

    public function test_expense_creation_validation()
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $this->actingAs($staff);

        $response = $this->postJson('/api/expenses', [
            'amount' => 0, // Invalid
            'date' => 'not-a-date',
        ]);
        $response->assertStatus(422);

        $inactiveCategory = ExpenseCategory::factory()->create(['is_active' => false]);
        $response = $this->postJson('/api/expenses', [
            'amount' => 100,
            'date' => '2025-01-01',
            'category_id' => $inactiveCategory->id,
        ]);
        $response->assertStatus(422);
    }

    public function test_staff_can_only_view_own_expenses()
    {
        $staff1 = User::factory()->create(['role' => 'staff']);
        $staff2 = User::factory()->create(['role' => 'staff']);
        $category = ExpenseCategory::factory()->create();
        $vendor = Vendor::factory()->create();

        $expense1 = Expense::factory()->create(['created_by' => $staff1->id, 'category_id' => $category->id]);
        $expense2 = Expense::factory()->create(['created_by' => $staff2->id, 'category_id' => $category->id]);

        $this->actingAs($staff1);

        // Index
        $response = $this->getJson('/api/expenses');
        $response->assertJsonCount(1, 'data'); // Only owns expense1
        $response->assertJsonFragment(['id' => $expense1->id]);

        // Ensure expense2 is not in the main list
        $data = $response->json('data');
        $ids = array_column($data, 'id');
        $this->assertNotContains($expense2->id, $ids);

        // Show
        $this->getJson("/api/expenses/{$expense1->id}")->assertStatus(200);
        $this->getJson("/api/expenses/{$expense2->id}")->assertStatus(403);
    }

    public function test_category_cannot_be_deleted_if_has_expenses()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = ExpenseCategory::factory()->create();

        // Create expense linked to category
        Expense::factory()->create([
            'category_id' => $category->id,
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin);

        // Try delete
        $response = $this->deleteJson("/api/categories/{$category->id}");
        $response->assertStatus(422); // Validation error

        // Delete expenses
        Expense::query()->delete();

        // Try delete again
        $response = $this->deleteJson("/api/categories/{$category->id}");
        $response->assertStatus(200);
    }

    public function test_report_endpoint()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = ExpenseCategory::factory()->create(['name' => 'TestCat']);

        Expense::factory()->create([
            'category_id' => $category->id,
            'amount' => 1000,
            'date' => '2025-01-15',
            'created_by' => $admin->id,
        ]);

        Expense::factory()->create([
            'category_id' => $category->id,
            'amount' => 500,
            'date' => '2025-01-20',
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin);

        $response = $this->getJson('/api/reports/expenses');
        $response->assertStatus(200);

        $response->assertJsonFragment([
            'month' => '2025-01',
            'category' => 'TestCat',
            'total' => 1500,
        ]);
    }
}
