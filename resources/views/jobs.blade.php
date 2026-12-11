@extends('master.master-layout')
@section('main')
    <!-- job section start -->
<section class="job-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-xl-5 col-lg-4 col-md-6 pe-5">
                <div class="mb-2 find-dream-job px-3">Find Your Dream Job</div>
                <h1>Explore Letest <span>Jobs</span></h1>
                <p><b>Discover exciting career opportunities with top companies and take the next step in your frofessional journey</b></p>
            </div>
        </div>
    </div>
    <div class="hero-locatin px-2">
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
<!-- job section end -->

<!-- filter section start -->
<section class="filter-section">
    <div class="container mt-3">
        <div class="row">
            <div class="col-xl-2 col-lg-2 col-md-4 p-0 filter-check-box bg-white">
                <div class="reset p-2 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="fa-solid fa-filter"></i> Filter Jobs</h6>
                    <span><i class="fa-solid fa-arrows-rotate"></i> Reset All</span>
                </div>
                <div class="p-2">
                    <div class="check-box">
                        <div><i class="fa-solid fa-filter"></i> <strong>Job Type</strong></div>
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                           <label class="form-check-label" for="checkDefault">
                                Full Time (86)
                           </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="checkChecked">
                            <label class="form-check-label" for="checkChecked">
                                Part Time (12)
                            </label>
                        </div>
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                           <label class="form-check-label" for="checkDefault">
                                Intership (8)
                           </label>
                        </div>
                        <div class="form-check pb-2">
                            <input class="form-check-input" type="checkbox" value="" id="checkChecked">
                            <label class="form-check-label" for="checkChecked">
                                Freelance (6)
                            </label>
                        </div>
                    </div>
                    <div class="check-box pt-2">
                        <div><i class="fa-solid fa-location-dot"></i> <strong> Experience Level</strong></div>
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                           <label class="form-check-label" for="checkDefault">
                                Fresher (42)
                           </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="checkChecked">
                            <label class="form-check-label" for="checkChecked">
                                1 - 2 Years (38) 
                            </label>
                        </div>
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                           <label class="form-check-label" for="checkDefault">
                                3 - 5 Years (20)
                           </label>
                        </div>
                        <div class="form-check pb-2">
                            <input class="form-check-input" type="checkbox" value="" id="checkChecked">
                            <label class="form-check-label" for="checkChecked">
                                5+ Years (12)
                            </label>
                        </div>
                    </div>
                    <div class="pt-2">
                        <div><i class="fa-solid fa-location-dot"></i><strong> Location</strong></div>
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                           <label class="form-check-label" for="checkDefault">
                                Lucknow (48)
                           </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="checkChecked">
                            <label class="form-check-label" for="checkChecked">
                                Noida (24)
                            </label>
                        </div>
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                           <label class="form-check-label" for="checkDefault">
                                Delhi (18)
                           </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="checkChecked">
                            <label class="form-check-label" for="checkChecked">
                                Bangalore (14)
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="checkChecked">
                            <label class="form-check-label" for="checkChecked">
                                <a href="#">View More<i class="fa-solid fa-angle-down"></i></a>
                            </label>
                        </div>
                    </div>
                    <div class="apply-filter p-1 mt-2 d-flex justify-content-center align-items-center"><i class="fa-solid fa-filter"></i> Apply Filters</div>
                </div>
            </div>
            <div class="col-xl-10  col-lg-10 col-md-8">
                <div class="showing-job d-flex justify-content-between align-items-center">
                    <span>Showing 1 - 10 of 120 jobs</span>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Stor By: </span>
                        <div class="newwest-first ms-2 px-2 py-1">Newest First <i class="fa-solid fa-angle-down"></i></div>
                    </div>
                </div>
                <div class="row g-2 mt-1">
                    <div class="company-filterd-logo col-xl-12 col-lg-12 col-md-12">
                        <div class="p-2 d-flex">
                            <div class="company-logo">
                                <img src="assets/images/filter-logo4.png" alt="logo">
                            </div>
                            <div class="company-content">
                                <div>
                                    <h6>Frontend Developer</h6>
                                    <div class="content-box">
                                        <i class="fa-solid fa-building"></i> Tata Consultancy Services | <i class="fa-solid fa-location-dot"></i>
                                        Lucknow, UP | <i class="fa-solid fa-briefcase"></i> Full Time | <i class="fa-solid fa-plus"></i> 0 - 2 Years
                                    </div>
                                    <p>We are looking for a passionate Frontend Developer to join our dynamic team..</p>
                                </div>
                                <div class="company-featured"><i class="fa-solid fa-bolt"></i> Featured</div>
                            </div>
                            <div class="apply-button">
                                <a href="#" class="companu-aplly-btn">Appy Now <i class="fa-solid fa-arrow-right"></i></a>
                                <p class="mb-0"><i class="fa-regular fa-bookmark"></i> Save Job</p>
                            </div>
                        </div>
                    </div>
                    <div class="company-filterd-logo col-xl-12 col-lg-12 col-md-12">
                        <div class="p-2 d-flex">
                            <div class="company-logo">
                                <img src="assets/images/filter-logo2.png" alt="logo">
                            </div>
                            <div class="company-content">
                                <div>
                                    <h6>Frontend Developer</h6>
                                    <div class="content-box">
                                        <i class="fa-solid fa-building"></i> Tata Consultancy Services | <i class="fa-solid fa-location-dot"></i>
                                        Lucknow, UP | <i class="fa-solid fa-briefcase"></i> Full Time | <i class="fa-solid fa-plus"></i> 0 - 2 Years
                                    </div>
                                    <p>We are looking for a passionate Frontend Developer to join our dynamic team..</p>
                                </div>
                                <div class="company-featured"><i class="fa-solid fa-star"></i> New</div>
                            </div>
                            <div class="apply-button">
                                <a href="#" class="companu-aplly-btn">Appy Now <i class="fa-solid fa-arrow-right"></i></a>
                                <p class="mb-0"><i class="fa-regular fa-bookmark"></i> Save Job</p>
                            </div>
                        </div>
                    </div>
                    <div class="company-filterd-logo col-xl-12 col-lg-12 col-md-12">
                        <div class="p-2 d-flex">
                            <div class="company-logo">
                                <img src="assets/images/filter-logo1.png" alt="logo">
                            </div>
                            <div class="company-content">
                                <div>
                                    <h6>Frontend Developer</h6>
                                    <div class="content-box">
                                        <i class="fa-solid fa-building"></i> Tata Consultancy Services | <i class="fa-solid fa-location-dot"></i>
                                        Lucknow, UP | <i class="fa-solid fa-briefcase"></i> Full Time | <i class="fa-solid fa-plus"></i> 0 - 2 Years
                                    </div>
                                    <p>We are looking for a passionate Frontend Developer to join our dynamic team..</p>
                                </div>
                                <div class="popular"><i class="fa-solid fa-fire-flame-curved"></i> Popular</div>
                            </div>
                            <div class="apply-button">
                                <a href="#" class="companu-aplly-btn">Appy Now <i class="fa-solid fa-arrow-right"></i></a>
                                <p class="mb-0"><i class="fa-regular fa-bookmark"></i> Save Job</p>
                            </div>
                        </div>
                    </div>
                    <div class="company-filterd-logo col-xl-12  col-lg-12 col-md-12">
                        <div class="p-2 d-flex">
                            <div class="company-logo">
                                <img src="assets/images/filter-logo3.png" alt="logo">
                            </div>
                            <div class="company-content">
                                <div>
                                    <h6>Frontend Developer</h6>
                                    <div class="content-box">
                                        <i class="fa-solid fa-building"></i> Tata Consultancy Services | <i class="fa-solid fa-location-dot"></i>
                                        Lucknow, UP | <i class="fa-solid fa-briefcase"></i> Full Time | <i class="fa-solid fa-plus"></i> 0 - 2 Years
                                    </div>
                                    <p>We are looking for a passionate Frontend Developer to join our dynamic team..</p>
                                </div>
                                <div class="company-featured"><i class="fa-solid fa-bolt"></i> Featured</div>
                            </div>
                            <div class="apply-button">
                                <a href="#" class="companu-aplly-btn">Appy Now <i class="fa-solid fa-arrow-right"></i></a>
                                <p class="mb-0"><i class="fa-regular fa-bookmark"></i> Save Job</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- filter section end -->

@endsection