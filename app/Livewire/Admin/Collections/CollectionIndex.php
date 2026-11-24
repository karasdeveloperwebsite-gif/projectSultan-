<?php

namespace App\Livewire\Admin\Collections;

use App\Models\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Marketing Collections')]
class CollectionIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatus = '';
    public string $sortField = 'sort_order';
    public string $sortDirection = 'asc';

    protected $queryString = [
        'search' => ['except' => ''],
        'filterStatus' => ['except' => ''],
    ];

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingFilterStatus(): void { $this->resetPage(); }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function toggleFeatured(Collection $collection): void
    {
        $this->authorize('update', $collection);
        $collection->update(['is_featured' => !$collection->is_featured]);
        session()->flash('success', __('admin.collection_featured_updated'));
    }

    public function deleteCollection(Collection $collection): void
    {
        $this->authorize('delete', $collection);
        $collection->delete();
        session()->flash('success', __('admin.collection_deleted'));
    }

    public function render()
    {
        $this->authorize('viewAny', Collection::class);

        $query = Collection::query()
            ->with(['primaryImage'])
            ->withCount('products');

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name_en', 'like', "%{$this->search}%")
                  ->orWhere('name_ar', 'like', "%{$this->search}%")
                  ->orWhere('slug_en', 'like', "%{$this->search}%");
            });
        }

        if (!empty($this->filterStatus)) {
            $query->where('status', $this->filterStatus);
        }

        $collections = $query->orderBy($this->sortField, $this->sortDirection)->paginate(15);

        return view('livewire.admin.collections.collection-index', [
            'collections' => $collections,
            'heading' => __('admin.collections'),
        ]);
    }
}
