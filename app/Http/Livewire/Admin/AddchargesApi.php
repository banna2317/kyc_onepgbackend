<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\VerificationApiCharges;

class AddchargesApi extends Component
{

    public $verification_category;
    public $kyc_type;
    public $charges;
    public $status = '';
    public $showModal = false;
    public $editId = null;
    public $deleteId = null;
    public $showDeleteModal = false;
    protected $rules = [
        'verification_category' => 'required',
        'kyc_type' => 'required',
        'charges' => 'required|numeric|min:0',
        'status' => 'required|in:active,inactive,coming_soon',
    ];

    public function openModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }
    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteConfirmed()
    {
        VerificationApiCharges::findOrFail($this->deleteId)->delete();

        $this->showDeleteModal = false;
        $this->deleteId = null;

        session()->flash('success', 'API charges deleted successfully');
    }
    public function edit($id)
    {
        $data = VerificationApiCharges::findOrFail($id);

        $this->editId = $id;
        $this->verification_category = $data->category;
        $this->kyc_type = $data->api_name;
        $this->charges = $data->charge;
        $this->status = $data->status;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        $exists = VerificationApiCharges::where('category', $this->verification_category)
            ->where('api_name', $this->kyc_type)
            ->when($this->editId, function ($q) {
                $q->where('id', '!=', $this->editId); // edit case ignore self
            })
            ->exists();

        if ($exists) {
            $this->addError(
                'kyc_type',
                'This API already exists for the selected category.'
            );
            return;
        }

        VerificationApiCharges::updateOrCreate(
            ['id' => $this->editId],
            [
                'category' => $this->verification_category,
                'api_name' => $this->kyc_type,
                'charge' => $this->charges,
                'status' => $this->status,
                'api_fees' => 0,

                'subscription_required' => false,
            ]
        );

        session()->flash(
            'success',
            $this->editId
                ? 'API charges updated successfully'
                : 'API charges added successfully'
        );

        $this->closeModal();
    }

    public function delete($id)
    {
        VerificationApiCharges::findOrFail($id)->delete();
        session()->flash('success', 'API charges deleted successfully');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->reset(['verification_category', 'kyc_type', 'charges', 'editId']);
        $this->status = 'inactive';
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.addcharges-api', [
            'chargesList' => VerificationApiCharges::latest()->get(),
        ])->layout('layouts.admin');
    }
}
