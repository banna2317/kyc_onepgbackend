<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\BankMobileUpi;
use App\Models\PanAdhaarLink;
use App\Models\BankVerification;
use App\Models\DinVerifications;
use App\Models\AadhaarValidations;
use App\Models\GstinVerifications;
use App\Models\VoterVerifications;
use App\Models\BankUpiVerification;
use App\Models\FastagVerifications;
use App\Models\PanDobVerifications;
use App\Models\RcBookVerifications;
use App\Models\AadhaarVerifications;
use App\Models\BankIfscVerification;
use App\Models\BankMobileUpiAdvance;
use App\Models\CompanyVerifications;
use App\Models\LicenseVerifications;
use App\Models\RcEngineVerifications;
use App\Models\PanLinkedVerifications;
use App\Models\PanMaskedVerifications;
use App\Models\RcMobilelVerifications;
use App\Models\RcSpecialVerifications;
use App\Models\PanAdvanceVerifications;
use App\Models\PancardLiteVerification;
use App\Models\BankVerificationPennyDrop;
use App\Models\BankVerificationPennyLess;
use Illuminate\Support\Carbon;

class Dashboard extends Component
{
    public $filterType = '';
    public $fromDate;
    public $toDate;
    public $search = '';
    public $searchUsers = [];
    public $showDropdown = false;

    public $totalVerifications = 0;
    public $successCount = 0;
    public $failedCount = 0;
    public $totalFees = 0;
    public $successFees = 0;
    public $failedFees = 0;
    // 

    public $chartLabels = [];
    public $chartTotalRecords = [];
    public $chartTotalFees = [];
    public $dateRange = 'current_month';

    // 

    public function getChartTitleProperty()
    {
        if ($this->fromDate && $this->toDate) {
            return 'Verification Trend (' .
                \Carbon\Carbon::parse($this->fromDate)->format('d M Y') .
                ' - ' .
                \Carbon\Carbon::parse($this->toDate)->format('d M Y') .
                ')';
        }

        switch ($this->dateRange) {
            case 'today':
                return 'Verification Trend (Today)';
            case '7_days':
                return 'Verification Trend (Last 7 Days)';
            case '3_weeks':
                return 'Verification Trend (Last 3 Weeks)';
            case '3_months':
                return 'Verification Trend (Last 3 Months)';
            case '6_months':
                return 'Verification Trend (Last 6 Months)';
            case '1_year':
                return 'Verification Trend (Last 1 Year)';
            case 'current_month':
                return 'Verification Trend (Current Month)';
            case 'all':
                return 'Verification Trend (All Time)';
            default:
                return 'Verification Trend';
        }
    }

    public function mount()
    {
        $this->applyDateRange();
        $this->loadStats();
    }

    /* 🔄 AUTO RELOAD ON FILTER CHANGE */
    public function updatedFilterType()
    {
        $this->loadStats();
    }
    public function updatedDateRange()
    {
        $this->applyDateRange();
        $this->loadStats();
    }
    public function updatedFromDate()
    {
        $this->dateRange = null; // manual override
        $this->loadStats();
    }

    public function updatedToDate()
    {
        $this->dateRange = null;
        $this->loadStats();
    }

    private function applyDateRange()
    {
        switch ($this->dateRange) {

            case 'today':
                $this->fromDate = Carbon::today()->toDateString();
                $this->toDate   = Carbon::today()->toDateString();
                break;

            case '7_days':
                $this->fromDate = Carbon::now()->subDays(6)->toDateString();
                $this->toDate   = Carbon::now()->toDateString();
                break;

            case '3_weeks':
                $this->fromDate = Carbon::now()->subWeeks(3)->toDateString();
                $this->toDate   = Carbon::now()->toDateString();
                break;

            case '3_months':
                $this->fromDate = Carbon::now()->subMonths(3)->toDateString();
                $this->toDate   = Carbon::now()->toDateString();
                break;

            case '6_months':
                $this->fromDate = Carbon::now()->subMonths(6)->toDateString();
                $this->toDate   = Carbon::now()->toDateString();
                break;

            case '1_year':
                $this->fromDate = Carbon::now()->subYear()->toDateString();
                $this->toDate   = Carbon::now()->toDateString();
                break;

            case 'all':
                $this->fromDate = null;
                $this->toDate   = null;
                break;

            default: // CURRENT MONTH
                $this->fromDate = Carbon::now()->startOfMonth()->toDateString();
                $this->toDate   = Carbon::now()->endOfMonth()->toDateString();
        }
    }


