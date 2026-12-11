
<!-- admin dashboard sidebar -->
<aside class="adm-sidebar">
    <div class="adm-sidebar-inner">
        <section class="adm-logo-section">
            <div class="container-fluid p-0">
                <div class="row g-0 align-items-center">
                    <div class="col ps-2">
                        <b class="adm-logo"><img src="{{asset('assets/images/logo.png')}}" alt="logo"></b>
                    </div>
                </div>
            </div>
        </section>

        <section class="adm-profile-section">
            <div class="container-fluid p-0">
                <div class="row g-0 align-items-center">
                    <div class="col-auto">
                        <img src="{{asset('assets/images/profile.jpeg')}}" alt="Admin" class="adm-profile-img">
                    </div>
                    <div class="col ps-2">
                        <b class="adm-profile-name">Admin</b>
                        <span class="adm-profile-role">Super Admin</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="adm-menu-section">
            <div class="container-fluid p-0">
                <div class="row g-0">
                    <div class="col-12">
                        <ul class="adm-menu">
                            <li class="active"><a href="{{route('dashboard')}}"><i class="fa-solid fa-table-cells-large"></i> Dashboard</a></li>
                            <li><a href="{{route('post.job')}}"><i class="fa-solid fa-briefcase"></i> Manage Jobs</a></li>
                            <li><a href="applications.php"><i class="fa-regular fa-file-lines"></i> Applications</a></li>
                            <li><a href="{{route('candidate')}}"><i class="fa-solid fa-users"></i> Candidates</a></li>
                            <li><a href="reports.php"><i class="fa-solid fa-chart-simple"></i> Reports & Analytics</a></li>
                            <li><a href="settings.php"><i class="fa-solid fa-gear"></i> Settings</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="adm-logout-section">
            <div class="container-fluid p-0">
                <div class="row g-0">
                    <div class="col-12">
                        <a href="../logout.php" class="adm-logout"><i class="fa-solid fa-plus"></i> Logout</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</aside>