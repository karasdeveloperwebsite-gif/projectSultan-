<?php

namespace Tests\Feature;

use App\Livewire\Admin\Analytics\AnalyticsDashboard;
use App\Models\Category;
use App\Models\Collection;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_guest_is_redirected_from_analytics(): void
    {
        $response = $this->get('/admin/analytics');
        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_view_analytics_with_accurate_counts(): void
    {
        $category = Category::factory()->create();
        Product::factory()->count(3)->create(['category_id' => $category->id, 'status' => 'published']);
        Product::factory()->count(2)->create(['category_id' => $category->id, 'status' => 'draft']);
        Collection::factory()->count(2)->create(['status' => 'published']);

        // Inquiries: 2 unique emails, 3 inquiries
        ContactMessage::factory()->create([
            'email' => 'client1@example.com',
            'status' => 'new',
            'created_at' => now()->subDays(2),
        ]);
        ContactMessage::factory()->create([
            'email' => 'client1@example.com',
            'status' => 'replied',
            'created_at' => now()->subDays(3),
        ]);
        ContactMessage::factory()->create([
            'email' => 'client2@example.com',
            'status' => 'read',
            'created_at' => now()->subDays(4),
        ]);

        Livewire::actingAs($this->admin)
            ->test(AnalyticsDashboard::class)
            ->assertViewHas('totalProducts', 5)
            ->assertViewHas('publishedProducts', 3)
            ->assertViewHas('draftProducts', 2)
            ->assertViewHas('totalCategories', 1)
            ->assertViewHas('totalCollections', 2)
            ->assertViewHas('periodInquiriesTotal', 3)
            ->assertViewHas('uniqueCustomersCount', 2)
            ->assertViewHas('statusNew', 1)
            ->assertViewHas('statusReplied', 1)
            ->assertViewHas('statusRead', 1);
    }

    public function test_analytics_handles_empty_dataset_gracefully(): void
    {
        Livewire::actingAs($this->admin)
            ->test(AnalyticsDashboard::class)
            ->assertViewHas('totalProducts', 0)
            ->assertViewHas('publishedProducts', 0)
            ->assertViewHas('totalCategories', 0)
            ->assertViewHas('totalCollections', 0)
            ->assertViewHas('periodInquiriesTotal', 0)
            ->assertViewHas('uniqueCustomersCount', 0)
            ->assertSee(__('admin.no_inquiries_in_period'));
    }

    public function test_analytics_period_filter_changes_time_window(): void
    {
        // 1 inquiry 5 days ago (in 7d)
        ContactMessage::factory()->create([
            'email' => 'recent@example.com',
            'created_at' => now()->subDays(5),
        ]);

        // 1 inquiry 20 days ago (not in 7d, but in 30d)
        ContactMessage::factory()->create([
            'email' => 'older@example.com',
            'created_at' => now()->subDays(20),
        ]);

        // Test 7d period
        Livewire::actingAs($this->admin)
            ->test(AnalyticsDashboard::class)
            ->set('period', '7d')
            ->assertViewHas('periodInquiriesTotal', 1)
            ->assertViewHas('uniqueCustomersCount', 1);

        // Test 30d period
        Livewire::actingAs($this->admin)
            ->test(AnalyticsDashboard::class)
            ->set('period', '30d')
            ->assertViewHas('periodInquiriesTotal', 2)
            ->assertViewHas('uniqueCustomersCount', 2);
    }
}
