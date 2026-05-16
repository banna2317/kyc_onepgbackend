<div>
    <div class="container mt-4">

        <h3 class="mb-3">KYC Verification</h3>

        <!-- Buttons -->
     <div class="d-flex flex-wrap gap-2 mb-4">
    <button wire:click="setTab('aadhaar')"
        class="btn {{ $activeTab === 'aadhaar' ? 'btn-primary' : 'btn-outline-primary' }} flex-fill">
        Aadhaar Card
    </button>

    <button wire:click="setTab('pan')"
        class="btn {{ $activeTab === 'pan' ? 'btn-primary' : 'btn-outline-primary' }} flex-fill">
        PAN Card
    </button>

    <button wire:click="setTab('voterid')"
        class="btn {{ $activeTab === 'voterid' ? 'btn-primary' : 'btn-outline-primary' }} flex-fill">
        Voter ID
    </button>

    <button wire:click="setTab('licenseid')"
        class="btn {{ $activeTab === 'licenseid' ? 'btn-primary' : 'btn-outline-primary' }} flex-fill">
        Driving License
    </button>
</div>

        @if (!empty($aadhaarType) || !empty($panType) || !empty($voteridType) || !empty($licenseType))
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

                    <div class="col-md-2">
                        <input type="date" class="form-control" wire:model="dateFrom">
                    </div>

                    <div class="col-md-2">
                        <input type="date" class="form-control" wire:model="dateTo">
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-secondary w-100" wire:click="resetFilters">
                            Reset
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Aadhaar Card Section -->
        @if ($activeTab === 'aadhaar')
            <div class="card p-3">
                <h5 class="mb-3">Aadhaar Card Verification</h5>

                <div class="mb-3">
                    <label class="form-label">Select Aadhaar Verification Type</label>
                    <select class="form-select" wire:model="aadhaarType">
                        <option value="">-- Select Option --</option>
                        <option value="Aadhaar v2 Generate OTP">Aadhaar v2 Generate OTP</option>
                        <option value="Aadhaar Validation">Aadhaar Validation</option>
                    </select>
                </div>

                @if (empty($aadhaarType))
                    <div class="alert alert-secondary">
                        👆 Please select Aadhaar verification type
                    </div>
                @endif

                {{-- TABLE --}}
                @if (!empty($aadhaarType))
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Verification ID</th>
                                    <th>Aadhaar No</th>
                                    <th>User Name</th>
                                    <th>Status</th>
                                    <th>Fees</th>
                                    <th>Created At</th>
                                    <th>View Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($aadhaarData as $index => $row)
                                    <tr>
                                        <td>{{ $row->verification_id }}</td>
                                        <td>{{ $row->aadhaar_number ?? '-' }}</td>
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
                                                wire:click="viewAadhaarDetails({{ $row->id }})">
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
            </div>
        @endif


        <!-- PAN Card Section -->
        @if ($activeTab === 'pan')
            <div class="card p-3">
                <h5>PAN Card Verification</h5>

                <div class="mb-3">
                    <label class="form-label">Select Pan Verification Type</label>
                    <select class="form-select" wire:model="panType">
                        <option value="">-- Select Option --</option>
                        <option value="Pan">Pan Lite</option>
                        <option value="Pan Aadhaar Linked Check API">Pan Aadhaar Linked</option>
                        <option value="Pan Validation">Pan Validation</option>
                        <option value="PAN with DOB Verification API">PAN with DOB Verification</option>
                    </select>
                </div>

                @if (empty($panType))
                    <div class="alert alert-secondary">
                        👆 Please select Pancard verification type
                    </div>
                @endif

                @if (!empty($panType))
                    <div class="table-responsive mt-3">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Verification ID</th>
                                    <th>PAN No</th>
                                    <th>User</th>
                                    <th>Status</th>
                                    <th>Fees</th>
                                    <th>Created At</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($panData as $row)
                                    <tr>
                                        <td>{{ $row->verification_id ?? '-' }}</td>
                                        <td>{{ $row->pancard_number ?? '-' }}</td>
                                        <td>{{ $row->user->name ?? '-' }}</td>
                                        <td>
                                            <span
                                                class="badge 
                                                     {{ $row->status === 'success' ? 'bg-success' : 'bg-danger' }}">
                                                {{ ucfirst($row->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $row->fees ?? 0 }}</td>
                                        <td>{{ $row->created_at->format('d-m-Y') }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-info"
                                                wire:click="viewPanDetails({{ $row->id }})">
                                                View
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            No PAN records found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif


            </div>
        @endif

        <!-- PAN Card Section -->


        @if ($activeTab === 'licenseid')
            <div class="card p-3">
                <h5>License Card Verification</h5>

                <div class="mb-3">
                    <label class="form-label">Select License Verification Type</label>
                    <select class="form-select" wire:model="licenseType">
                        <option value="">-- Select Option --</option>
                        <option value="DL Verification">DL Verification</option>

                    </select>
                </div>

                @if (empty($licenseType))
                    <div class="alert alert-secondary">
                        👆 Please select License verification type
                    </div>
                @endif

                @if (!empty($licenseType))
                    <div class="table-responsive mt-3">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Verification ID</th>
                                    <th>License No</th>
                                    <th>User</th>
                                    <th>Status</th>
                                    <th>Fees</th>
                                    <th>Created At</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($licenseData as $row)
                                    <tr>
                                        <td>{{ $row->verification_id ?? '-' }}</td>
                                        <td>{{ $row->license_number ?? '-' }}</td>
                                        <td>{{ $row->user->name ?? '-' }}</td>
                                        <td>
                                            <span
                                                class="badge 
                                                     {{ $row->status === 'success' ? 'bg-success' : 'bg-danger' }}">
                                                {{ ucfirst($row->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $row->fees ?? 0 }}</td>
                                        <td>{{ $row->created_at->format('d-m-Y') }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-info"
                                                wire:click="viewLicenseDetails({{ $row->id }})">
                                                View
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            No PAN records found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif


            </div>
        @endif

        @if ($activeTab === 'voterid')
            <div class="card p-3">
                <h5> Voter ID Card Verification</h5>

                <div class="mb-3">
                    <label class="form-label">Select Voter ID Verification Type</label>
                    <select class="form-select" wire:model="voteridType">
                        <option value="">-- Select Option --</option>
                        <option value="Voter ID Verification">Voter ID Verification</option>

                    </select>
                </div>

                @if (empty($voteridType))
                    <div class="alert alert-secondary">
                        👆 Please select Voter ID verification type
                    </div>
                @endif

                @if (!empty($voteridType))
                    <div class="table-responsive mt-3">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Verification ID</th>
                                    <th>Voter ID</th>
                                    <th>User</th>
                                    <th>Status</th>
                                    <th>Fees</th>
                                    <th>Created At</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($voteridData as $row)
                                    <tr>
                                        <td>{{ $row->verification_id ?? '-' }}</td>
                                        <td>{{ $row->voter_id ?? '-' }}</td>
                                        <td>{{ $row->user->name ?? '-' }}</td>
                                        <td>
                                            <span
                                                class="badge 
                                                     {{ $row->status === 'success' ? 'bg-success' : 'bg-danger' }}">
                                                {{ ucfirst($row->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $row->fees ?? 0 }}</td>
                                        <td>{{ $row->created_at->format('d-m-Y') }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-info"
                                                wire:click="viewVoterIdDetails({{ $row->id }})">
                                                View
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            No PAN records found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif


            </div>
        @endif

        @if ($showModal && $selectedRecord)
            <div class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,.5)">
                <div class="modal-dialog modal-lg">
                    @if ($activeTab === 'aadhaar')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Aadhaar Verification Details</h5>
                                <button type="button" class="btn-close" wire:click="closeModal"></button>
                            </div>

                            <div class="modal-body">
                                <table class="table table-bordered">
                                    <tr>
                                        <th>User</th>
                                        <td>{{ $selectedRecord->user->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Aadhaar Number</th>
                                        <td>{{ $selectedRecord->aadhaar_number ?? '-' }}</td>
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
                                @if ($aadhaarType === 'Aadhaar v2 Generate OTP')
                                    <hr>
                                    <h6>Additional Info</h6>
                                    <p><b>Full Name:</b> {{ $selectedRecord->full_name }}</p>
                                    <p><b>DOB:</b> {{ $selectedRecord->dob }}</p>
                                    <p><b>Gender:</b> {{ $selectedRecord->gender }}</p>
                                @endif
                                @if ($aadhaarType === 'Aadhaar Validation')
                                    <hr>
                                    <h6>Additional Info</h6>
                                    <p><b>Gender:</b> {{ $selectedRecord->gender ?? '-' }}</p>
                                    <p><b>Age Range:</b> {{ $selectedRecord->age_range ?? '-' }}</p>
                                    <p><b>State:</b> {{ $selectedRecord->state ?? '-' }}</p>
                                    <p><b>Masked Mobile:</b> {{ $selectedRecord->masked_mobile_number ?? '-' }}</p>
                                    <p><b>Aadhaar Status Code:</b> {{ $selectedRecord->aadhaar_status_code ?? '-' }}
                                    </p>
                                    <p><b>Request ID:</b> {{ $selectedRecord->request_id ?? '-' }}</p>
                                    <p><b>Source:</b> {{ $selectedRecord->source ?? '-' }}</p>
                                @endif
                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-secondary" wire:click="closeModal">Close</button>
                            </div>
                        </div>
                    @endif
                    @if ($activeTab === 'pan')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">PAN Verification Details</h5>
                                <button type="button" class="btn-close" wire:click="closeModal"></button>
                            </div>

                            <div class="modal-body">
                                <table class="table table-bordered">
                                    <tr>
                                        <th>User</th>
                                        <td>{{ $selectedRecord->user->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Pancard Number</th>
                                        <td>{{ $selectedRecord->pancard_number ?? '-' }}</td>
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
                                @if ($panType === 'Pan')
                                    <hr>
                                    <h6>Additional Info</h6>
                                    <p><b>Full Name:</b> {{ $selectedRecord->full_name }}</p>
                                    <p><b>Category:</b> {{ $selectedRecord->category }}</p>
                                    <p><b>Request ID:</b> {{ $selectedRecord->request_id ?? '-' }}</p>
                                @endif
                                @if ($panType === 'Pan Aadhaar Linked Check API')
                                    <hr>
                                    <h6>Additional Info</h6>


                                    <p><b>Aadhaar Number:</b> {{ $selectedRecord->aadhaar_number ?? '-' }}</p>
                                    <p>
                                        <b>Is Linked:</b>
                                        <span
                                            class="badge {{ $selectedRecord->is_linked ? 'bg-success' : 'bg-danger' }}">
                                            {{ $selectedRecord->is_linked ? 'True' : 'False' }}
                                        </span>
                                    </p>
                                    <p><b>Request ID:</b> {{ $selectedRecord->request_id ?? '-' }}</p>
                                    <p><b>Source:</b> {{ $selectedRecord->source ?? '-' }}</p>
                                @endif
                                @if ($panType === 'Pan Validation')
                                    <hr>
                                    <h6>Additional Info</h6>
                                    <p>
                                        <b>Is Valid:</b>
                                        <span
                                            class="badge {{ $selectedRecord->is_valid ? 'bg-success' : 'bg-danger' }}">
                                            {{ $selectedRecord->is_valid ? 'True' : 'False' }}
                                        </span>
                                    </p>
                                    <p><b>Request ID:</b> {{ $selectedRecord->request_id ?? '-' }}</p>
                                    <p><b>Source:</b> {{ $selectedRecord->source ?? '-' }}</p>
                                @endif
                                @if ($panType === 'PAN with DOB Verification API')
                                    <hr>
                                    <h6>Additional Info</h6>

                                    <p><b>Full Name:</b> {{ $selectedRecord->full_name ?? '-' }}</p>
                                    <p><b>Category:</b> {{ $selectedRecord->category ?? '-' }}</p>
                                    <p><b>DOB:</b> {{ $selectedRecord->dob ?? '-' }}</p>
                                    <p><b>Gender:</b> {{ $selectedRecord->gender ?? '-' }}</p>
                                    <p><b>Request ID:</b> {{ $selectedRecord->request_id ?? '-' }}</p>
                                    <p><b>Source:</b> {{ $selectedRecord->source ?? '-' }}</p>
                                @endif
                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-secondary" wire:click="closeModal">Close</button>
                            </div>
                        </div>
                    @endif
                    @if ($activeTab === 'voterid' && $selectedRecord)
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Voter ID Verification Details</h5>
                                <button type="button" class="btn-close" wire:click="closeModal"></button>
                            </div>

                            <div class="modal-body">

                                {{-- BASIC INFO --}}
                                <h6 class="text-primary">Basic Information</h6>
                                <table class="table table-bordered table-sm">
                                    <tr>
                                        <th>User</th>
                                        <td>{{ $selectedRecord->user->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Voter ID</th>
                                        <td>{{ $selectedRecord->voter_id ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Verification ID</th>
                                        <td>{{ $selectedRecord->verification_id ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            <span
                                                class="badge {{ $selectedRecord->status === 'success' ? 'bg-success' : 'bg-danger' }}">
                                                {{ ucfirst($selectedRecord->status ?? '-') }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Fees</th>
                                        <td>{{ $selectedRecord->fees ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Message</th>
                                        <td>{{ $selectedRecord->message ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Source</th>
                                        <td>{{ $selectedRecord->source ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Request ID</th>
                                        <td>{{ $selectedRecord->request_id ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Created At</th>
                                        <td>{{ optional($selectedRecord->created_at)->format('d-m-Y H:i') }}</td>
                                    </tr>
                                </table>

                                {{-- PERSONAL DETAILS --}}
                                <h6 class="text-primary mt-3">Personal Details</h6>
                                <table class="table table-bordered table-sm">
                                    <tr>
                                        <th>Name</th>
                                        <td>{{ $selectedRecord->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Relation</th>
                                        <td>{{ $selectedRecord->relation_type ?? '' }}
                                            {{ $selectedRecord->relation_name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>DOB</th>
                                        <td>{{ $selectedRecord->dob ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Age</th>
                                        <td>{{ $selectedRecord->age ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Gender</th>
                                        <td>{{ ucfirst($selectedRecord->gender ?? '-') }}</td>
                                    </tr>
                                </table>

                                {{-- ADDRESS DETAILS --}}
                                <h6 class="text-primary mt-3">Address Details</h6>
                                <table class="table table-bordered table-sm">
                                    <tr>
                                        <th>House No</th>
                                        <td>{{ $selectedRecord->house_no ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Area</th>
                                        <td>{{ $selectedRecord->area ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>District</th>
                                        <td>{{ $selectedRecord->district ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>State</th>
                                        <td>{{ $selectedRecord->state ?? '-' }}</td>
                                    </tr>
                                </table>

                                {{-- CONSTITUENCY DETAILS --}}
                                <h6 class="text-primary mt-3">Constituency Details</h6>
                                <table class="table table-bordered table-sm">
                                    <tr>
                                        <th>Assembly Constituency</th>
                                        <td>{{ $selectedRecord->assembly_constituency ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Assembly No</th>
                                        <td>{{ $selectedRecord->assembly_constituency_number ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Parliamentary Constituency</th>
                                        <td>{{ $selectedRecord->parliamentary_constituency ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Polling Station</th>
                                        <td>{{ $selectedRecord->polling_station ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Part Number</th>
                                        <td>{{ $selectedRecord->part_number ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Part Name</th>
                                        <td>{{ $selectedRecord->part_name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Section No</th>
                                        <td>{{ $selectedRecord->section_no ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>SL No In Part</th>
                                        <td>{{ $selectedRecord->slno_inpart ?? '-' }}</td>
                                    </tr>
                                </table>

                                {{-- OTHER DETAILS --}}
                                <h6 class="text-primary mt-3">Other Details</h6>
                                <table class="table table-bordered table-sm">
                                    <tr>
                                        <th>VID</th>
                                        <td>{{ $selectedRecord->vid ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>ST Code</th>
                                        <td>{{ $selectedRecord->st_code ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>PS Lat Long</th>
                                        <td>{{ $selectedRecord->ps_lat_long ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Multiple</th>
                                        <td>{{ $selectedRecord->multiple ? 'Yes' : 'No' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Last Update</th>
                                        <td>{{ $selectedRecord->last_update ?? '-' }}</td>
                                    </tr>
                                </table>

                                {{-- ADDITIONAL CHECK --}}
                                @if (!empty($selectedRecord->additional_check))
                                    <h6 class="text-primary mt-3">Additional Check</h6>
                                    <pre class="bg-light p-2 rounded">
                                              {{ json_encode($selectedRecord->additional_check, JSON_PRETTY_PRINT) }}
                                    </pre>
                                @endif

                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-secondary" wire:click="closeModal">Close</button>
                            </div>
                        </div>
                    @endif
                    @if ($activeTab === 'licenseid')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">PAN Verification Details</h5>
                                <button type="button" class="btn-close" wire:click="closeModal"></button>
                            </div>

                            <div class="modal-body">
                                <table class="table table-bordered">
                                    <tr>
                                        <th>User</th>
                                        <td>{{ $selectedRecord->user->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>License Number</th>
                                        <td>{{ $selectedRecord->license_number ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Date of Birth</th>
                                        <td>{{ $selectedRecord->dob ? \Carbon\Carbon::parse($selectedRecord->dob)->format('d-m-Y') : '-' }}
                                        </td>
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
                                @if ($licenseType === 'DL Verification')
                                    <hr>
                                    <h6>Additional Info</h6>
                                    <p><b>Full Name:</b> {{ $selectedRecord->name ?? '-' }}</p>
                                    <p><b>Gender:</b> {{ $selectedRecord->gender ?? '-' }}</p>
                                    <p><b>Father / Husband Name:</b>
                                        {{ $selectedRecord->father_or_husband_name ?? '-' }}</p>

                                    <p><b>State:</b> {{ $selectedRecord->state ?? '-' }}</p>
                                    <p><b>Citizenship:</b> {{ $selectedRecord->citizenship ?? '-' }}</p>
                                    <p><b>Blood Group:</b> {{ $selectedRecord->blood_group ?? '-' }}</p>

                                    <p><b>Permanent Address:</b> {{ $selectedRecord->permanent_address ?? '-' }}</p>
                                    <p><b>Permanent Zip:</b> {{ $selectedRecord->permanent_zip ?? '-' }}</p>

                                    <p><b>Temporary Address:</b> {{ $selectedRecord->temporary_address ?? '-' }}</p>
                                    <p><b>Temporary Zip:</b> {{ $selectedRecord->temporary_zip ?? '-' }}</p>
                                    <p><b>Date of Issue (DOI):</b>
                                        {{ $selectedRecord->doi ? \Carbon\Carbon::parse($selectedRecord->doi)->format('d-m-Y') : '-' }}
                                    </p>

                                    <p><b>Request ID:</b> {{ $selectedRecord->request_id ?? '-' }}</p>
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
        @if ($aadhaarData instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="mt-3">
                {{ $aadhaarData->links() }}
            </div>
        @endif

        @if ($panData instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="mt-3">
                {{ $panData->links() }}
            </div>
        @endif

        @if ($voteridData instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="mt-3">
                {{ $voteridData->links() }}
            </div>
        @endif

    </div>

</div>
