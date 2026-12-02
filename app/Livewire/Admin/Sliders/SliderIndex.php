<?php

namespace App\Livewire\Admin\Sliders;

use App\Models\Slider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Hero Sliders Management')]
class SliderIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterPage = '';
    public string $filterStatus = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'filterPage' => ['except' => ''],
        'filterStatus' => ['except' => ''],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterPage(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function toggleActive(Slider $slider): void
    {
        $this->authorize('update', $slider);
        $slider->update(['is_active' => ! $slider->is_active]);
        session()->flash('success', __('admin.slider_status_updated'));
    }

    public function moveUp(Slider $slider): void
    {
        $this->authorize('update', $slider);
        $this->reorderWithinPage($slider, 'up');
    }

    public function moveDown(Slider $slider): void
    {
        $this->authorize('update', $slider);
        $this->reorderWithinPage($slider, 'down');
    }

    public function updateSortOrder(Slider $slider, int $order): void
    {
        $this->authorize('update', $slider);
        $slider->update(['sort_order' => max(0, $order)]);
        session()->flash('success', __('admin.slider_order_updated'));
    }

    public function deleteSlider(Slider $slider): void
    {
        $this->authorize('delete', $slider);

        try {
            DB::transaction(function () use ($slider) {
                $slider->delete();
            });

            session()->flash('success', __('admin.slider_deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete slider.', [
                'slider_id' => $slider->id,
                'exception' => $e,
            ]);

            session()->flash('error', __('admin.slider_delete_failed'));
        }
    }

    /**
     * Swap slider position with adjacent sibling on the same target page.
     */
    protected function reorderWithinPage(Slider $slider, string $direction): void
    {
        $siblings = Slider::where('page_key', $slider->page_key)
            ->ordered()
            ->get()
            ->values();

        $currentIndex = $siblings->search(fn (Slider $item) => $item->id === $slider->id);
        if ($currentIndex === false) {
            return;
        }

        $targetIndex = $direction === 'up' ? $currentIndex - 1 : $currentIndex + 1;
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

        session()->flash('success', __('admin.slider_order_updated'));
    }

    public function render()
    {
        $this->authorize('viewAny', Slider::class);

        $query = Slider::with('primaryImage');

        if (! empty($this->search)) {
            $search = trim($this->search);
            $query->where(function ($q) use ($search) {
                $q->where('title_en', 'like', "%{$search}%")
                    ->orWhere('title_ar', 'like', "%{$search}%")
                    ->orWhere('subtitle_en', 'like', "%{$search}%")
                    ->orWhere('subtitle_ar', 'like', "%{$search}%")
                    ->orWhere('description_en', 'like', "%{$search}%")
                    ->orWhere('description_ar', 'like', "%{$search}%");
            });
        }

        if (! empty($this->filterPage)) {
            $query->where('page_key', $this->filterPage);
        }

        if ($this->filterStatus === 'active') {
            $query->where('is_active', true);
        } elseif ($this->filterStatus === 'inactive') {
            $query->where('is_active', false);
        }

        $sliders = $query->orderBy('page_key')->orderBy('sort_order')->orderBy('id')->paginate(12);

        return view('livewire.admin.sliders.slider-index', [
            'sliders' => $sliders,
            'heading' => __('admin.sliders'),
            'groupedTargetPages' => Slider::groupedTargetPages(),
            'targetPages' => Slider::targetPages(),
        ]);
    }
}
