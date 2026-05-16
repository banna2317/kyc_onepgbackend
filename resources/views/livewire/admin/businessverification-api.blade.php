<div>
    <div class="container mt-4">

        <h3 class="mb-3">Business Verification</h3>

        <!-- Buttons -->
        <div class="mb-4">
            <button wire:click="setTab('business')"
                class="btn {{ $activeTab === 'business' ? 'btn-primary' : 'btn-outline-primary' }}">
                Business
            </button>
        </div>
        @if (!empty($businessType))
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
        @if ($activeTab === 'business')
            <div class="card p-3">
                <h5 class="mb-3">Business Verification</h5>

                <div class="mb-3">
                    <label class="form-label">Select Business Verification Type</label>
                    <select class="form-select" wire:model="businessType">
                        <option value="">-- Select Option --</option>
                        <option value="CIN Verification">CIN Verification </option>
                        <option value="DIN Verification">DIN Verification</option>
                        <option value="GSTIN Verification">GSTIN Verification</option>


                    </select>
                </div>

                @if (empty($businessType))
                    <div class="alert alert-secondary">
                        👆 Please select Business verification type
                    </div>
                @endif

                @if (!empty($businessType))
                    @if ($businessType === 'CIN Verification')
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Verification ID</th>
                                        <th>Company ID Number</th>
                                        <th>User Name</th>
                                        <th>Status</th>
                                        <th>Fees</th>
                                        <th>Created At</th>
                                        <th>View Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($businessData as $index => $row)
                                        <tr>
                                            <td>{{ $row->verification_id }}</td>
                                            <td>{{ $row->company_id ?? '-' }}</td>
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
                                                    wire:click="viewbusinessDetails({{ $row->id }})">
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
                    @if ($businessType === 'DIN Verification')
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Verification ID</th>
                                        <th>DIN Number</th>
                                        <th>User Name</th>
                                        <th>Status</th>
                                        <th>Fees</th>
                                        <th>Created At</th>
                                        <th>View Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($businessData as $index => $row)
                                        <tr>
                                            <td>{{ $row->verification_id }}</td>
                                            <td>{{ $row->din_number ?? '-' }}</td>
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
                                                    wire:click="viewbusinessDetails({{ $row->id }})">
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


                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"> Business Verification Details</h5>
                            <button type="button" class="btn-close" wire:click="closeModal"></button>
                        </div>
                        @if ($activeTab === 'business' && $businessType === 'CIN Verification')
                            <div class="modal-body">
                                <table class="table table-bordered">
                                    <tr>
                                        <th>User</th>
                                        <td>{{ $selectedRecord->user->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Company ID</th>
                                        <td>{{ $selectedRecord->company_id ?? '-' }}</td>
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
                                @if ($businessType === 'CIN Verification' && $selectedRecord)
                                    <hr>
                                    <h6 class="mb-3">Company Verification Details</h6>
                                    <p><b>Company Name:</b> {{ $selectedRecord->company_name ?? '-' }}</p>

                                    @php
                                        $company = $selectedRecord->details['company_info'] ?? [];
                                    @endphp

                                    <p><b>CIN:</b> {{ $company['cin'] ?? '-' }}</p>
                                    <p><b>ROC Code:</b> {{ $company['roc_code'] ?? '-' }}</p>
                                    <p><b>Registration No:</b> {{ $company['registration_number'] ?? '-' }}</p>
                                    <p><b>Company Category:</b> {{ $company['company_category'] ?? '-' }}</p>
                                    <p><b>Class of Company:</b> {{ $company['class_of_company'] ?? '-' }}</p>
                                    <p><b>Sub Category:</b> {{ $company['company_sub_category'] ?? '-' }}</p>

                                    <p><b>Authorized Capital:</b> {{ $company['authorized_capital'] ?? '-' }}</p>
                                    <p><b>Paid Up Capital:</b> {{ $company['paid_up_capital'] ?? '-' }}</p>
                                    <p><b>Number of Members:</b> {{ $company['number_of_members'] ?? '-' }}</p>

                                    <p><b>Incorporation Date:</b> {{ $company['date_of_incorporation'] ?? '-' }}</p>
                                    <p><b>Registered Address:</b> {{ $company['registered_address'] ?? '-' }}</p>
                                    <p><b>Email:</b> {{ $company['email_id'] ?? '-' }}</p>
                                    <p><b>Company Status:</b> {{ $company['company_status'] ?? '-' }}</p>

                                    <hr>
                                    <h6 class="mb-2">Directors</h6>

                                    @forelse ($selectedRecord->details['directors'] ?? [] as $director)
                                        <div style="border:1px solid #ddd; padding:10px; margin-bottom:10px;">
                                            <p><b>Director Name:</b> {{ $director['director_name'] ?? '-' }}</p>
                                            <p><b>DIN Number:</b> {{ $director['din_number'] ?? '-' }}</p>
                                            <p><b>Start Date:</b> {{ $director['start_date'] ?? '-' }}</p>
                                            <p><b>End Date:</b> {{ $director['end_date'] ?? '-' }}</p>
                                        </div>
                                    @empty
                                        <p>- No directors found -</p>
                                    @endforelse

                                    <hr>

                                    <h6>Verification Meta</h6>
                                    <p><b>Request ID:</b> {{ $selectedRecord->request_id ?? '-' }}</p>
                                    <p><b>Source:</b> {{ $selectedRecord->source ?? '-' }}</p>
                                @endif
                            </div>
                        @endif
                        @if ($activeTab === 'business' && $businessType === 'DIN Verification')
                            <div class="modal-body">
                                <table class="table table-bordered">
                                    <tr>
                                        <th>User</th>
                                        <td>{{ $selectedRecord->user->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>DIN Number</th>
                                        <td>{{ $selectedRecord->din_number ?? '-' }}</td>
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
                                @if ($businessType === 'DIN Verification' && $selectedRecord)
                                    <hr>
                                
                                    <p><b>Full Name:</b> {{ $selectedRecord->full_name ?? '-' }}</p>
                                    <p><b>Father Name:</b> {{ $selectedRecord->father_name ?? '-' }}</p>
                                    <p><b>Date of Birth:</b> {{ $selectedRecord->dob ?? '-' }}</p>
                                    <p><b>Nationality:</b> {{ $selectedRecord->nationality ?? '-' }}</p>
                                    <p><b>Present Address:</b> {{ $selectedRecord->present_address ?? '-' }}</p>
                                    <p><b>Permanent Address:</b> {{ $selectedRecord->permanent_address ?? '-' }}</p>
                                    <p><b>Email:</b> {{ $selectedRecord->email ?? '-' }}</p>
                                    <p><b>PAN Number:</b> {{ $selectedRecord->pan_number ?? '-' }}</p>
                                    <p><b>Companies Associated:</b> {{ $selectedRecord->companies_associated ?? '-' }}</p>

                                    <h6>Verification Meta</h6>
                                    <p><b>Request ID:</b> {{ $selectedRecord->request_id ?? '-' }}</p>
                                    <p><b>Source:</b> {{ $selectedRecord->source ?? '-' }}</p>
                                @endif




                            </div>
                        @endif
                        <div class="modal-footer">
                            <button class="btn btn-secondary" wire:click="closeModal">Close</button>
                        </div>
                    </div>



                </div>
            </div>
        @endif

        @if ($businessData instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="mt-3">
                {{ $businessData->links() }}
            </div>
        @endif

    </div>
</div>
