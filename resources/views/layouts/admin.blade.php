<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .sidebar {
            min-height: calc(100vh - 56px);
        }

        .nav-link {
            border-radius: 6px;
        }

        .nav-link.active {
            background-color: #0d6efd;
            color: #fff !important;
        }
    </style>

    @livewireStyles
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">

        <!-- MOBILE + TABLET MENU BUTTON -->
        <button class="btn btn-outline-light d-lg-none"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileSidebar">
            ☰
        </button>

        <span class="navbar-brand ms-2">Admin Panel</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <!-- DESKTOP SIDEBAR (ONLY LARGE SCREEN) -->
        <div class="col-lg-2 bg-light sidebar p-3 d-none d-lg-block">
            <ul class="nav flex-column">
                @php
                    $menu = [
                        ['admin.dashboard', 'Dashboard'],
                        ['admin.users', 'Users'],
                        ['admin.kyc.apis', 'KYC Verification APIs'],
                        ['admin.banking.apis', 'Banking / Finance Verification'],
                        ['admin.vehicle.apis', 'Vehicle Verification'],
                        ['admin.business.apis', 'Business Verification'],
                        ['admin.charges.apis', 'Add API'],
                        ['admin.whitelist.apis', 'IP Whitelist'],
                    ];
                @endphp

                @foreach($menu as [$route, $label])
                    <li class="nav-item mb-1">
                        <a href="{{ route($route) }}"
                           class="nav-link {{ request()->routeIs($route) ? 'active' : '' }}">
                            {{ $label }}
                        </a>
                    </li>
                @endforeach

                <li class="nav-item mt-2">
                    <a href="#" class="nav-link text-danger">Settings</a>
                </li>
            </ul>
        </div>

        <!-- CONTENT -->
        <div class="col-lg-10 p-4">
            {{ $slot }}
        </div>

    </div>
</div>

<!-- MOBILE + TABLET SIDEBAR -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        <ul class="nav flex-column">
            @foreach($menu as [$route, $label])
                <li class="nav-item mb-1">
                    <a href="{{ route($route) }}"
                       class="nav-link {{ request()->routeIs($route) ? 'active' : '' }}">
                        {{ $label }}
                    </a>
                </li>
            @endforeach

            <li class="nav-item mt-2">
                <a href="#" class="nav-link text-danger">Settings</a>
            </li>
        </ul>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

@livewireScripts
</body>
</html>
