<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;

use Livewire\WithPagination;
use App\Models\BankMobileUpi;
use App\Models\BankVerification;
use App\Models\BankUpiVerification;
use App\Models\BankIfscVerification;
use App\Models\BankVerificationPennyDrop;
use App\Models\BankVerificationPennyLess;

class BankingverificationApi extends Component
{
    use WithPagination;
    public $activeTab = 'banking';
    public $bankingType = '';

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
        $this->bankingType = '';

        $this->resetFilters();
        $this->resetModal();
    }

    public function viewbankingDetails($id)
    {
        if ($this->bankingType === 'Bank Account Verification Penny Drop') {
            $this->selectedRecord = BankVerificationPennyDrop::with('user')->findOrFail($id);
        }
        if ($this->bankingType === 'Bank Account Verification') {
            $this->selectedRecord = BankVerification::with('user')->findOrFail($id);
        }
        if ($this->bankingType === 'Mobile To UPI') {
            $this->selectedRecord = BankMobileUpi::with('user')->findOrFail($id);
        }
        if ($this->bankingType === 'Bank Account Verification Penny Less') {
            $this->selectedRecord = BankVerificationPennyLess::with('user')->findOrFail($id);
        }
        if ($this->bankingType === 'UPI Verification') {
            $this->selectedRecord = BankUpiVerification::with('user')->findOrFail($id);
        }
     
        if ($this->bankingType === 'IFSC To Bank Verification') {    
            $this->selectedRecord = BankIfscVerification::with('user')->findOrFail($id);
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

        $bankingData = collect();

        if ($this->bankingType === 'Bank Account Verification Penny Drop') {
            $bankingData = BankVerificationPennyDrop::with('user')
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
        if ($this->bankingType === 'Bank Account Verification') {
            $bankingData = BankVerification::with('user')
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
        if ($this->bankingType === 'Mobile To UPI') {
            $bankingData = BankMobileUpi::with('user')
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
        if ($this->bankingType === 'Bank Account Verification Penny Less') {
            $bankingData = BankVerificationPennyLess::with('user')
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
        if ($this->bankingType === 'UPI Verification') {
            $bankingData = BankUpiVerification::with('user')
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
        if ($this->bankingType === 'IFSC To Bank Verification') {
            $bankingData = BankIfscVerification::with('user')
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

        return view('livewire.admin.bankingverification-api', compact('bankingData'))->layout('layouts.admin');
    }
}
