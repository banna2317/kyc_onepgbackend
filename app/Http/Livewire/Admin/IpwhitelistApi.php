<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\IpWhitelists;
use App\Models\User;


class IpwhitelistApi extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    public $showDeleteModal = false;
    // List search
    public $search = '';

    // Form fields
    public $ip_whitelist, $user_id, $editId;

    // Modal
    public $showModal = false;

    // User autocomplete
    public $userSearch = '';
    public $userResults = [];

    protected $rules = [
        'user_id' => 'required',
        'ip_whitelist' => 'required|ip',
    ];

    /* ---------------- MODAL ---------------- */

    public function openModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }
    public function deleteConfirmed()
{
    IpWhitelists::findOrFail($this->deleteId)->delete();

    $this->showDeleteModal = false;
    $this->deleteId = null;

    session()->flash('success', 'IP deleted successfully');
}

    public function closeModal()
    {
        $this->showModal = false;
    }
    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }
    /* ---------------- USER SEARCH (10k SAFE) ---------------- */

    public function updatedUserSearch()
    {
        if (strlen($this->userSearch) < 2) {
            $this->userResults = [];
            return;
        }

        $this->userResults = User::where(function ($q) {
            $q->where('name', 'like', "%{$this->userSearch}%")
                ->orWhere('email', 'like', "%{$this->userSearch}%")
                ->orWhere('phone_number', 'like', "%{$this->userSearch}%");
        })
            ->limit(10)
            ->get();
    }

    public function selectUser($id)
    {
        $user = User::findOrFail($id);

        $this->user_id = $user->id;
        $this->userSearch = $user->name . ' (' . $user->email . ')';
        $this->userResults = [];
    }

    /* ---------------- CRUD ---------------- */

    public function save()
    {
        $this->validate();

        IpWhitelists::updateOrCreate(
            ['id' => $this->editId],
            [
                'user_id' => $this->user_id,
                'ip_whitelist' => $this->ip_whitelist,
            ]
        );

        session()->flash('success', $this->editId ? 'IP updated successfully' : 'IP added successfully');

        $this->closeModal();
        $this->resetForm();
    }

    public function edit($id)
    {
        $data = IpWhitelists::with('user')->findOrFail($id);

        $this->editId = $id;
        $this->user_id = $data->user_id;
        $this->userSearch = $data->user->name . ' (' . $data->user->email . ')';
        $this->ip_whitelist = $data->ip_whitelist;

        $this->showModal = true;
    }

    public function delete($id)
    {
        IpWhitelists::findOrFail($id)->delete();
        session()->flash('success', 'IP deleted successfully');
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->user_id = null;
        $this->ip_whitelist = null;
        $this->userSearch = '';
        $this->userResults = [];
    }

    /* ---------------- RENDER ---------------- */

    public function render()
    {
        return view('livewire.admin.ipwhitelist-api', [
            'ipWhitelists' => IpWhitelists::with('user')
                ->where(function ($q) {
                    $q->where('ip_whitelist', 'like', "%{$this->search}%")
                        ->orWhereHas('user', function ($u) {
                            $u->where('name', 'like', "%{$this->search}%")
                                ->orWhere('email', 'like', "%{$this->search}%")
                                ->orWhere('phone_number', 'like', "%{$this->search}%");
                        });
                })
                ->latest()
                ->paginate(10),
        ])->layout('layouts.admin');
    }
}
