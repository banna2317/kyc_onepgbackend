<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\DinVerifications;
use App\Models\CompanyVerifications;

class BusinessverificationApi extends Component
{

    use WithPagination;
    public $activeTab = 'business';
    public $businessType = '';
    public $searchVerificationId = '';
    public $statusFilter = '';
    public $dateFrom = '';
    public $dateTo = '';
    public $selectedRecord = null;
    public $showModal = false;

    protected $queryString = [
        'searchVerificationId',
        'statusFilter',
        'dateFrom',
        'dateTo',
    ];

    public function resetFilters()
    {
        $this->searchVerificationId = '';
        $this->statusFilter = '';
        $this->dateFrom = '';
        $this->dateTo = '';
        $this->resetPage();
    }

    public function updated($property)
    {
        if (
            in_array($property, [
                'searchVerificationId',
                'statusFilter',
                'dateFrom',
                'dateTo',
                'aadhaarType',
                'panType'
            ])
        ) {
            $this->resetPage();
        }
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
        $this->businessType = '';

        $this->resetFilters();
        $this->resetModal();
    }
    public function viewbusinessDetails($id)
    {
        if ($this->businessType === 'CIN Verification') {

            $this->selectedRecord = CompanyVerifications::with('user')->findOrFail($id);
        }
        if ($this->businessType === 'DIN Verification') {
            $this->selectedRecord = DinVerifications::with('user')->findOrFail($id);
        }



        $this->showModal = true;
    }
    public function closeModal()
    {
        $this->resetModal();
    }

    private function resetModal()
    {
        $this->showModal = false;
        $this->selectedRecord = null;
    }
    public function render()
    {

        $businessData = collect();

        if ($this->businessType === 'CIN Verification') {
            $businessData = CompanyVerifications::with('user')
                ->when(
                    $this->searchVerificationId,
                    fn($q) =>
                    $q->where('verification_id', 'like', '%' . $this->searchVerificationId . '%')
                )
                ->when(
                    $this->statusFilter,
                    fn($q) =>
                    $q->where('status', $this->statusFilter)
                )
                ->when(
                    $this->dateFrom,
                    fn($q) =>
                    $q->whereDate('created_at', '>=', $this->dateFrom)
                )
                ->when(
                    $this->dateTo,
                    fn($q) =>
                    $q->whereDate('created_at', '<=', $this->dateTo)
                )
                ->latest()
                ->paginate(10);
        }


        if ($this->businessType === 'DIN Verification') {
            $businessData = DinVerifications::with('user')
                ->when(
                    $this->searchVerificationId,
                    fn($q) =>
                    $q->where('verification_id', 'like', '%' . $this->searchVerificationId . '%')
                )
                ->when(
                    $this->statusFilter,
                    fn($q) =>
                    $q->where('status', $this->statusFilter)
                )
                ->when(
                    $this->dateFrom,
                    fn($q) =>
                    $q->whereDate('created_at', '>=', $this->dateFrom)
                )
                ->when(
                    $this->dateTo,
                    fn($q) =>
                    $q->whereDate('created_at', '<=', $this->dateTo)
                )
                ->latest()
                ->paginate(10);
        }

        return view('livewire.admin.businessverification-api', compact('businessData'))->layout('layouts.admin');
    }
}
