<?php

namespace App\Http\Livewire\Admin;

use App\Models\User;
use App\Models\VerificationApiCharges;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\UserCustomApiCharges;


class Users extends Component
{

    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $tab = 'all';
    public $search = '';
    public $selectedUser = null;
    public $confirmAction = null;
    public $confirmUserId = null;


    public $verification_category = '';
    public $verificationApis = [];

    public $selectedApiId = '';
    public $selectedApiCharge = null;
    public $customCharge = '';
    public $editingChargeId = null;
    public $editChargeAmount = '';
    public function updatedVerificationCategory($category)
    {
        // Reset dependent data
        $this->verificationApis = [];

        if (!$category) {
            return;
        }

        $this->verificationApis = VerificationApiCharges::where(
            'category',
            $category
        )->get();
    }
    protected function rules()
    {
        return [
            'customCharge' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    if (
                        $this->selectedApiCharge &&
                        bccomp($value, $this->selectedApiCharge->charge, 2) >= 0
                    ) {
                        $fail('Custom charge must be less than the default charge.');
                    }
                },
            ],
        ];
    }

    public function saveCustomCharge()
    {
        if (!$this->selectedUser || !$this->selectedApiCharge) {
            session()->flash('error', 'User or API not selected');
            return;
        }

        $this->validate();

        $exists = UserCustomApiCharges::where('user_id', $this->selectedUser->id)
            ->where('verification_api_charge_id', $this->selectedApiCharge->id)
            ->exists();

        if ($exists) {
            session()->flash('error', 'Custom charge for this API already exists for the user. You can edit the existing charge.');
            return;
        }

        UserCustomApiCharges::updateOrCreate(
            [
                'user_id' => $this->selectedUser->id,
                'verification_api_charge_id' => $this->selectedApiCharge->id,
            ],
            [
                'charge'   => $this->customCharge,
                'api_fees' => $this->selectedApiCharge->api_fees,
            ]
        );

        $this->selectedUser = $this->selectedUser->fresh('customApiCharges.verificationApiCharge');
        $this->reset([
            'verification_category',
            'verificationApis',
            'selectedApiId',
            'selectedApiCharge',
            'customCharge',
        ]);

        session()->flash('success', 'Custom API charge saved successfully');
    }
    public function editCustomCharge($id)
    {
        $charge = UserCustomApiCharges::with('verificationApiCharge')->findOrFail($id);

        $this->editingChargeId = $id;
        $this->editChargeAmount = $charge->charge;
    }
    public function updateCustomCharge()
    {
        $charge = UserCustomApiCharges::with('verificationApiCharge')
            ->findOrFail($this->editingChargeId);

        if ($this->editChargeAmount > $charge->verificationApiCharge->charge) {
            session()->flash('error', 'Custom charge cannot be greater than the default charge.');
            return;
        }

        $charge->update([
            'charge' => $this->editChargeAmount,
        ]);



        $this->editingChargeId = null;
        $this->editChargeAmount = '';
        $this->selectedUser = $this->selectedUser->fresh('customApiCharges.verificationApiCharge');
        session()->flash('success', 'Custom API charge updated successfully');
    }

    public function deleteCustomCharge($id)
    {
        UserCustomApiCharges::findOrFail($id)->delete();
        $this->selectedUser = $this->selectedUser->fresh('customApiCharges.verificationApiCharge');
        session()->flash('success', 'Custom API charge deleted successfully');
    }


    public function updatedSelectedApiId($apiId)
    {
        $this->selectedApiCharge = null;

        if (!$apiId) {
            return;
        }

        $this->selectedApiCharge = VerificationApiCharges::find($apiId);
    }

    public function updatedTab()
    {
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    /* =========================
        USER ACTIONS
    ========================== */

    public function selectUser($userId)
    {
        $this->selectedUser = User::with([
            'details',
            'customApiCharges.verificationApiCharge'
        ])->findOrFail($userId);
    }

    public function confirm($action, $userId)
    {
        $this->confirmAction = $action;
        $this->confirmUserId = $userId;

        $this->dispatchBrowserEvent('show-confirm-modal');
    }

    public function executeAction()
    {
        $user = User::with('details')->find($this->confirmUserId);

        if (!$user) {
            session()->flash('error', 'User not found');
            return;
        }

        /* =========================
            VERIFY / UNVERIFY
        ========================== */
        if ($this->confirmAction === 'verify') {

            if (!$user->details) {
                session()->flash('error', 'User KYC details not found');
                return;
            }

            // Required KYC fields
            $requiredFields = [
                'pancard_number',
                'pancard_name',
                'pancard_image',
                'aadhaar_front_image',
                'aadhaar_back_image',
                'aadhaar_number',
                'aadhaar_name',
                'account_number',
                'ifsc_code',
                'holder_name',
                'dob',
            ];

            foreach ($requiredFields as $field) {
                if (empty($user->details->$field)) {
                    session()->flash('error', 'Please complete all KYC details before verification');

                    return;
                }
            }

            if (!$user->details->i_agree) {
                session()->flash('error', 'User has not accepted the agreement');
                return;
            }

            $user->details->update([
                'is_verified' => !$user->details->is_verified
            ]);

            session()->flash(
                'success',
                'User ' . $user->name . ' is now ' . ($user->details->is_verified ? 'Verified' : 'Unverified')
            );
        }

        /* =========================
            BLOCK / UNBLOCK
        ========================== */
        if ($this->confirmAction === 'block') {

            $user->update([
                'user_active' => !$user->user_active
            ]);

            session()->flash(
                'success',
                'User ' . $user->name . ' is now ' . ($user->user_active ? 'Active' : 'Blocked')
            );
        }

        $this->confirmAction = null;
        $this->confirmUserId = null;
    }

    /* =========================
        USERS LIST
    ========================== */

    public function getUsersProperty()
    {
        return User::with([
            'details',
            'customApiCharges.verificationApiCharge'
        ])
            ->where('id', '!=', 1)
            ->when($this->tab === 'blocked', fn($q) => $q->where('user_active', false))
            ->when(
                $this->tab === 'unverified',
                fn($q) =>
                $q->whereHas('details', fn($qq) => $qq->where('is_verified', false))
            )
            ->when($this->search, function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%");
            })
            ->orderByDesc('id')
            ->paginate(10);
    }

    /* =========================
        COUNTS
    ========================== */

    public function getAllCountProperty()
    {
        return User::where('id', '!=', 1)->count();
    }

    public function getBlockedCountProperty()
    {
        return User::where('id', '!=', 1)
            ->where('user_active', false)
            ->count();
    }

    public function getUnverifiedCountProperty()
    {
        return User::where('id', '!=', 1)
            ->whereHas('details', fn($q) => $q->where('is_verified', false))
            ->count();
    }

    /* =========================
        RENDER
    ========================== */

    public function render()
    {
        return view('livewire.admin.users', [
            'users' => $this->users,
        ])->layout('layouts.admin');
    }
}
