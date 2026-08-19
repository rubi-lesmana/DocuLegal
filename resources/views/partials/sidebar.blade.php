<!-- partial:partials/_sidebar.html -->
<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">

        {{-- Dashboard --}}
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Dashboard</span>
                <i class="mdi mdi-home menu-icon"></i>
            </a>
        </li>

        {{-- management course --}}
        <li class="nav-item  mt-3">
            <span class="menu-title text-secondary">Lessons</span>
            <div class="border-bottom mt-2">
            </div>
        </li>
        {{-- USer COurse --}}
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">My Lesson</span>
                <i class="mdi mdi-book-open-page-variant menu-icon"></i>
            </a>
        </li>

        {{-- Lessons --}}
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Explore Lessons</span>
                <i class="mdi mdi-book-open-variant menu-icon"></i>
            </a>
        </li>
        {{-- Certificate --}}
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Certificates</span>
                <i class="mdi mdi-certificate menu-icon"></i>
            </a>
        </li>

        {{-- Leaderboard --}}
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Leaderboard</span>
                <i class="mdi mdi-chart-bar menu-icon"></i>
            </a>
        </li>

        {{-- management course --}}
        <li class="nav-item  mt-3">
            <span class="menu-title text-secondary">Management Course</span>
            <div class="border-bottom mt-2">
            </div>
        </li>
        {{-- USer COurse --}}
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">User Courses</span>
                <i class="fa fa-graduation-cap menu-icon"></i>
            </a>
        </li>

        {{-- Master Data section --}}
        <li class="nav-item  mt-3">
            <span class="menu-title text-secondary">Master Data</span>
            <div class="border-bottom mt-2">
            </div>
        </li>

        {{-- master lesson --}}
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#Lessons" aria-expanded="false" aria-controls="Lessons">
                <span class="menu-title">Lessons</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-library menu-icon"></i>
            </a>
            <div class="collapse" id="Lessons">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Courses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Module</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Material</a>
                    </li>
                </ul>
            </div>
        </li>

        {{-- master Exam --}}
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#Exam" aria-expanded="false" aria-controls="Exam">
                <span class="menu-title">Exam</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-tooltip-edit menu-icon"></i>
            </a>
            <div class="collapse" id="Exam">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Pre Test</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Assessment</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Post Test</a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="nav-item mt-3">
            <span class="menu-title text-secondary">Configuration</span>
            <div class="border-bottom mt-2">
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#}">
                <span class="menu-title">User Management</span>
                <i class="mdi mdi-account-multiple menu-icon"></i>
            </a>
        </li>
    </ul>
</nav>
