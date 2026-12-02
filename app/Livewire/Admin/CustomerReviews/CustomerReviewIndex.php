<?php

namespace App\Livewire\Admin\CustomerReviews;

use App\Models\CustomerReview;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Customer Reviews Management')]
class CustomerReviewIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterType = '';
    public string $filterStatus = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'filterType' => ['except' => ''],
        'filterStatus' => ['except' => ''],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterType(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function toggleActive(CustomerReview $review): void
    {
        $this->authorize('update', $review);
        $review->update(['is_active' => ! $review->is_active]);
        session()->flash('success', __('admin.review_status_updated'));
    }

    public function toggleFeatured(CustomerReview $review): void
    {
        $this->authorize('update', $review);
        $review->update(['is_featured' => ! $review->is_featured]);
        session()->flash('success', __('admin.review_featured_updated'));
    }

    public function moveUp(CustomerReview $review): void
    {
        $this->authorize('update', $review);
        $this->reorderReview($review, -1);
    }

    public function moveDown(CustomerReview $review): void
    {
        $this->authorize('update', $review);
        $this->reorderReview($review, 1);
    }

    protected function reorderReview(CustomerReview $review, int $direction): void
    {
        $siblings = CustomerReview::ordered()->get()->values();
        $currentIndex = $siblings->search(fn (CustomerReview $item) => $item->id === $review->id);
        if ($currentIndex === false) {
            return;
        }

        $targetIndex = $currentIndex + $direction;
        if ($targetIndex < 0 || $targetIndex >= $siblings->count()) {
            return;
        }

        DB::transaction(function () use ($siblings, $currentIndex, $targetIndex) {
            $reordered = $siblings->all();
            $temp = $reordered[$currentIndex];
            $reordered[$currentIndex] = $reordered[$targetIndex];
            $reordered[$targetIndex] = $temp;

            foreach (array_values($reordered) as $index => $item) {
                $newOrder = $index + 1;
                if ($item->sort_order !== $newOrder) {
                    $item->update(['sort_order' => $newOrder]);
                }
            }
        });

        session()->flash('success', __('admin.review_order_updated'));
    }

    public function deleteReview(CustomerReview $review): void
    {
        $this->authorize('delete', $review);
        $review->delete();
        session()->flash('success', __('admin.review_deleted'));
    }

    public function render()
    {
        $this->authorize('viewAny', CustomerReview::class);

        $query = CustomerReview::with('media');

        if (! empty($this->search)) {
            $search = trim($this->search);
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('description_ar', 'like', "%{$search}%")
                    ->orWhere('description_en', 'like', "%{$search}%")
                    ->orWhere('social_platform', 'like', "%{$search}%");
            });
        }

        if (! empty($this->filterType)) {
            $query->where('media_type', $this->filterType);
        }

        if ($this->filterStatus === 'active') {
            $query->where('is_active', true);
        } elseif ($this->filterStatus === 'inactive') {
            $query->where('is_active', false);
        }

        return view('livewire.admin.customer-reviews.customer-review-index', [
            'reviews' => $query->ordered()->paginate(15),
        ])->layoutData(['heading' => __('admin.customer_reviews')]);
    }
}
