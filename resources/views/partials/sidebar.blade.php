<!-- partial:partials/_sidebar.html -->
<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">

        {{-- Dashboard --}}
        <li class="nav-item">
            <a class="nav-link" href="{{ route('dashboard.index') }}">
                <span class="menu-title">Dashboard</span>
                <i class="icon-grid menu-icon"></i>
            </a>
        </li>

        {{-- management course --}}
        <li class="nav-item  mt-3">
            <span class="menu-title text-secondary">Data</span>
            <div class="border-bottom mt-2">
            </div>
        </li>

        {{-- Documents --}}
        <li class="nav-item">
            <a class="nav-link" href="{{ route('documents.index') }}">
                <span class="menu-title">Documents</span>
                <i class="mdi mdi-folder menu-icon"></i>
            </a>
        </li>

        {{-- Document Reminders Settings --}}


        {{-- management Document --}}
        <li class="nav-item  mt-3">
            <span class="menu-title text-secondary">Transaction</span>
            <div class="border-bottom mt-2">
            </div>
        </li>
        {{-- User Document --}}

        <li class="nav-item">
            <a class="nav-link" href="{{ route('reminders.index') }}">
                <span class="menu-title">Reminder</span>
                <i class="mdi mdi-clock-alert menu-icon"></i>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('renewals.index') }}">
                <span class="menu-title">Renewal</span>
                <i class="mdi mdi-recycle menu-icon"></i>
            </a>
        </li>

        {{-- Master Data section --}}
        <li class="nav-item  mt-3">
            <span class="menu-title text-secondary">Setting</span>
            <div class="border-bottom mt-2">
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('document-notifications.index') }}">
                <span class="menu-title">Notification</span>
                <i class="mdi mdi-bell-ring menu-icon"></i>
            </a>
        </li>

        {{-- Master Data section --}}
        <li class="nav-item  mt-3">
            <span class="menu-title text-secondary">Master Data</span>
            <div class="border-bottom mt-2">
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('publishers.index') }}">
                <span class="menu-title">Publisher</span>
                <i class="mdi mdi-account-multiple-plus menu-icon"></i>
            </a>
        </li>

        @can('admin')
            <li class="nav-item">
                <a class="nav-link" href="{{ route('employees.index') }}">
                    <span class="menu-title">Employee</span>
                    <i class="mdi mdi-account-box menu-icon"></i>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('departements.index') }}">
                    <span class="menu-title">Departement</span>
                    <i class="mdi mdi-account-key menu-icon"></i>
                </a>
            </li>


            <li class="nav-item mt-3">
                <span class="menu-title text-secondary">Configuration</span>
                <div class="border-bottom mt-2">
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('email-cc.index') }}">
                    <span class="menu-title">Email CC</span>
                    <i class="mdi mdi-email-outline menu-icon"></i>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('users.index') }}">
                    <span class="menu-title">User Management</span>
                    <i class="mdi mdi-account-multiple menu-icon"></i>
                </a>
            </li>
        @endcan
    </ul>
</nav>
