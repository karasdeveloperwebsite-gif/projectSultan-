<?php

namespace App\Livewire\Admin\CustomerReviews;

use App\Livewire\Forms\CustomerReviewForm;
use App\Models\CustomerReview;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Create Customer Review')]
class CustomerReviewCreate extends Component
{
    use WithFileUploads;

    public CustomerReviewForm $form;

    public function mount(): void
    {
        $this->authorize('create', CustomerReview::class);
    }

    public function save(): void
    {
        $this->authorize('create', CustomerReview::class);

        try {
            $this->form->store();
            session()->flash('success', __('admin.review_created'));
            $this->redirect(route('admin.customer-reviews'), navigate: true);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Failed to create customer review.', [
                'exception' => $e,
            ]);
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.admin.customer-reviews.customer-review-form', [
            'isEditing' => false,
        ])->layoutData(['heading' => __('admin.create_review')]);
    }
}
