<div class="container mt-4">

    {{-- Success Alert --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Add Button --}}
    <div class="d-flex  mb-3">
        <button class="btn btn-success " wire:click="openModal">
            + Add API Charges
        </button>
    </div>

    {{-- TABLE --}}
    <div class="card">
        <div class="card-body p-0 p-md-3">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Category</th>
                            <th>API Name</th>
                            <th>Charge (₹)</th>
                            <th>Status</th>
                            <th class="text-center" width="140">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($chargesList as $index => $row)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $row->category }}</td>
                                <td>{{ $row->api_name }}</td>
                                <td>₹ {{ number_format($row->charge, 2) }}</td>
                                <td>
                                    <span
                                        class="badge
                                            @if ($row->status === 'active') bg-success
                                            @elseif($row->status === 'coming_soon') bg-warning text-dark
                                            @else bg-secondary @endif">
                                        {{ ucwords(str_replace('_', ' ', $row->status)) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column flex-md-row gap-1 justify-content-center">
                                        <button class="btn btn-sm btn-primary" wire:click="edit({{ $row->id }})">
                                            Edit
                                        </button>
                                        <button class="btn btn-sm btn-danger"
                                            wire:click="confirmDelete({{ $row->id }})">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No API charges found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- DELETE MODAL --}}
    @if ($showDeleteModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered modal-sm modal-fullscreen-sm-down">
                <div class="modal-content">

                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">Confirm Delete</h5>
                        <button type="button" class="btn-close btn-close-white"
                            wire:click="$set('showDeleteModal', false)">
                        </button>
                    </div>

                    <div class="modal-body text-center">
                        <p class="mb-0">
                            ⚠️ Are you sure you want to delete this API charge?
                        </p>
                    </div>

                    <div class="modal-footer justify-content-center">
                        <button class="btn btn-secondary w-100" wire:click="$set('showDeleteModal', false)">
                            Cancel
                        </button>
                        <button class="btn btn-danger w-100" wire:click="deleteConfirmed">
                            Yes, Delete
                        </button>
                    </div>

                </div>
            </div>
        </div>
    @endif

    {{-- ADD / EDIT MODAL --}}
    @if ($showModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-fullscreen-sm-down">
                <div class="modal-content">

                    {{-- Header --}}
                    <div class="modal-header">
                        <h5 class="modal-title">
                            {{ $editId ? 'Edit API Charges' : 'Add API Charges' }}
                        </h5>
                        <button type="button" class="btn-close" wire:click="closeModal"></button>
                    </div>

                    {{-- Body --}}
                    <div class="modal-body px-3 px-md-4">

                        {{-- Category --}}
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

                        {{-- API --}}
                        @if ($verification_category)
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Verification API</label>
                                <select class="form-select" wire:model="kyc_type">
                                    <option value="">-- Select API --</option>

                                    @if ($verification_category === 'KYC Verification')
                                        <option value="Pan">Pan</option>
                                        <option value="Pan Aadhaar Linked Check API">Pan Aadhaar Linked Check API
                                        </option>
                                        <option value="Pan Validation">Pan Validation</option>
                                        <option value="PAN Advance Verification API">PAN Advance Verification API
                                        </option>
                                        <option value="PAN with DOB Verification API">PAN with DOB Verification API
                                        </option>
                                        <option value="DL Verification">Driving Licence Verification</option>

                                        <option value="Aadhaar v2 Generate OTP">Aadhaar v2 Generate OTP</option>
                                        <option value="Aadhaar Validation">Aadhaar Validation</option>
                                        <option value="Voter ID Verification">Voter ID Verification</option>
                                    @elseif($verification_category === 'Banking / Finance Verification')
                                        <option value="Bank Account Verification Penny Drop">
                                            Bank Account Verification Penny Drop
                                        </option>
                                        <option value="Mobile To UPI">Mobile To UPI</option>
                                        <option value="UPI Verification">UPI Verification</option>
                                        <option value="IFSC To Bank Verification">
                                            IFSC To Bank Verification
                                        </option>
                                    @elseif($verification_category === 'Vehicle Verification')
                                        <option value="RC Verification">RC Verification</option>
                                        <option value="RC Verification Special">RC Verification Special</option>
                                    @elseif($verification_category === 'Business Verification')
                                        <option value="GSTIN Verification API">GSTIN Verification API</option>
                                        <option value="DIN Verification">DIN Verification</option>
                                        <option value="Company CIN Verification API">
                                            Company CIN Verification API
                                        </option>
                                    @endif
                                </select>
                                @error('kyc_type')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        @endif

                        {{-- Charges --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Charges (₹)</label>
                            <input type="number" step="0.01" inputmode="decimal" class="form-control"
                                wire:model="charges" placeholder="Enter charges">
                            @error('charges')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select class="form-select" wire:model="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="coming_soon">Coming Soon</option>
                            </select>
                            @error('status')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    {{-- Footer --}}
                    <div class="modal-footer">
                        <button class="btn btn-secondary w-100 w-md-auto" wire:click="closeModal">
                            Cancel
                        </button>
                        <button class="btn btn-primary w-100 w-md-auto" wire:click="save">
                            {{ $editId ? 'Update' : 'Save' }}
                        </button>
                    </div>

                </div>
            </div>
        </div>
    @endif

</div>
