<?php

namespace App\Livewire\Forms;

use App\Models\CustomerReview;
use App\Services\MediaService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Form;

class CustomerReviewForm extends Form
{
    public ?CustomerReview $review = null;

    public ?string $customer_name = '';
    public ?string $description_ar = '';
    public ?string $description_en = '';
    public string $media_type = CustomerReview::TYPE_SCREENSHOT;
    public ?string $social_platform = '';
    public ?string $source_url = '';
    public bool $is_featured = false;
    public bool $is_active = true;
    public $sort_order = 0;

    // Screenshot / Poster image fields
    public string $image_source = 'local'; // 'local' or 'external'
    public $image_file = null;
    public string $image_url = '';
    public ?string $existing_image_url = null;
    public bool $remove_image = false;

    // Video fields (when media_type === 'video')
    public string $video_source = 'local'; // 'local' or 'external'
    public $video_file = null;
    public string $video_url = '';
    public ?string $existing_video_url = null;
    public bool $remove_video = false;

    public function setReview(CustomerReview $review): void
    {
        $review->loadMissing('media');

        $this->review = $review;
        $this->customer_name = $review->customer_name ?? '';
        $this->description_ar = $review->description_ar ?? '';
        $this->description_en = $review->description_en ?? '';
        $this->media_type = $review->media_type ?: CustomerReview::TYPE_SCREENSHOT;
        $this->social_platform = $review->social_platform ?? '';
        $this->source_url = $review->source_url ?? '';
        $this->is_featured = (bool) $review->is_featured;
        $this->is_active = (bool) $review->is_active;
        $this->sort_order = (int) $review->sort_order;

        if ($review->isVideo()) {
            $videoMedia = $review->media->first(fn ($m) => ! $m->is_primary && ($m->path && str_contains($m->path, 'customer-reviews/videos')));
            if ($videoMedia) {
                $this->video_source = $videoMedia->source;
                $this->existing_video_url = $videoMedia->url;
                $this->video_url = $videoMedia->external_url ?? '';
            } elseif (! empty($review->video_url)) {
                $this->video_source = 'external';
                $this->existing_video_url = $review->video_url;
                $this->video_url = $review->video_url;
            } else {
                $this->video_source = 'local';
                $this->existing_video_url = null;
                $this->video_url = '';
            }

            $posterMedia = $review->media->firstWhere('is_primary', true);
            if ($posterMedia) {
                $this->image_source = $posterMedia->source;
                $this->existing_image_url = $posterMedia->url;
                $this->image_url = $posterMedia->external_url ?? '';
            } else {
                $this->image_source = 'local';
                $this->existing_image_url = null;
                $this->image_url = '';
            }
        } else {
            $screenshotMedia = $review->media->firstWhere('is_primary', true) ?? $review->media->first();
            if ($screenshotMedia) {
                $this->image_source = $screenshotMedia->source;
                $this->existing_image_url = $screenshotMedia->url;
                $this->image_url = $screenshotMedia->external_url ?? '';
            } else {
                $this->image_source = 'local';
                $this->existing_image_url = null;
                $this->image_url = '';
            }
            $this->existing_video_url = null;
            $this->video_url = '';
        }

        $this->image_file = null;
        $this->video_file = null;
        $this->remove_image = false;
        $this->remove_video = false;
    }

    public function removeImage(): void
    {
        $this->remove_image = true;
        $this->existing_image_url = null;
        $this->image_file = null;
        $this->image_url = '';
    }

