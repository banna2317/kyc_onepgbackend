<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;

use App\Models\RcBookVerifications;
use App\Models\RcSpecialVerifications;

class VehicleverificationApi extends Component
{
    use WithPagination;
    public $activeTab = 'vehicle';
    public $vehicleType = '';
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
        $this->vehicleType = '';

        $this->resetFilters();
        $this->resetModal();
    }
    public function viewvehicleDetails($id)
    {
         if ($this->vehicleType === 'RC Verification') {
         
            $this->selectedRecord = RcBookVerifications::with('user')->findOrFail($id);
        }
         if ($this->vehicleType === 'RC Special Verification') {
         
            $this->selectedRecord = RcSpecialVerifications::with('user')->findOrFail($id);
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

        $vehicleData = collect();

        if ($this->vehicleType === 'RC Verification') {
            $vehicleData = RcBookVerifications::with('user')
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
        if ($this->vehicleType === 'RC Special Verification') {
            $vehicleData = RcSpecialVerifications::with('user')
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


        return view('livewire.admin.vehicleverification-api', compact('vehicleData'))->layout('layouts.admin');
    }
}
