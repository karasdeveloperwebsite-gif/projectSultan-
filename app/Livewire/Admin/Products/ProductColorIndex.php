<?php

namespace App\Livewire\Admin\Products;

use App\Models\ProductColor;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Product Colors')]
class ProductColorIndex extends Component
{
    public ?int $editingId = null;
    public string $name_ar = '';
    public string $name_en = '';
    public string $hex = '#A85F3D';
    public int $sort_order = 0;
    public bool $is_active = true;

    protected function rules(): array
    {
        return [
            'name_ar' => ['required', 'string', 'max:100', Rule::unique('product_colors', 'name_ar')->ignore($this->editingId)],
            'name_en' => ['required', 'string', 'max:100', Rule::unique('product_colors', 'name_en')->ignore($this->editingId)],
            'hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ];
    }

    public function edit(ProductColor $color): void
    {
        $this->editingId = $color->id;
        $this->name_ar = $color->name_ar;
        $this->name_en = $color->name_en;
        $this->hex = $color->hex;
        $this->sort_order = $color->sort_order;
        $this->is_active = $color->is_active;
        $this->resetValidation();
    }

    public function save(): void
    {
        $data = $this->validate();
        ProductColor::updateOrCreate(['id' => $this->editingId], $data);
        $this->resetForm();
        session()->flash('success', __('admin.product_color_saved'));
    }

    public function toggleActive(ProductColor $color): void
    {
        $color->update(['is_active' => ! $color->is_active]);
    }

    public function delete(ProductColor $color): void
    {
        if ($color->products()->exists()) {
            $this->addError('color', __('admin.product_color_in_use'));
            return;
        }

        $color->delete();
        session()->flash('success', __('admin.product_color_deleted'));
        if ($this->editingId === $color->id) {
            $this->resetForm();
        }
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'name_ar', 'name_en', 'sort_order', 'is_active']);
        $this->hex = '#A85F3D';
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.products.product-color-index', [
            'colors' => ProductColor::withCount('products')->ordered()->get(),
        ]);
    }
}
