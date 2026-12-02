<?php

namespace Tests\Feature;

use App\Livewire\Admin\CustomerReviews\CustomerReviewCreate;
use App\Livewire\Admin\CustomerReviews\CustomerReviewEdit;
use App\Livewire\Admin\CustomerReviews\CustomerReviewIndex;
use App\Models\CustomerReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class CustomerReviewsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_can_create_screenshot_and_local_video_reviews_and_display_on_homepage(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        // 1. Create Screenshot Review with uploaded image
        Livewire::test(CustomerReviewCreate::class)
            ->set('form.media_type', CustomerReview::TYPE_SCREENSHOT)
            ->set('form.customer_name', 'أبو فيصل')
            ->set('form.description_ar', 'خامة ممتازة وتفصيل راقي جداً.')
            ->set('form.description_en', 'Excellent fabric and tailored finish.')
            ->set('form.social_platform', 'instagram')
            ->set('form.is_featured', true)
            ->set('form.is_active', true)
            ->set('form.sort_order', 1)
            ->set('form.image_source', 'local')
            ->set('form.image_file', UploadedFile::fake()->image('review1.jpg', 800, 1000))
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.customer-reviews'));

        // 2. Create Video Review with uploaded local MP4 video + poster image
        Livewire::test(CustomerReviewCreate::class)
            ->set('form.media_type', CustomerReview::TYPE_VIDEO)
            ->set('form.customer_name', 'خالد العتيبي')
            ->set('form.description_ar', 'تجربة رائعة مع سلطان الأقمشة.')
            ->set('form.social_platform', 'tiktok')
            ->set('form.is_featured', false)
            ->set('form.is_active', true)
            ->set('form.sort_order', 2)
            ->set('form.video_source', 'local')
            ->set('form.video_file', UploadedFile::fake()->create('client-review.mp4', 1024, 'video/mp4'))
            ->set('form.image_source', 'local')
            ->set('form.image_file', UploadedFile::fake()->image('poster.jpg', 600, 800))
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.customer-reviews'));

        $screenshotReview = CustomerReview::where('media_type', CustomerReview::TYPE_SCREENSHOT)->firstOrFail();
        $videoReview = CustomerReview::where('media_type', CustomerReview::TYPE_VIDEO)->firstOrFail();

        $this->assertNotNull($screenshotReview->screenshot_url);
        $this->assertNotNull($videoReview->resolved_video_url);
        $this->assertNotNull($videoReview->poster_url);

        $arHome = $this->get('/ar');
        $arHome->assertStatus(200);
        $arHome->assertSee('ثقة عملائنا… حكايات تستحق أن تُروى');
        $arHome->assertSee('أبو فيصل');
        $arHome->assertSee('خامة ممتازة وتفصيل راقي جداً.');
        $arHome->assertSee('خالد العتيبي');
        $arHome->assertSee($screenshotReview->screenshot_url, false);

        $enHome = $this->get('/en');
        $enHome->assertStatus(200);
        $enHome->assertSee("Our Customers' Trust — Stories Worth Sharing");
        $enHome->assertSee('Excellent fabric and tailored finish.');
    }

    public function test_editing_review_without_new_file_preserves_existing_media_and_replacing_updates_cleanly(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        // Create initial screenshot review
        Livewire::test(CustomerReviewCreate::class)
            ->set('form.media_type', CustomerReview::TYPE_SCREENSHOT)
            ->set('form.customer_name', 'Initial Client')
            ->set('form.image_source', 'local')
            ->set('form.image_file', UploadedFile::fake()->image('first.png', 500, 500))
            ->call('save')
            ->assertHasNoErrors();

        $review = CustomerReview::with('media')->firstOrFail();
        $originalUrl = $review->screenshot_url;
        $this->assertCount(1, $review->media);

        // Edit without replacing file -> existing media preserved
        Livewire::test(CustomerReviewEdit::class, ['customerReview' => $review])
            ->assertSet('form.existing_image_url', $originalUrl)
            ->set('form.customer_name', 'Updated Client Name')
            ->call('save')
            ->assertHasNoErrors();

        $review->refresh();
        $review->load('media');
        $this->assertSame('Updated Client Name', $review->customer_name);
        $this->assertSame($originalUrl, $review->screenshot_url);
        $this->assertCount(1, $review->media);

        // Replace image -> new media replaces old without duplicates
        Livewire::test(CustomerReviewEdit::class, ['customerReview' => $review])
            ->set('form.image_source', 'local')
            ->set('form.image_file', UploadedFile::fake()->image('second.webp', 500, 500))
            ->call('save')
            ->assertHasNoErrors();

        $review->refresh();
        $review->load('media');
        $this->assertCount(1, $review->media);
        $this->assertNotSame($originalUrl, $review->screenshot_url);
    }

    public function test_editing_video_review_preserves_existing_video_and_allows_replacement(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        Livewire::test(CustomerReviewCreate::class)
            ->set('form.media_type', CustomerReview::TYPE_VIDEO)
            ->set('form.customer_name', 'Video Client')
            ->set('form.video_source', 'local')
            ->set('form.video_file', UploadedFile::fake()->create('v1.mp4', 512, 'video/mp4'))
            ->call('save')
            ->assertHasNoErrors();

        $review = CustomerReview::with('media')->firstOrFail();
        $originalVideoUrl = $review->resolved_video_url;
        $this->assertNotNull($originalVideoUrl);

        // Edit without replacing video -> preserved
        Livewire::test(CustomerReviewEdit::class, ['customerReview' => $review])
            ->assertSet('form.existing_video_url', $originalVideoUrl)
            ->set('form.customer_name', 'Video Client Edited')
            ->call('save')
            ->assertHasNoErrors();

        $review->refresh();
        $review->load('media');
        $this->assertSame($originalVideoUrl, $review->resolved_video_url);

        // Replace video -> updated without duplicates
        Livewire::test(CustomerReviewEdit::class, ['customerReview' => $review])
            ->set('form.video_source', 'local')
            ->set('form.video_file', UploadedFile::fake()->create('v2.webm', 512, 'video/webm'))
            ->call('save')
            ->assertHasNoErrors();

        $review->refresh();
        $review->load('media');
        $this->assertCount(1, $review->media);
        $this->assertNotSame($originalVideoUrl, $review->resolved_video_url);
    }

    public function test_unsupported_file_types_fail_validation(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        Livewire::test(CustomerReviewCreate::class)
            ->set('form.media_type', CustomerReview::TYPE_SCREENSHOT)
            ->set('form.image_source', 'local')
            ->set('form.image_file', UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'))
            ->call('save')
            ->assertHasErrors(['form.image_file']);

        Livewire::test(CustomerReviewCreate::class)
            ->set('form.media_type', CustomerReview::TYPE_VIDEO)
            ->set('form.video_source', 'local')
            ->set('form.video_file', UploadedFile::fake()->create('script.txt', 50, 'text/plain'))
            ->call('save')
            ->assertHasErrors(['form.video_file']);
    }

    public function test_disabled_reviews_are_hidden_and_empty_section_is_not_rendered(): void
    {
        CustomerReview::create([
            'customer_name' => 'Hidden Client',
            'description_ar' => 'مراجعة مخفية',
            'description_en' => 'Hidden review text',
            'media_type' => CustomerReview::TYPE_SCREENSHOT,
            'is_active' => false,
            'sort_order' => 1,
        ]);

        $response = $this->get('/ar');
        $response->assertStatus(200);
        $response->assertDontSee('Hidden Client');
        $response->assertDontSee('ثقة عملائنا… حكايات تستحق أن تُروى');
    }

    public function test_admin_can_toggle_and_delete_customer_review(): void
    {
        $review = CustomerReview::create([
            'customer_name' => 'Toggle Client',
            'media_type' => CustomerReview::TYPE_VIDEO,
            'video_url' => 'https://example.com/video.mp4',
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin);

        Livewire::test(CustomerReviewIndex::class)
            ->call('toggleActive', $review->id)
            ->call('toggleFeatured', $review->id);

        $review->refresh();
        $this->assertFalse($review->is_active);
        $this->assertTrue($review->is_featured);

        Livewire::test(CustomerReviewIndex::class)
            ->call('deleteReview', $review->id);

        $this->assertDatabaseMissing('customer_reviews', ['id' => $review->id]);
    }
}
