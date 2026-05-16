<div class="container-fluid mt-4">

    <h4 class="mb-3">IP Whitelist</h4>

    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Top Bar --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                {{-- Search --}}
                <div class="position-relative flex-grow-1" style="max-width:420px;">
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                    <input type="text"
                        wire:model.debounce.500ms="search"
                        class="form-control ps-5"
                        placeholder="Search by name, email, phone or IP">
                </div>

                {{-- Add Button --}}
                <button class="btn btn-primary d-flex align-items-center gap-2"
                    wire:click="openModal">
                    <i class="bi bi-plus-lg"></i>
                    Add IP
                </button>

            </div>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card">
        <div class="card-body p-0 p-md-3">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>IP</th>
                            <th class="text-center" width="120">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ipWhitelists as $key => $ip)
                            <tr>
                                <td>{{ $ipWhitelists->firstItem() + $key }}</td>
                                <td>{{ $ip->user?->name }}</td>
                                <td>{{ $ip->user?->email }}</td>
                                <td>{{ $ip->user?->phone_number }}</td>
                                <td class="text-nowrap">{{ $ip->ip_whitelist }}</td>
                                <td>
                                    <div class="d-flex flex-column flex-md-row gap-1 justify-content-center">
                                        <button class="btn btn-sm btn-warning"
                                            wire:click="edit({{ $ip->id }})">
                                            Edit
                                        </button>
                                        <button class="btn btn-sm btn-danger"
                                            wire:click="confirmDelete({{ $ip->id }})">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No data found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-3">
        {{ $ipWhitelists->links() }}
    </div>

    {{-- ADD / EDIT MODAL --}}
    @if ($showModal)
        <div class="modal fade show d-block" tabindex="-1"
            style="background:rgba(0,0,0,.5)">
            <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">
                            {{ $editId ? 'Edit IP' : 'Add IP' }}
                        </h5>
                        <button type="button" class="btn-close"
                            wire:click="closeModal"></button>
                    </div>

                    <div class="modal-body px-3 px-md-4">

                        {{-- User Search --}}
                        <div class="mb-3 position-relative">
                            <label class="form-label fw-semibold">User</label>
                            <input type="text"
                                wire:model.debounce.400ms="userSearch"
                                class="form-control"
                                placeholder="Search name / email / phone">

                            @if (!empty($userResults))
                                <ul class="list-group position-absolute w-100 shadow"
                                    style="z-index:1050; max-height:200px; overflow:auto;">
                                    @foreach ($userResults as $user)
                                        <li class="list-group-item list-group-item-action"
                                            style="cursor:pointer"
                                            wire:click="selectUser({{ $user->id }})">
                                            {{ $user->name }} | {{ $user->email }} | {{ $user->phone_number }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            @error('user_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- IP --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">IP Address</label>
                            <input wire:model="ip_whitelist"
                                class="form-control"
                                placeholder="e.g. 192.168.1.1">
                            @error('ip_whitelist')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    <div class="modal-footer d-flex justify-content-end gap-2">
                        <button class="btn btn-secondary"
                            wire:click="closeModal">
                            Cancel
                        </button>
                        <button class="btn btn-primary"
                            wire:click="save">
                            {{ $editId ? 'Update' : 'Save' }}
                        </button>
                    </div>

                </div>
            </div>
        </div>
    @endif

    {{-- DELETE MODAL --}}
    @if ($showDeleteModal)
        <div class="modal fade show d-block" tabindex="-1"
            style="background:rgba(0,0,0,.5)">
            <div class="modal-dialog modal-dialog-centered modal-sm modal-fullscreen-sm-down">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title text-danger">
                            Confirm Delete
                        </h5>
                        <button type="button" class="btn-close"
                            wire:click="$set('showDeleteModal', false)">
                        </button>
                    </div>

                    <div class="modal-body">
                        <p class="mb-0">
                            Are you sure you want to delete this IP?
                            <br>
                            <strong>This action cannot be undone.</strong>
                        </p>
                    </div>

                    <div class="modal-footer d-flex justify-content-end gap-2">
                        <button class="btn btn-secondary"
                            wire:click="$set('showDeleteModal', false)">
                            Cancel
                        </button>
                        <button class="btn btn-danger"
                            wire:click="deleteConfirmed">
                            Yes, Delete
                        </button>
                    </div>

                </div>
            </div>
        </div>
    @endif

</div>