    public function updatedSearch()
    {

        if (strlen($this->search) < 2) {
            $this->searchUsers = [];
            $this->showDropdown = false;
            $this->loadStats();
            return;
        }

        $this->searchUsers = User::where('name', 'like', '%' . $this->search . '%')
            ->orWhere('phone_number', 'like', '%' . $this->search . '%')
            ->orWhere('email', 'like', '%' . $this->search . '%')
            ->limit(8)
            ->get();

        $this->showDropdown = true;

        $this->loadStats();
    }
    public function selectUser($value)
    {
        $this->search = $value;
        $this->showDropdown = false;
        $this->loadStats();
    }
    public function loadStats()
    {
        $categoryModels = [

            'KYC' => [
                AadhaarValidations::class,
                AadhaarVerifications::class,
                PanAdhaarLink::class,
                PanAdvanceVerifications::class,
                PancardLiteVerification::class,
                PanDobVerifications::class,
                PanLinkedVerifications::class,
                PanMaskedVerifications::class,
                VoterVerifications::class,
                LicenseVerifications::class,
            ],

            'Banking' => [
                BankIfscVerification::class,
                BankMobileUpi::class,
                BankMobileUpiAdvance::class,
                BankUpiVerification::class,
                BankVerification::class,
                BankVerificationPennyDrop::class,
                BankVerificationPennyLess::class,
            ],

            'Vehicle' => [
                RcBookVerifications::class,
                RcEngineVerifications::class,
                RcMobilelVerifications::class,
                RcSpecialVerifications::class,
                FastagVerifications::class,
            ],

            'Business' => [
                CompanyVerifications::class,
                GstinVerifications::class,
                DinVerifications::class,
            ],
        ];

        /* 🔁 RESET COUNTS */
        $this->totalVerifications = 0;
        $this->successCount = 0;
        $this->failedCount = 0;
        $this->totalFees = 0;
        $this->successFees = 0;
        $this->failedFees = 0;

        /* 📌 SELECT MODELS */
        $models = [];

        if ($this->filterType && isset($categoryModels[$this->filterType])) {
            $models = $categoryModels[$this->filterType];
        } else {
            foreach ($categoryModels as $group) {
                $models = array_merge($models, $group);
            }
        }

        foreach ($models as $model) {

            $query = $model::query();

            /* 📅 DATE FILTER */
            if ($this->fromDate) {
                $query->whereDate('created_at', '>=', $this->fromDate);
            }

            if ($this->toDate) {
                $query->whereDate('created_at', '<=', $this->toDate);
            }

            /* 🔍 USER SEARCH (name / mobile / email) */
            if ($this->search) {
                $query->whereHas('user', function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('phone_number', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            }

            /* 📊 COUNTS */
            $this->totalVerifications += $query->count();

            $this->successCount += (clone $query)
                ->where('status', 'success')
                ->count();

            $this->failedCount += (clone $query)
                ->where('status', 'failed')
                ->count();

            /* 💰 FEES */
            $this->totalFees += (clone $query)->sum('fees');

            $this->successFees += (clone $query)
                ->where('status', 'success')
                ->sum('fees');

            $this->failedFees += (clone $query)
                ->where('status', 'failed')
                ->sum('fees');
        }


        $this->loadChartData();
    }

    private function getModels()
    {
        $categoryModels = [

            'KYC' => [
                AadhaarValidations::class,
                AadhaarVerifications::class,
                PanAdhaarLink::class,
                PanAdvanceVerifications::class,
                PancardLiteVerification::class,
                PanDobVerifications::class,
                PanLinkedVerifications::class,
                PanMaskedVerifications::class,
                VoterVerifications::class,
                LicenseVerifications::class,
            ],

            'Banking' => [
                BankIfscVerification::class,
                BankMobileUpi::class,
                BankMobileUpiAdvance::class,
                BankUpiVerification::class,
                BankVerification::class,
                BankVerificationPennyDrop::class,
                BankVerificationPennyLess::class,
            ],

            'Vehicle' => [
                RcBookVerifications::class,
                RcEngineVerifications::class,
                RcMobilelVerifications::class,
                RcSpecialVerifications::class,
                FastagVerifications::class,
            ],

            'Business' => [
                CompanyVerifications::class,
                GstinVerifications::class,
                DinVerifications::class,
            ],
        ];

        /* 📌 SELECT MODELS */
        $models = [];

        if ($this->filterType && isset($categoryModels[$this->filterType])) {
            $models = $categoryModels[$this->filterType];
        } else {
            foreach ($categoryModels as $group) {
                $models = array_merge($models, $group);
            }
        }

        return $models;
    }


    public function loadChartData()
    {
        $this->chartLabels = [];
        $this->chartTotalRecords = [];
        $this->chartTotalFees = [];

        if (!$this->fromDate || !$this->toDate) return;

        $models = $this->getModels();
        $start  = Carbon::parse($this->fromDate);
        $end    = Carbon::parse($this->toDate);

        // ✅ 1 MONTH TAK → DAY WISE
        $isDaily = in_array($this->dateRange, [
            'today',
            '7_days',
            '3_weeks',
            'current_month'
        ]);

        /*
    |--------------------------------------------------------------------------
    | DAY WISE
    |--------------------------------------------------------------------------
    */
        if ($isDaily) {

            while ($start <= $end) {

                $date = $start->toDateString();
                $this->chartLabels[] = $start->format('d M');

                $records = 0;
                $fees = 0;

                foreach ($models as $model) {

                    $query = $model::whereDate('created_at', $date);

                    if ($this->search) {
                        $query->whereHas('user', function ($q) {
                            $q->where('name', 'like', "%{$this->search}%")
                                ->orWhere('phone_number', 'like', "%{$this->search}%")
                                ->orWhere('email', 'like', "%{$this->search}%");
                        });
                    }

                    $records += $query->count();
                    $fees    += $query->sum('fees');
                }

                $this->chartTotalRecords[] = $records;
                $this->chartTotalFees[] = $fees;

                $start->addDay();
            }
        }

        /*
    |--------------------------------------------------------------------------
    | MONTH WISE (3+ months)
    |--------------------------------------------------------------------------
    */ else {

            $current = $start->copy()->startOfMonth();

            while ($current <= $end) {

                $monthStart = $current->copy()->startOfMonth();
                $monthEnd   = $current->copy()->endOfMonth();

                // label
                if (in_array($this->dateRange, ['3_months', '6_months'])) {
                    $this->chartLabels[] = $current->format('M');       // Jan Feb
                } else {
                    $this->chartLabels[] = $current->format('M Y');     // Jan 2025
                }

                $records = 0;
                $fees = 0;

                foreach ($models as $model) {

                    $query = $model::whereBetween('created_at', [
                        $monthStart,
                        $monthEnd
                    ]);

                    if ($this->search) {
                        $query->whereHas('user', function ($q) {
                            $q->where('name', 'like', "%{$this->search}%")
                                ->orWhere('phone_number', 'like', "%{$this->search}%")
                                ->orWhere('email', 'like', "%{$this->search}%");
                        });
                    }

                    $records += $query->count();
                    $fees    += $query->sum('fees');
                }

                $this->chartTotalRecords[] = $records;
                $this->chartTotalFees[] = $fees;

                $current->addMonth();
            }
        }

        $this->emit(
            'updateLineChart',
            $this->chartLabels,
            $this->chartTotalRecords,
            $this->chartTotalFees
        );
    }




    public function render()
    {
        return view('livewire.admin.dashboard')
            ->layout('layouts.admin');
    }
}
