@extends('master.master-layout')
@section('main')
        <!-- hero section start -->
        <section class="hero-section py-5">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5 col-lg-6 col-md-6">
                        <h5>Techsima Job Application Portal</h5>
                        <h1>Build Your Dream Career With Techsima</h1>
                        <p>Discover top job opportunities, apply easily, and kickstart your professional journay.</p>
                        <div class="hero-button">
                            <a href="#" class="hero-link-1 btn">Explore Jobs <i class="fa-solid fa-arrow-right"></i></a>
                            <a href="#" class="hero-link-2 btn btn-outline-success ms-3">Post a Job</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="count-icon-1">
                    <div>
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <div>
                        <h4 class="mb-0">100+</h4>
                        <p class="mb-0">Active Job</p>
                    </div>
                </div>
                <div class="count-icon-2">
                    <div>
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <h4 class="mb-0">500+</h4>
                        <p class="mb-0">Candidates</p>
                    </div>
                </div>
                <div class="count-icon-3">
                    <div>
                        <i class="fa-solid fa-building"></i>
                    </div>
                    <div>
                        <h4 class="mb-0">50+</h4>
                        <p class="mb-0">Companies</p>
                    </div>
                </div>
                <div class="hero-location px-2">
                    <div class="job d-flex">
                        <div class="job-icon px-2 d-flex">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" placeholder="Job title, keywords..">
                        </div>
                        <div class="job-icon px-2 d-flex">
                            <i class="fa-solid fa-location-dot"></i>
                            <input type="text" placeholder="Location">
                        </div>
                        <div class="job-icon px-2 d-flex">
                            <i class="fa-solid fa-briefcase"></i>
                            <select value="" class="border-0 ms-2 w-100">
                                <option value="Job Category">Job Category</option>
                            </select>
                        </div>
                    </div>
                    <div class="job-location-button d-flex justify-content-center align-items-center">
                        <button type="button">Search Jobs</button>
                    </div>
                </div>
        </section>
        <!-- hero section end -->

        <!-- featured section start -->
        <section class="feature-section py-5">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-lg-3 col-md-6 d-flex align-items-center">
                        <div class="feature-icon me-3"><i class="fa-solid fa-briefcase"></i></div>
                        <div>
                            <h3 class="mb-0">Srowes Job</h3>
                            <p class="mb-0">Search from letest openings</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 d-flex align-items-center">
                        <div class="feature-icon me-3"><i class="fa-solid fa-window-restore"></i></div>
                        <div>
                            <h3 class="mb-0">Apply Easily</h3>
                            <p class="mb-0">Quick & simple application</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 d-flex align-items-center">
                        <div class="feature-icon me-3"><i class="fa-solid fa-gift"></i></div>
                        <div>
                            <h3 class="mb-0">Track Status</h3>
                            <p class="mb-0">Real-time updates</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 d-flex align-items-center">
                        <div class="feature-icon me-3"><i class="fa-solid fa-arrow-up-from-water-pump"></i></div>
                        <div>
                            <h4 class="mb-0">Grow Your Career</h4>
                            <p class="mb-0">Find the right opportunity</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- featured section end -->

        <!-- job categories section start -->
        <section class="job-category-section pb-5">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6 d-flex flex-column mb-3">
                        <h3 class="mb-0">Featured Job Categories</h3>
                        <p class="mb-0">Employer job by your area ofexporties</p>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 d-flex align-items-center justify-content-end">
                        <a href="#" class="text-decoration-none">View All Categories <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <div class="col-xl-2 col-lg-2 col-md-3">
                        <div class="jobs-1 shadow">
                            <div><i class="fa-solid fa-code"></i></div>
                            <h3>Software Development</h3>
                            <p>(120 Jobs)</p>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-2 col-md-3">
                        <div class="jobs-2 shadow">
                            <div><i class="fa-solid fa-display"></i></div>
                            <h3>Web Development</h3>
                            <p>(85 Jobs)</p>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-2 col-md-3">
                        <div class="jobs-3 shadow">
                            <div><i class="fa-solid fa-mobile-screen"></i></div>
                            <h3>Mobile Development</h3>
                            <p>(45 Jobs)</p>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-2 col-md-3">
                        <div class="jobs-4 shadow">
                            <div><i class="fa-solid fa-xmark"></i></div>
                            <h3>UI/UX Design</h3>
                            <p>(30 Jobs)</p>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-2 col-md-3">
                        <div class="jobs-5 shadow">
                            <div><i class="fa-solid fa-database"></i></div>
                            <h3>Data & AI</h3>
                            <p>(25 jobs)</p>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-2 col-md-3">
                        <div class="jobs-6 shadow">
                            <div><i class="fa-solid fa-bullhorn"></i></div>
                            <h3>Marketing</h3>
                            <p>(40 Jobs)</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- job categories section snd -->

        <!-- letest job section start -->
        <section class="letest-job pb-5">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6 d-flex flex-column mb-3">
                        <h3 class="mb-0">Featured Job Categories</h3>
                        <p class="mb-0">Employer job by your area ofexporties</p>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 d-flex align-items-center justify-content-end"><a href="#" class="text-decoration-none">View All Job <i class="fa-solid fa-arrow-right"></i></a></div>
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="d-flex justify-content-evenly">
                                    <div class="job-icon-salary salary-1 d-flex justify-content-center align-items-center"><i class="fa-brands fa-react"></i></div>
                                    <div>
                                        <h4 class="mb-0">Frontend Developer</h4>
                                        <p class="mb-0">Techsima Solution Pvt Ltd</p>
                                        <p class="mb-0"><span><i class="fa-solid fa-location-dot"></i> Lucknow <b> . </b> Full Time</span></p>
                                        <h4 class="mb-0">₹4 - 6 LPA </h4>
                                    </div>
                                    <div class="new">New</div>
                                </div>   
                                <div class="d-flex justify-content-end letest-jov-button"><a href="#" class="btn">Apply Now <i class="fa-solid fa-arrow-right"></i></a></div>                             
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="d-flex justify-content-evenly">
                                    <div class="job-icon-salary salary-2 d-flex justify-content-center align-items-center"><i class="fa-brands fa-laravel"></i></div>
                                    <div>
                                        <h4 class="mb-0">PHP Laravel Developer</h4>
                                        <p class="mb-0">Techsima Solution Pvt Ltd</p>
                                        <p class="mb-0"><span><i class="fa-solid fa-location-dot"></i> Remote <b> . </b> Full Time</span></p>
                                        <h4 class="mb-0">₹5 - 8 LPA</h4>
                                    </div>
                                    <div class="new">New</div>
                                </div>
                                <div class="d-flex justify-content-end letest-jov-button"><a href="#" class="btn">Apply Now <i class="fa-solid fa-arrow-right"></i></a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="d-flex justify-content-evenly">
                                    <div class="job-icon-salary salary-3 d-flex justify-content-center align-items-center"><i class="fa-brands fa-html5"></i></div>
                                    <div>
                                        <h4 class="mb-0">UI/UX Designer</h4>
                                        <p class="mb-0">Techsima Solution Pvt Ltd</p>
                                        <p class="mb-0"><span><i class="fa-solid fa-location-dot"></i> Lucknow <b> . </b> Full Time</span></p>
                                        <h4 class="mb-0">₹3 - 5 LPA</h4>
                                    </div>
                                    <div class="new">New</div>
                                </div>
                                <div class="d-flex justify-content-end letest-jov-button"><a href="#" class="btn">Apply Now <i class="fa-solid fa-arrow-right"></i></a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- letest job section end -->
@endsection