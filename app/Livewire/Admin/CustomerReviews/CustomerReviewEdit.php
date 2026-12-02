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
#[Title('Edit Customer Review')]
class CustomerReviewEdit extends Component
{
    use WithFileUploads;

    public CustomerReview $customerReview;
    public CustomerReviewForm $form;

    public function mount(CustomerReview $customerReview): void
    {
        $this->authorize('update', $customerReview);
        $this->customerReview = $customerReview;
        $this->form->setReview($customerReview);
    }

    public function save(): void
    {
        $this->authorize('update', $this->customerReview);

        try {
            $this->form->update();
            session()->flash('success', __('admin.review_updated'));
            $this->redirect(route('admin.customer-reviews'), navigate: true);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Failed to update customer review.', [
                'review_id' => $this->customerReview->id,
                'exception' => $e,
            ]);
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.admin.customer-reviews.customer-review-form', [
            'isEditing' => true,
        ])->layoutData(['heading' => __('admin.edit_review')]);
    }
}
