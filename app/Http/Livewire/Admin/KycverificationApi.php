<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;

use App\Models\PanAdhaarLink;
use App\Models\AadhaarValidations;
use App\Models\VoterVerifications;
use App\Models\PanDobVerifications;
use App\Models\AadhaarVerifications;
use App\Models\LicenseVerifications;
use App\Models\PancardVerifications;
use App\Models\PancardLiteVerification;

class KycverificationApi extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $activeTab = 'aadhaar';
    public $aadhaarType = '';
    public $panType = '';
    public $licenseType = '';
    public $voteridType = '';

    // filters
    public $searchVerificationId = '';
    public $statusFilter = '';
    public $dateFrom = '';
    public $dateTo = '';

    // modal
    public $showModal = false;
    public $selectedRecord = null;

    protected $queryString = [
        'searchVerificationId',
        'statusFilter',
        'dateFrom',
        'dateTo',
    ];

    /* ---------------- TAB ---------------- */
    public function setTab($tab)
    {
        $this->activeTab = $tab;
        $this->aadhaarType = '';
        $this->panType = '';
        $this->voteridType = '';
        $this->licenseType = '';
        $this->resetFilters();
        $this->resetModal();
    }

    /* ---------------- FILTER RESET ---------------- */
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

    /* ---------------- VIEW DETAILS ---------------- */
    public function viewAadhaarDetails($id)
    {
        if ($this->aadhaarType === 'Aadhaar v2 Generate OTP') {
            $this->selectedRecord = AadhaarVerifications::with('user')->findOrFail($id);
        }

        if ($this->aadhaarType === 'Aadhaar Validation') {
            $this->selectedRecord = AadhaarValidations::with('user')->findOrFail($id);
        }

        $this->showModal = true;
    }
    public function viewVoterIdDetails($id)
    {
        if ($this->voteridType === 'Voter ID Verification') {
            $this->selectedRecord = VoterVerifications::with('user')->findOrFail($id);
        }
        $this->showModal = true;
    }
    public function viewLicenseDetails($id)
    {
        if ($this->licenseType === 'DL Verification') {
            $this->selectedRecord = LicenseVerifications::with('user')->findOrFail($id);
        }
        $this->showModal = true;
    }

    public function viewPanDetails($id)
    {
        if ($this->panType === 'Pan') {
            $this->selectedRecord = PancardLiteVerification::with('user')->findOrFail($id);
        }

        if ($this->panType === 'Pan Aadhaar Linked Check API') {
            $this->selectedRecord = PanAdhaarLink::with('user')->findOrFail($id);
        }

        if ($this->panType === 'Pan Validation') {
            $this->selectedRecord = PancardVerifications::with('user')->findOrFail($id);
        }

        if ($this->panType === 'PAN with DOB Verification API') {
            $this->selectedRecord = PanDobVerifications::with('user')->findOrFail($id);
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

    /* ---------------- RENDER ---------------- */
    public function render()
    {
        $aadhaarData = collect();
        $panData = collect();
        $voteridData = collect();
        $licenseData = collect();

        /* ---------- Aadhaar ---------- */
        if ($this->aadhaarType === 'Aadhaar v2 Generate OTP') {
            $aadhaarData = AadhaarVerifications::with('user')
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

        if ($this->aadhaarType === 'Aadhaar Validation') {
            $aadhaarData = AadhaarValidations::with('user')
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

        /* ---------- PAN ---------- */
        if ($this->panType === 'Pan') {
            $panData = PancardLiteVerification::with('user')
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

        if ($this->panType === 'Pan Aadhaar Linked Check API') {
            $panData = PanAdhaarLink::with('user')->when(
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
                )->latest()->paginate(10);
        }

        if ($this->panType === 'Pan Validation') {
            $panData = PancardVerifications::with('user')->when(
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
                )->latest()->paginate(10);
        }

        if ($this->panType === 'PAN with DOB Verification API') {
            $panData = PanDobVerifications::with('user')->when(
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
                )->latest()->paginate(10);
        }

        /* ---------- VOTERID ---------- */


        if ($this->voteridType === 'Voter ID Verification') {
            $voteridData = VoterVerifications::with('user')->when(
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
                )->latest()->paginate(10);
        }

        /* ---------- LICENSE ---------- */

        if ($this->licenseType === 'DL Verification') {
            $licenseData = LicenseVerifications::with('user')->when(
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
                )->latest()->paginate(10);
        }

        return view('livewire.admin.kycverification-api', compact('aadhaarData', 'panData', 'voteridData', 'licenseData'))
            ->layout('layouts.admin');
    }
}
