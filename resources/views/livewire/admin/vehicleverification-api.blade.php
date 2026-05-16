<div>
    <div class="container mt-4">

        <h3 class="mb-3">Vehicle Verification</h3>

        <!-- Buttons -->
        <div class="mb-4">
            <button wire:click="setTab('vehicle')"
                class="btn {{ $activeTab === 'vehicle' ? 'btn-primary' : 'btn-outline-primary' }}">
                Vehicle
            </button>
        </div>
        @if (!empty($vehicleType))
            <div class="card mb-3 p-3">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" class="form-control" placeholder="Search Verification ID"
                            wire:model.debounce.500ms="searchVerificationId">
                    </div>

                    <div class="col-md-2">
                        <select class="form-select" wire:model="statusFilter">
                            <option value="">All Status</option>
                            <option value="success">Success</option>
                            <option value="failed">Failed</option>
                        </select>
                    </div>

                    {{-- <div class="col-md-2">
                        <input type="date" class="form-control" wire:model="dateFrom">
                    </div>

                    <div class="col-md-2">
                        <input type="date" class="form-control" wire:model="dateTo">
                    </div> --}}

                    <div class="row align-items-end">
                        <div class="col-md-2 col-6">
                            <label class="form-label fw-semibold">From Date</label>
                            <input type="date" class="form-control" wire:model="dateFrom">
                        </div>

                        <div class="col-md-2 col-6">
                            <label class="form-label fw-semibold">To Date</label>
                            <input type="date" class="form-control" wire:model="dateTo">
                        </div>
                    </div>



                    <div class="col-md-2">
                        <button class="btn btn-secondary w-100" wire:click="resetFilters">
                            Reset
                        </button>
                    </div>
                </div>
            </div>
        @endif
        @if ($activeTab === 'vehicle')
            <div class="card p-3">
                <h5 class="mb-3">Vehicle Verification</h5>

                <div class="mb-3">
                    <label class="form-label">Select Vehicle Verification Type</label>
                    <select class="form-select" wire:model="vehicleType">
                        <option value="">-- Select Option --</option>
                        <option value="RC Verification">RC Verification </option>
                        <option value="RC Special Verification">RC Special Verification </option>


                    </select>
                </div>

                @if (empty($vehicleType))
                    <div class="alert alert-secondary">
                        👆 Please select Vehicle verification type
                    </div>
                @endif

                @if (!empty($vehicleType))
                    @if ($vehicleType === 'RC Verification' || $vehicleType === 'RC Special Verification')
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Verification ID</th>
                                        <th>RC Number</th>
                                        <th>User Name</th>
                                        <th>Status</th>
                                        <th>Fees</th>
                                        <th>Created At</th>
                                        <th>View Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($vehicleData as $index => $row)
                                        <tr>
                                            <td>{{ $row->verification_id }}</td>
                                            <td>{{ $row->rc_number ?? '-' }}</td>
                                            <td>{{ $row->user->name ?? '-' }}</td>
                                            <td>
                                                <span
                                                    class="badge 
                                                     {{ $row->status === 'success' ? 'bg-success' : 'bg-danger' }}">
                                                    {{ ucfirst($row->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $row->fees ?? '0' }}</td>

                                            <td>{{ $row->created_at->format('d-m-Y') }}</td>
                                            <td>
                                                <button class="btn btn-sm btn-info"
                                                    wire:click="viewvehicleDetails({{ $row->id }})">
                                                    View
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">
                                                No records found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endif
                @endif
            </div>
        @endif

        @if ($showModal && $selectedRecord)
            <div class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,.5)">
                <div class="modal-dialog modal-lg">

                    @if (($activeTab === 'vehicle' && $vehicleType === 'RC Verification') || $vehicleType === 'RC Special Verification')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Bank Account Mobile Number To UPI Verification Details</h5>
                                <button type="button" class="btn-close" wire:click="closeModal"></button>
                            </div>

                            <div class="modal-body">
                                <table class="table table-bordered">
                                    <tr>
                                        <th>User</th>
                                        <td>{{ $selectedRecord->user->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>RC Number</th>
                                        <td>{{ $selectedRecord->rc_number ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Verification ID</th>
                                        <td>{{ $selectedRecord->verification_id ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>


                                            <span
                                                class="badge 
                                                     {{ $selectedRecord->status === 'success' ? 'bg-success' : 'bg-danger' }}">
                                                {{ ucfirst($selectedRecord->status) }}
                                            </span>

                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Fees</th>
                                        <td>{{ $selectedRecord->fees }}</td>
                                    </tr>
                                    <tr>
                                        <th>Message</th>
                                        <td>{{ $selectedRecord->message ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Created At</th>
                                        <td>{{ $selectedRecord->created_at->format('d-m-Y H:i') }}</td>
                                    </tr>
                                </table>

                                {{-- Extra fields only for Generate OTP --}}
                                @if ($vehicleType === 'RC Verification' || ($vehicleType === 'RC Special Verification' && $selectedRecord))
                                    <hr>
                                    <h6>RC Verification Details</h6>


                                    <p><b>Owner Name:</b> {{ $selectedRecord->owner_name ?? '-' }}</p>
                                    <p><b>Father Name:</b> {{ $selectedRecord->father_name ?? '-' }}</p>
                                    <p><b>Mobile Number:</b> {{ $selectedRecord->mobile_number ?? '-' }}</p>

                                    <hr>
                                    <h6>Vehicle Information</h6>

                                    <p><b>Vehicle Category:</b> {{ $selectedRecord->vehicle_category ?? '-' }}</p>
                                    <p><b>Vehicle Model:</b> {{ $selectedRecord->maker_model ?? '-' }}</p>
                                    <p><b>Maker Description:</b> {{ $selectedRecord->maker_description ?? '-' }}</p>
                                    <p><b>Fuel Type:</b> {{ $selectedRecord->fuel_type ?? '-' }}</p>
                                    <p><b>Color:</b> {{ $selectedRecord->color ?? '-' }}</p>

                                    <p><b>Chassis Number:</b> {{ $selectedRecord->vehicle_chasi_number ?? '-' }}</p>
                                    <p><b>Engine Number:</b> {{ $selectedRecord->vehicle_engine_number ?? '-' }}</p>

                                    <hr>
                                    <h6>Registration & Insurance</h6>

                                    <p><b>Registration Date:</b> {{ $selectedRecord->registration_date ?? '-' }}</p>
                                    <p><b>Manufacturing Date:</b> {{ $selectedRecord->manufacturing_date ?? '-' }}</p>
                                    <p><b>Fit Up To:</b> {{ $selectedRecord->fit_up_to ?? '-' }}</p>

                                    <p><b>Insurance Company:</b> {{ $selectedRecord->insurance_company ?? '-' }}</p>
                                    <p><b>Insurance Policy No:</b>
                                        {{ $selectedRecord->insurance_policy_number ?? '-' }}</p>
                                    <p><b>Insurance Valid Up To:</b> {{ $selectedRecord->insurance_upto ?? '-' }}</p>

                                    <hr>
                                    <h6>Permit & Tax</h6>

                                    <p><b>Permit Number:</b> {{ $selectedRecord->permit_number ?? '-' }}</p>
                                    <p><b>Permit Type:</b> {{ $selectedRecord->permit_type ?? '-' }}</p>
                                    <p><b>Permit Valid Upto:</b> {{ $selectedRecord->permit_valid_upto ?? '-' }}</p>

                                    <p><b>Tax Paid Upto:</b> {{ $selectedRecord->tax_paid_upto ?? '-' }}</p>

                                    <hr>
                                    <h6>Verification Status</h6>

                                    <p><b>Request ID:</b> {{ $selectedRecord->request_id ?? '-' }}</p>



                                    <p><b>Source:</b> {{ $selectedRecord->source ?? '-' }}</p>
                                @endif



                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-secondary" wire:click="closeModal">Close</button>
                            </div>
                        </div>
                    @endif


                </div>
            </div>
        @endif

        @if ($vehicleData instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="mt-3">
                {{ $vehicleData->links() }}
            </div>
        @endif

    </div>
</div>
