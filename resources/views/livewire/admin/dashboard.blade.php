<div class="container-fluid mt-4">

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
        <div>
            <h2 class="mb-1">Admin Dashboard</h2>
            <p class="text-muted mb-0">Welcome {{ auth()->user()->name }}</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">

                <div class="col-12 col-md-3">
                    <label class="form-label">Verification Type</label>
                    <select class="form-select" wire:model="filterType">
                        <option value="">All</option>
                        <option value="KYC">KYC</option>
                        <option value="Banking">Banking</option>
                        <option value="Vehicle">Vehicle</option>
                        <option value="Business">Business</option>
                    </select>
                </div>

                <div class="col-12 col-md-3 position-relative">
                    <label class="form-label">Search</label>
                    <input type="text" class="form-control"
                        wire:model.debounce.500ms="search"
                        placeholder="Name / Mobile / Email">

                    @if ($showDropdown && count($searchUsers))
                        <div class="list-group position-absolute w-100 shadow"
                            style="z-index: 1000; max-height: 220px; overflow-y: auto;">
                            @foreach ($searchUsers as $user)
                                <button type="button"
                                    class="list-group-item list-group-item-action"
                                    wire:click="selectUser('{{ $user->name }}')">
                                    <strong>{{ $user->name }}</strong><br>
                                    <small class="text-muted">
                                        {{ $user->mobile ?? '-' }} | {{ $user->email }}
                                    </small>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label">From Date</label>
                    <input type="date" class="form-control" wire:model="fromDate">
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label">To Date</label>
                    <input type="date" class="form-control" wire:model="toDate">
                </div>

                <div class="col-12 col-md-2">
                    <label class="form-label">Date Range</label>
                    <select class="form-select" wire:model="dateRange">
                        <option value="current_month">Current Month</option>
                        <option value="today">Today</option>
                        <option value="7_days">Last 7 Days</option>
                        <option value="3_weeks">Last 3 Weeks</option>
                        <option value="3_months">Last 3 Months</option>
                        <option value="6_months">Last 6 Months</option>
                        <option value="1_year">Last 1 Year</option>
                        <option value="all">All</option>
                    </select>
                </div>

            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Verification</h6>
                    <h3>{{ $totalVerifications }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card shadow-sm text-success">
                <div class="card-body">
                    <h6>Successful</h6>
                    <h3>{{ $successCount }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card shadow-sm text-danger">
                <div class="card-body">
                    <h6>Failed</h6>
                    <h3>{{ $failedCount }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card shadow-sm text-warning">
                <div class="card-body">
                    <h6>Total Fees</h6>
                    <h3>₹ {{ number_format($totalFees, 2) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card shadow-sm text-success">
                <div class="card-body">
                    <h6>Success Fees</h6>
                    <h3>₹ {{ number_format($successFees, 2) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card shadow-sm text-danger">
                <div class="card-body">
                    <h6>Failed Fees</h6>
                    <h3>₹ {{ number_format($failedFees, 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="card mt-4">
        <div class="card-body">
            <h5 class="card-title">{{ $this->chartTitle }}</h5>
            <div id="verificationLineChart" style="min-height:320px;"></div>
        </div>
    </div>
</div>

<!-- Chart Script -->
<script>
document.addEventListener('livewire:load', function () {

    let options = {
        chart: {
            type: 'line',
            height: window.innerWidth < 768 ? 280 : 350,
            toolbar: { show: false }
        },
        series: [
            { name: 'Total Records', data: @json($chartTotalRecords) },
            { name: 'Total Fees', data: @json($chartTotalFees) }
        ],
        xaxis: {
            categories: @json($chartLabels),
            labels: {
                rotate: window.innerWidth < 768 ? -90 : -45,
                style: { fontSize: '11px' }
            }
        },
        stroke: { curve: 'smooth', width: 3 },
        dataLabels: { enabled: false },
        tooltip: { shared: true },
        colors: ['#0d6efd', '#fd7e14']
    };

    let chart = new ApexCharts(
        document.querySelector("#verificationLineChart"),
        options
    );
    chart.render();

    window.addEventListener('resize', () => chart.resize());

    Livewire.on('updateLineChart', (labels, records, fees) => {
        chart.updateOptions({
            xaxis: { categories: labels }
        });
        chart.updateSeries([
            { name: 'Total Records', data: records },
            { name: 'Total Fees', data: fees }
        ]);
    });
});
</script>
