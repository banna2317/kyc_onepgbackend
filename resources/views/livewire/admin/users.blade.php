<div>
    <h3>Users List</h3>

    {{-- Flash Messages --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tabs --}}
    <div class="d-flex gap-2 mb-3 flex-wrap">
        <button type="button" class="btn {{ $tab === 'all' ? 'btn-primary' : 'btn-outline-primary' }}"
            wire:click="$set('tab', 'all')">
            All Users
            <span class="badge bg-light text-primary ms-1">
                {{ $this->allCount }}
            </span>
        </button>

        <button type="button" class="btn {{ $tab === 'blocked' ? 'btn-danger' : 'btn-outline-danger' }}"
            wire:click="$set('tab', 'blocked')">
            Blocked Users
            <span class="badge bg-light text-danger ms-1">
                {{ $this->blockedCount }}
            </span>
        </button>

        <button type="button" class="btn {{ $tab === 'unverified' ? 'btn-warning' : 'btn-outline-warning' }}"
            wire:click="$set('tab', 'unverified')">
            Unverified Users
            <span class="badge bg-light text-dark ms-1">
                {{ $this->unverifiedCount }}
            </span>
        </button>
    </div>



    {{-- Search --}}
    <div class="mb-3">
        <input type="text" class="form-control" placeholder="Search by name or email..."
            wire:model.debounce.500ms="search">
    </div>

    {{-- Users Table --}}
    <div class="card shadow">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Wallet</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone_number }}</td>
                            <td>{{ $user->wallet }}</td>
                            <td>
                                @if ($user->user_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Blocked</span>
                                @endif
                            </td>
                            <td class="d-flex gap-1">
                                <button wire:click="selectUser({{ $user->id }})" class="btn btn-sm btn-info"
                                    data-bs-toggle="modal" data-bs-target="#userModal">
                                    View
                                </button>

                                <div class="d-flex justify-content-center">
                                    @if (optional($user->details)->is_verified)
                                        <span class="badge bg-success">Verified</span>
                                    @else
                                        <span class="badge bg-danger">Unverified</span>
                                    @endif
                                </div>

                                <button class="btn btn-sm btn-warning"
                                    wire:click="confirm('block', {{ $user->id }})">
                                    {{ $user->user_active ? 'Block' : 'Unblock' }}
                                </button>

                                <button class="btn btn-sm btn-info" wire:click="selectUser({{ $user->id }})"
                                    data-bs-toggle="modal" data-bs-target="#customApiChargesModal">
                                    Custom API Charges
                                </button>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No users found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>

    {{-- User Details Modal --}}
    <div wire:ignore.self class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                @if ($selectedUser)
                    <div class="modal-header">
                        <h5 class="modal-title">User Details - {{ $selectedUser->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-borderless">
                            <tr>
                                <th>ID:</th>
                                <td>{{ $selectedUser->id }}</td>
                            </tr>
                            <tr>
                                <th>Name:</th>
                                <td>{{ $selectedUser->name }}</td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td>{{ $selectedUser->email }}</td>
                            </tr>
                            <tr>
                                <th>Phone:</th>
                                <td>{{ $selectedUser->phone_number }}</td>
                            </tr>
                            <tr>
                                <th>Wallet:</th>
                                <td>{{ $selectedUser->wallet }}</td>
                            </tr>
                            <tr>
                                <th>Active:</th>
                                <td>{{ $selectedUser->user_active ? 'Yes' : 'No' }}</td>
                            </tr>
                            <tr>
                                <th>DOB:</th>
                                <td>{{ optional($selectedUser->details)->dob?->format('d-M-Y') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>PAN Name:</th>
                                <td>{{ optional($selectedUser->details)->pancard_name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>PAN Number:</th>
                                <td>{{ optional($selectedUser->details)->pancard_number ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Aadhaar Name:</th>
                                <td>{{ optional($selectedUser->details)->aadhaar_name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Aadhaar Number:</th>
                                <td>{{ optional($selectedUser->details)->aadhaar_number ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Account Number:</th>
                                <td>{{ optional($selectedUser->details)->account_number ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>IFSC Code:</th>
                                <td>{{ optional($selectedUser->details)->ifsc_code ?? '-' }}</td>
                            </tr>

                            {{-- PAN Image --}}
                            <tr>
                                <th>PAN Card Image:</th>
                                <td>
                                    @if (optional($selectedUser->details)->pancard_image)
                                        <img src="{{ asset('storage/' . $selectedUser->details->pancard_image) }}"
                                            alt="PAN Card" style="max-width:200px; border:1px solid #ddd; padding:5px;">
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>

                            {{-- Aadhaar Front & Back Images --}}
                            <tr>
                                <th>Aadhaar Images:</th>
                                <td class="d-flex gap-2">
                                    @if (optional($selectedUser->details)->aadhaar_front_image)
                                        <img src="{{ asset('storage/' . $selectedUser->details->aadhaar_front_image) }}"
                                            alt="Aadhaar Front"
                                            style="max-width:200px; border:1px solid #ddd; padding:5px;">
                                    @endif
                                    @if (optional($selectedUser->details)->aadhaar_back_image)
                                        <img src="{{ asset('storage/' . $selectedUser->details->aadhaar_back_image) }}"
                                            alt="Aadhaar Back"
                                            style="max-width:200px; border:1px solid #ddd; padding:5px;">
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <th>Created At:</th>
                                <td>{{ $selectedUser->created_at->format('d-M-Y') }}</td>
                            </tr>

                            <tr>
                                <th>Custom API Charges:</th>
                                <td>
                                    @if ($selectedUser->customApiCharges->count())
                                        <table class="table table-sm table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>API Name</th>
                                                    <th>Charge</th>
                                                    <th>API Fees(Default)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($selectedUser->customApiCharges as $charge)
                                                    <tr>
                                                        <td>{{ $charge->verificationApiCharge->api_name ?? '-' }}</td>
                                                        <td>₹ {{ $charge->charge }}</td>
                                                        <td>₹ {{ $charge->verificationApiCharge->charge ?? '-' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>


                        </table>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <div>
                            @if (optional($selectedUser->details)->is_verified)
                                <span class="badge bg-success fs-6">Verified</span>
                            @else
                                <span class="badge bg-warning fs-6">Not Verified</span>
                            @endif
                        </div>

                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Close
                            </button>

                            <button type="button"
                                class="btn {{ optional($selectedUser->details)->is_verified ? 'btn-danger' : 'btn-success' }}"
                                wire:click="confirm('verify', {{ $selectedUser->id }})" data-bs-dismiss="modal">
                                {{ optional($selectedUser->details)->is_verified ? 'Unverify User' : 'Verify User' }}
                            </button>
                        </div>
                    </div>

                @endif
            </div>
        </div>
    </div>

    {{-- Confirmation Modal --}}
    <div wire:ignore.self class="modal fade" id="confirmModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">Confirm Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to
                    @if ($confirmAction === 'verify')
                        verify/unverify
                    @else
                        block/unblock
                    @endif
                    this user?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" wire:click="executeAction"
                        data-bs-dismiss="modal">Yes, Confirm</button>
                </div>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="customApiChargesModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        Custom API Charges
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if (session()->has('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if (session()->has('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if ($selectedUser)
                        <p><strong>User:</strong> {{ $selectedUser->name }}</p>
                        <p><strong>Email:</strong> {{ $selectedUser->email }}</p>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Verification Category</label>
                            <select class="form-select" wire:model="verification_category">
                                <option value="">-- Select Verification Category --</option>
                                <option value="KYC Verification">KYC Verification</option>
                                <option value="Banking / Finance Verification">Banking / Finance Verification</option>
                                <option value="Vehicle Verification">Vehicle Verification</option>
                                <option value="Business Verification">Business Verification</option>
                            </select>
                            @error('verification_category')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        @if (count($verificationApis))
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Verification API</label>
                                <select class="form-select" wire:model="selectedApiId">
                                    <option value="" selected>-- Select Verification API --</option>

                                    @foreach ($verificationApis as $api)
                                        <option value="{{ $api->id }}">
                                            {{ $api->api_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        @if ($selectedApiCharge)
                            <div class="alert alert-info mt-3">
                                <strong>Selected API:</strong> {{ $selectedApiCharge->api_name }} <br>
                                <strong>Default Charge:</strong> ₹ {{ $selectedApiCharge->charge }}
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                  Custom charge must be less than or equal to ₹ {{ $selectedApiCharge->charge }}
                                </label>

                                <input type="number" class="form-control" wire:model.defer="customCharge"
                                    step="0.01" placeholder="Enter custom charge">

                                @error('customCharge')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <button class="btn btn-success" wire:click="saveCustomCharge">
                                Save Custom Charge
                            </button>
                        @endif
                        <hr>
                        @if ($selectedUser->customApiCharges->count())
                            <div class="table-responsive mt-3">
                                <table class="table table-bordered table-sm align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>API Name</th>
                                            <th>Custom Charge (₹)</th>
                                            <th>Default API Fees (₹)</th>
                                            <th>Actions</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($selectedUser->customApiCharges as $index => $charge)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>

                                                <td>{{ $charge->verificationApiCharge->api_name ?? 'N/A' }}</td>

                                                <td>
                                                    @if ($editingChargeId === $charge->id)
                                                        <input type="number" class="form-control form-control-sm"
                                                            wire:model.defer="editChargeAmount" step="0.01">
                                                    @else
                                                        ₹ {{ number_format($charge->charge, 2) }}
                                                    @endif
                                                </td>

                                                <td>
                                                    ₹ {{ number_format($charge->verificationApiCharge->charge, 2) }}
                                                </td>

                                                <td class="d-flex gap-1">
                                                    @if ($editingChargeId === $charge->id)
                                                        <button class="btn btn-success btn-sm"
                                                            wire:click="updateCustomCharge">
                                                            Save
                                                        </button>

                                                        <button class="btn btn-secondary btn-sm"
                                                            wire:click="$set('editingChargeId', null)">
                                                            Cancel
                                                        </button>
                                                    @else
                                                        <button class="btn btn-warning btn-sm"
                                                            wire:click="editCustomCharge({{ $charge->id }})">
                                                            Edit
                                                        </button>

                                                        <button class="btn btn-danger btn-sm"
                                                            onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                                                            wire:click="deleteCustomCharge({{ $charge->id }})">
                                                            Delete
                                                        </button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted mt-2">No custom API charges found.</p>
                        @endif
                    @else
                        <p class="text-muted">Loading...</p>
                    @endif

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>

            </div>
        </div>
    </div>

</div>

{{-- JS for showing confirmation modal --}}
<script>
    window.addEventListener('show-confirm-modal', event => {
        const confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
        confirmModal.show();
    });
</script>
