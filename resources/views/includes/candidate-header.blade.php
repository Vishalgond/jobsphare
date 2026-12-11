<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('assets/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/owl.theme.green.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/responcive.css')}}">
</head>
<body>
    <header class="dash-head">
        <div class="container-fluid dash-nav">
            <div class="row dash-nav">
                <div class="col-xl-2 col-lg-2 p-0 d-flex align-items-center sidebar-toggle">
                    <div>
                        <a class="btn sidebar-btn" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" aria-controls="offcanvasExample">
                            <div class="sidebar-menu"><i class="fa-solid fa-bars"></i></div>
                        </a>
                        <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
                            <div class="offcanvas-header">
                                <h5 class="offcanvas-title ps-4" id="offcanvasExampleLabel">Dashboard</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                            </div>
                            <div>
                                <div class="d-flex align-items-center ps-5 mb-3">
                                    <div class="profile-pic">
                                        <img src="{{asset('assets/images/profile-pic.jpeg')}}" alt="">
                                    </div>
                                    <div class="ms-3">
                                        <h4 class="mb-0">JKV</h4>
                                        <p class="mb-0">Candidate</p>
                                    </div>
                                </div>
                                <ul type="none" class="h-100 hum-burg-icon">
                                    <li class="mb-4 w-100"><a href="#" class="text-decoration-none"><i class="fa-solid fa-house"></i> dashboard</a></li>
                                    <li class="mb-4 w-100"><a href="browse-job.php" class="text-decoration-none"><i class="fa-solid fa-briefcase"></i> Browse Jobs</a></li>
                                    <li class="mb-4 w-100"><a href="#" class="text-decoration-none"><i class="fa-solid fa-file-waveform"></i> My Applecation</a></li>
                                    <li class="mb-4 w-100"><a href="#" class="text-decoration-none"><i class="fa-regular fa-heart"></i> Saved Jobs</a></li>
                                    <li class="mb-4 w-100"><a href="#" class="text-decoration-none"><i class="fa-solid fa-user"></i> My Profile</a></li>
                                    <li class="mb-4 w-100"><a href="#" class="text-decoration-none"><i class="fa-regular fa-file"></i> Resume</a></li>
                                    <li class="mb-4 w-100"><a href="#" class="text-decoration-none"><i class="fa-regular fa-bell"></i> Notifications</a></li>
                                    <li class="mb-4 w-100"><a href="#" class="text-decoration-none"><i class="fa-solid fa-pen-to-square"></i> Chenge Password</a></li>
                                    <li class="mb-4 w-100 logout"><a href="../logout.php" class="text-decoration-none"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="dashboard-logo">
                        <img src="{{asset('assets/images/logo.png')}}" alt="logo">
                    </div>
                </div>
                <div class="col-xl-10 col-lg-10 header-bg d-flex align-items-center justify-content-center">
                    <div class="row w-100 h-100">
                        <div class="col-xl-9 col-lg-9">
                            <h2 class="mb-0">Dashboard</h2>
                            <p class="mb-0">Welcome back, JKV</p>
                        </div>
                        <div class="col-xl-3 col-lg-3 d-flex align-items-center h-100 justify-content-end">
                            <div class="d-flex align-items-center">
                                <div class="profile-pic">
                                    <img src="{{asset('assets/images/profile-pic.jpeg')}}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>