    public function removeVideo(): void
    {
        $this->remove_video = true;
        $this->existing_video_url = null;
        $this->video_file = null;
        $this->video_url = '';
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['nullable', 'string', 'max:191'],
            'description_ar' => ['nullable', 'string', 'max:2000'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'media_type' => ['required', Rule::in([CustomerReview::TYPE_SCREENSHOT, CustomerReview::TYPE_VIDEO])],
            'social_platform' => ['nullable', 'string', Rule::in(array_keys(CustomerReview::platforms()))],
            'source_url' => ['nullable', 'url', 'max:500'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'image_source' => ['required', 'in:local,external'],
            'image_file' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'video_source' => ['required', 'in:local,external'],
            'video_file' => ['nullable', 'file', 'mimes:mp4,webm,ogg,mov', 'max:51200'],
            'video_url' => ['nullable', 'url', 'max:500'],
        ];
    }

    public function store(): CustomerReview
    {
        $this->normalizeEmptyValues();
        $this->validate();

        return DB::transaction(function () {
            $review = CustomerReview::create([
                'customer_name' => $this->customer_name ?: null,
                'description_ar' => $this->description_ar ?: null,
                'description_en' => $this->description_en ?: null,
                'media_type' => $this->media_type,
                'social_platform' => $this->social_platform ?: null,
                'source_url' => $this->source_url ?: null,
                'video_url' => ($this->media_type === CustomerReview::TYPE_VIDEO && $this->video_source === 'external')
                    ? ($this->video_url ?: null)
                    : null,
                'is_featured' => (bool) $this->is_featured,
                'is_active' => (bool) $this->is_active,
                'sort_order' => (int) $this->sort_order,
            ]);

            $this->handleMedia($review);
            $this->reset();

            return $review;
        });
    }

    public function update(): void
    {
        $this->normalizeEmptyValues();
        $this->validate();

        DB::transaction(function () {
            $videoUrlValue = null;
            if ($this->media_type === CustomerReview::TYPE_VIDEO) {
                if ($this->video_source === 'external' && ! $this->remove_video) {
                    $videoUrlValue = $this->video_url ?: null;
                }
            }

            $this->review->update([
                'customer_name' => $this->customer_name ?: null,
                'description_ar' => $this->description_ar ?: null,
                'description_en' => $this->description_en ?: null,
                'media_type' => $this->media_type,
                'social_platform' => $this->social_platform ?: null,
                'source_url' => $this->source_url ?: null,
                'video_url' => $videoUrlValue,
                'is_featured' => (bool) $this->is_featured,
                'is_active' => (bool) $this->is_active,
                'sort_order' => (int) $this->sort_order,
            ]);

            $this->handleMedia($this->review);
            $this->setReview($this->review->fresh(['media']));
        });
    }

    protected function handleMedia(CustomerReview $review): void
    {
        $mediaService = app(MediaService::class);

        if ($this->remove_image) {
            $mediaService->deletePrimaryMedia($review);
            $this->remove_image = false;
        } elseif ($this->image_source === 'local' && $this->image_file) {
            $mediaService->replacePrimaryLocal(
                $review,
                $this->image_file,
                altAr: $this->customer_name ?: 'آراء عملاء سلطان الأقمشة',
                altEn: $this->customer_name ?: 'Sultan Fabrics Customer Review',
                directory: 'customer-reviews'
            );
        } elseif ($this->image_source === 'external' && ! empty(trim($this->image_url))) {
            $mediaService->replacePrimaryExternal(
                $review,
                trim($this->image_url),
                altAr: $this->customer_name ?: 'آراء عملاء سلطان الأقمشة',
                altEn: $this->customer_name ?: 'Sultan Fabrics Customer Review'
            );
        }

        if (! $review->isVideo() || $this->remove_video) {
            $this->deleteLocalVideos($review, $mediaService);
            $this->remove_video = false;
        } elseif ($this->video_source === 'local' && $this->video_file) {
            $this->deleteLocalVideos($review, $mediaService);
            $mediaService->attachLocal(
                $review,
                $this->video_file,
                isPrimary: false,
                altAr: $this->customer_name ?: 'فيديو رأي عميل',
                altEn: $this->customer_name ?: 'Customer Review Video',
                directory: 'customer-reviews/videos'
            );
        } elseif ($this->video_source === 'external' && ! empty(trim($this->video_url))) {
            $this->deleteLocalVideos($review, $mediaService);
        }
    }

    protected function deleteLocalVideos(CustomerReview $review, MediaService $mediaService): void
    {
        $items = $review->media()->where('is_primary', false)->get();
        foreach ($items as $item) {
            $mediaService->deleteMedia($item);
        }
    }

    protected function normalizeEmptyValues(): void
    {
        $this->customer_name = trim((string) $this->customer_name);
        $this->description_ar = trim((string) $this->description_ar);
        $this->description_en = trim((string) $this->description_en);
        $this->social_platform = trim((string) $this->social_platform);
        $this->source_url = trim((string) $this->source_url);
        $this->image_url = trim((string) $this->image_url);
        $this->video_url = trim((string) $this->video_url);
        $this->sort_order = $this->sort_order === '' || $this->sort_order === null ? 0 : (int) $this->sort_order;
    }
}
