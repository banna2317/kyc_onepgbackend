<div>
    <div class="container mt-4">

        <h3 class="mb-3">Banking/Finance Verification</h3>
        <!-- Buttons -->
        <div class="mb-4">
            <button wire:click="setTab('banking')"
                class="btn {{ $activeTab === 'banking' ? 'btn-primary' : 'btn-outline-primary' }}">
                Banking
            </button>
        </div>
        @if (!empty($bankingType))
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
        @if ($activeTab === 'banking')
            <div class="card p-3">
                <h5 class="mb-3">Banking Verification</h5>

                <div class="mb-3">
                    <label class="form-label">Select Banking Verification Type</label>
                    <select class="form-select" wire:model="bankingType">
                        <option value="">-- Select Option --</option>
                        <option value="Bank Account Verification Penny Drop">Bank Account Verification Penny Drop
                        </option>
                        <option value="Bank Account Verification">Bank Account Verification </option>
                        <option value="Bank Account Verification Penny Less">Bank Account Verification Penny Less
                        </option>
                        <option value="Mobile To UPI">Mobile To UPI </option>
                        <option value="UPI Verification">UPI Verification</option>
                        <option value="IFSC To Bank Verification">IFSC To Bank Verification</option>


                    </select>
                </div>

                @if (empty($bankingType))
                    <div class="alert alert-secondary">
                        👆 Please select Banking verification type
                    </div>
                @endif

                {{-- TABLE --}}
                @if (!empty($bankingType))
                    @if ($bankingType === 'Bank Account Verification Penny Drop')
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Verification ID</th>
                                        <th>Account Number</th>
                                        <th>IFSC Code</th>
                                        <th>User Name</th>
                                        <th>Status</th>
                                        <th>Fees</th>
                                        <th>Created At</th>
                                        <th>View Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bankingData as $index => $row)
                                        <tr>
                                            <td>{{ $row->verification_id }}</td>
                                            <td>{{ $row->account_number ?? '-' }}</td>
                                            <td>{{ $row->ifsc_code ?? '-' }}</td>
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
                                                    wire:click="viewbankingDetails({{ $row->id }})">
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
                    @if ($bankingType === 'Bank Account Verification')
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Verification ID</th>
                                        <th>Account Number</th>
                                        <th>IFSC Code</th>
                                        <th>User Name</th>
                                        <th>Status</th>
                                        <th>Fees</th>
                                        <th>Created At</th>
                                        <th>View Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bankingData as $index => $row)
                                        <tr>
                                            <td>{{ $row->verification_id }}</td>
                                            <td>{{ $row->account_number ?? '-' }}</td>
                                            <td>{{ $row->ifsc_code ?? '-' }}</td>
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
                                                    wire:click="viewbankingDetails({{ $row->id }})">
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
                    @if ($bankingType === 'Bank Account Verification Penny Less')
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Verification ID</th>
                                        <th>Account Number</th>
                                        <th>IFSC Code</th>
                                        <th>User Name</th>
                                        <th>Status</th>
                                        <th>Fees</th>
                                        <th>Created At</th>
                                        <th>View Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bankingData as $index => $row)
                                        <tr>
                                            <td>{{ $row->verification_id }}</td>
                                            <td>{{ $row->account_number ?? '-' }}</td>
                                            <td>{{ $row->ifsc_code ?? '-' }}</td>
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
                                                    wire:click="viewbankingDetails({{ $row->id }})">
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
                    @if ($bankingType === 'Mobile To UPI')
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Verification ID</th>
                                        <th>Phone Number</th>
                                        <th>UPI ID</th>
                                        <th>User Name</th>
                                        <th>Status</th>
                                        <th>Fees</th>
                                        <th>Created At</th>
                                        <th>View Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bankingData as $index => $row)
                                        <tr>
                                            <td>{{ $row->verification_id }}</td>
                                            <td>{{ $row->phone_number ?? '-' }}</td>
                                            <td>{{ $row->upi_id ?? '-' }}</td>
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
                                                    wire:click="viewbankingDetails({{ $row->id }})">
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
                    @if ($bankingType === 'UPI Verification')
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Verification ID</th>

                                        <th>UPI ID</th>
                                        <th>User Name</th>
                                        <th>Status</th>
                                        <th>Fees</th>
                                        <th>Created At</th>
                                        <th>View Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bankingData as $index => $row)
                                        <tr>
                                            <td>{{ $row->verification_id }}</td>

                                            <td>{{ $row->upi_id ?? '-' }}</td>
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
                                                    wire:click="viewbankingDetails({{ $row->id }})">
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
                    @if ($bankingType === 'IFSC To Bank Verification')
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Verification ID</th>

                                        <th>IFSC</th>
                                        <th>User Name</th>
                                        <th>Status</th>
                                        <th>Fees</th>
                                        <th>Created At</th>
                                        <th>View Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bankingData as $index => $row)
                                        <tr>
                                            <td>{{ $row->verification_id }}</td>

                                            <td>{{ $row->ifsc_code ?? '-' }}</td>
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
                                                    wire:click="viewbankingDetails({{ $row->id }})">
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
                    @if (
                        ($activeTab === 'banking' && $bankingType === 'Bank Account Verification Penny Drop') ||
                            $bankingType === 'Bank Account Verification' ||
                            $bankingType === 'Bank Account Verification Penny Less')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Bank Account Verification Details</h5>
                                <button type="button" class="btn-close" wire:click="closeModal"></button>
                            </div>

                            <div class="modal-body">
                                <table class="table table-bordered">
                                    <tr>
                                        <th>User</th>
                                        <td>{{ $selectedRecord->user->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Account Number:</th>
                                        <td>{{ $selectedRecord->account_number ?? '-' }}</td>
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
                                @if (
                                    $bankingType === 'Bank Account Verification Penny Drop' ||
                                        $bankingType === 'Bank Account Verification' ||
                                        $bankingType === 'Bank Account Verification Penny Less')
                                    <hr>
                                    <h6>Additional Info</h6>


                                    <p><b>Account Number:</b> {{ $selectedRecord->account_number ?? '-' }}</p>
                                    <p><b>IFSC Code:</b> {{ $selectedRecord->ifsc_code ?? '-' }}</p>
                                    <p><b>Full Name:</b> {{ $selectedRecord->full_name ?? '-' }}</p>
                                    <p><b>UPI ID:</b> {{ $selectedRecord->upi_id ?? '-' }}</p>

                                    <p><b>Transaction Ref ID:</b> {{ $selectedRecord->txn_ref_id ?? '-' }}</p>
                                    <p><b>Request ID:</b> {{ $selectedRecord->request_id ?? '-' }}</p>

                                    <p>
                                        <b>Account Exists:</b>
                                        {{ $selectedRecord->account_exists === 1 ? 'No' : 'Yes' }}
                                    </p>
                                    @if ($bankingType === 'Bank Account Verification Penny Drop')
                                        <p><b>IFSC Details:</b> {{ $selectedRecord->ifsc_details ?? '-' }}</p>
                                    @endif
                                    <p><b>Remarks:</b> {{ $selectedRecord->remarks ?? '-' }}</p>
                                    <p><b>Message:</b> {{ $selectedRecord->message ?? '-' }}</p>

                                    <p>
                                        <b>Status:</b>
                                        <span
                                            class="badge bg-{{ $selectedRecord->status === 'success' ? 'success' : 'danger' }}">
                                            {{ ucfirst($selectedRecord->status) }}
                                        </span>
                                    </p>

                                    <p><b>Source:</b> {{ $selectedRecord->source ?? '-' }}</p>
                                    <p><b>Fees:</b> ₹ {{ $selectedRecord->fees ?? '0' }}</p>
                                @endif


                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-secondary" wire:click="closeModal">Close</button>
                            </div>
                        </div>
                    @endif
                    @if ($activeTab === 'banking' && $bankingType === 'Mobile To UPI')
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
                                        <th>Phone Number</th>
                                        <td>{{ $selectedRecord->phone_number ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>UPI ID</th>
                                        <td>{{ $selectedRecord->upi_id ?? '-' }}</td>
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
                                @if ($bankingType === 'Mobile To UPI')
                                    <hr>
                                    <h6>Additional Info</h6>



                                    <p><b>Full Name:</b> {{ $selectedRecord->name ?? '-' }}</p>
                                    <p><b>Payment Service Provider Name:</b> {{ $selectedRecord->psp_name ?? '-' }}</p>


                                    <p><b>Request ID:</b> {{ $selectedRecord->request_id ?? '-' }}</p>




                                    <p><b>Message:</b> {{ $selectedRecord->message ?? '-' }}</p>

                                    <p>
                                        <b>Status:</b>
                                        <span
                                            class="badge bg-{{ $selectedRecord->status === 'success' ? 'success' : 'danger' }}">
                                            {{ ucfirst($selectedRecord->status) }}
                                        </span>
                                    </p>

                                    <p><b>Source:</b> {{ $selectedRecord->source ?? '-' }}</p>
                                    <p><b>Fees:</b> ₹ {{ $selectedRecord->fees ?? '0' }}</p>
                                @endif


                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-secondary" wire:click="closeModal">Close</button>
                            </div>
                        </div>
                    @endif
                    @if ($activeTab === 'banking' && $bankingType === 'UPI Verification')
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
                                        <th>UPI ID</th>
                                        <td>{{ $selectedRecord->upi_id ?? '-' }}</td>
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
                                @if ($bankingType === 'UPI Verification')
                                    <hr>
                                    <h6>Additional Info</h6>



                                    <p><b>Full Name:</b> {{ $selectedRecord->name_at_bank ?? '-' }}</p>
                                    <p>
                                        <b>Account Exists:</b>
                                        {{ $selectedRecord->account_exists === 1 ? 'No' : 'Yes' }}
                                    </p>


                                    <p><b>Request ID:</b> {{ $selectedRecord->request_id ?? '-' }}</p>




                                    <p><b>Message:</b> {{ $selectedRecord->message ?? '-' }}</p>

                                    <p>
                                        <b>Status:</b>
                                        <span
                                            class="badge bg-{{ $selectedRecord->status === 'success' ? 'success' : 'danger' }}">
                                            {{ ucfirst($selectedRecord->status) }}
                                        </span>
                                    </p>

                                    <p><b>Source:</b> {{ $selectedRecord->source ?? '-' }}</p>
                                    <p><b>Fees:</b> ₹ {{ $selectedRecord->fees ?? '0' }}</p>
                                @endif


                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-secondary" wire:click="closeModal">Close</button>
                            </div>
                        </div>
                    @endif
                    @if ($activeTab === 'banking' && $bankingType === 'IFSC To Bank Verification')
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
                                        <th>IFSC</th>
                                        <td>{{ $selectedRecord->ifsc_code ?? '-' }}</td>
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
                                @if ($bankingType === 'IFSC To Bank Verification')
                                    <hr>
                                    <h6>Additional Info</h6>



                                    <p><b>Branch Name:</b> {{ $selectedRecord->branch_name ?? '-' }}</p>

                                    <p><b>Branch Address:</b> {{ $selectedRecord->branch_address ?? '-' }}</p>



                                    <p><b>Request ID:</b> {{ $selectedRecord->request_id ?? '-' }}</p>



                                    <p><b>Source:</b> {{ $selectedRecord->source ?? '-' }}</p>
                                    <p><b>Fees:</b> ₹ {{ $selectedRecord->fees ?? '0' }}</p>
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
        @if ($bankingData instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="mt-3">
                {{ $bankingData->links() }}
            </div>
        @endif
    </div>
</div>
