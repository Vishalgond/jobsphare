@extends('master.master-layout')
@section('main')
    <div class="company-banner">
  <div class="container-fluid">
    <div class="row align-items-center">
      <div class="col-md-7">
        <p class="banner-link text-muted small"><i class="fa-solid fa-house text-teal"></i> Home >Companies</p>
        <h2 class="banner-head">Companies on Techsima</h2>
        <p class="banner-sub">Explore top companies hiring on Techsima. Discover great<br>workplaces and apply for exciting opportunities.</p>

        <div class="row mt-3">
          <div class="col-md-4">
            <div class="stat-box">
             <i class="fa-brands fa-simplybuilt"></i>
              <div><b>50+</b><br><span>Hiring Companies</span></div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="stat-box">
              <i class="fa-solid fa-briefcase"></i>
              <div><b>200+</b><br><span>Active Job Openings</span></div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="stat-box">
              <i class="fa-solid fa-users text-teal"></i>
              <div><b>5,000+</b><br><span>Hires Through Techsima</span></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="container-fluid">
  <form method="GET" action="companies.php" class="company-search">
    <div class="row g-2">
      <div class="col-md-4">
        <div class="search-input">
          <i class="fa-brands fa-sistrix"></i>
          <input type="text" name="search" placeholder="Search company by name...">
        </div>
      </div>

      <div class="col-md-3">
        <div class="search-input">
          <i class="fa-brands fa-simplybuilt"></i>
          <select name="industry">
            <option value="">All Industries</option>
            <option>IT & Software</option>
            <option>Education</option>
            <option>Healthcare</option>
            <option>Finance</option>
          </select>
        </div>
      </div>

      <div class="col-md-3">
        <div class="search-input">
          <i class="fa-solid fa-location-dot"></i>
          <select name="location">
            <option value="">All Locations</option>
            <option>Lucknow</option>
            <option>Noida</option>
            <option>Delhi</option>
            <option>Remote</option>
          </select>
        </div>
      </div>

      <div class="col-md-2">
        <button type="submit" class="btn-search"><i class="fa-brands fa-sistrix"></i> Search Companies</button>
      </div>
    </div>
  </form>
</div>
<!-- main section start -->
 
<div class="container-fluid mt-3">
  <div class="row">
    <div class="col-md-3">
      <div class="filter-box">
        <h6 class="filter-head fw-bold"><i class="fa-solid fa-filter-circle-dollar"></i> Filter Companies</h6>
        <hr>
        <p class="filter-title fw-bold">Industry</p>
        <label class="check fw-bold"><input type="checkbox"> IT & Software (18)</label>
        <label class="check fw-bold"><input type="checkbox"> Education (6)</label>
        <label class="check fw-bold"><input type="checkbox"> Healthcare (5)</label>
        <label class="check fw-bold"><input type="checkbox"> E-commerce (4)</label>
        <label class="check fw-bold"><input type="checkbox"> Manufacturing (4)</label>
        <label class="check fw-bold"><input type="checkbox"> Finance (3)</label>
        <a href="#" class="show-more fw-bold">Show More <i class="fa-solid fa-sort-down"></i></a>
        <hr>

        <p class="filter-title mt-3">Location</p>
        <label class="check fw-bold"><input type="checkbox"> Lucknow (20)</label>
        <label class="check fw-bold"><input type="checkbox"> Noida (10)</label>
        <label class="check fw-bold"><input type="checkbox"> Remote (8)</label>
        <label class="check fw-bold"><input type="checkbox"> Delhi (6)</label>
        <label class="check fw-bold"><input type="checkbox"> Bangalore (4)</label>

        <button class="btn-reset-filter fw-bold"><i class="fa-solid fa-arrow-rotate-right"></i></i> Reset Filters</button>
      </div>
    </div>

    
    <div class="col-md-9">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <p class="showing-text ">Showing 1 - 12 of 50 Companies</p>
        <div class="sort-box">Sort By:
          <select>
            <option>Newest First</option>
          <option>Oldest First</option>
          <option>A to Z</option></select>
        </div>
      </div>

      <div class="row g-3">
      
        <div class="col-md-6 col-lg-3">
          <div class="company-card">
            <div class="d-flex justify-content-between">
              <div class="company-logo2">
                <img src="assets/images/uni.png" alt="logo"></div>

            <i class="fa-jelly fa-regular fa-bookmark"></i></div>
            <p class="c-loc"><i class="fa-solid fa-location-dot"></i> Lucknow, Uttar Pradesh</p>
            <p class="c-desc">A leading IT training & development company focused on building industry-ready talent.</p>
            <div class="card-bottom"><span><i class="fa-solid fa-briefcase"></i> 12 Openings</span><a href="#" class="btn-view">View Jobs →</a></div>
            <span class="hiring-tag">Hiring</span>
          </div>
        </div>

        
        <div class="col-md-6 col-lg-3">
          <div class="company-card">
            <div class="d-flex justify-content-between">
              <div class="company-logo2">
                <img src="assets/images/uni.png" alt="logo"></div>
            <i class="fa-jelly fa-regular fa-bookmark"></i></div>
            <p class="c-loc"><i class="fa-solid fa-location-dot"></i> Lucknow, Uttar Pradesh</p>
            <p class="c-desc">Experts in industrial heating solutions, manufacturing and engineering services.</p>
            <div class="card-bottom"><span><i class="fa-solid fa-briefcase"></i> 8 Openings</span><a href="#" class="btn-view">View Jobs →</a></div>
            <span class="hiring-tag">Hiring</span>
          </div>
        </div>

       
        <div class="col-md-6 col-lg-3">
          <div class="company-card">
            <div class="d-flex justify-content-between">
              <div class="company-logo2">
                <img src="assets/images/patho.png" alt="logo"></div>
              <i class="fa-jelly fa-regular fa-bookmark"></i></div>
            <p class="c-loc"><i class="fa-solid fa-location-dot"></i> Noida, Uttar Pradesh</p>
            <p class="c-desc">A modern diagnostic platform providing accurate and reliable healthcare services.</p>
            <div class="card-bottom"><span><i class="fa-solid fa-briefcase"></i> 6 Openings</span><a href="#" class="btn-view">View Jobs →</a></div>
            <span class="hiring-tag">Hiring</span>
          </div>
        </div>

       
        <div class="col-md-6 col-lg-3">
          <div class="company-card">
            <div class="d-flex justify-content-between">
                
                <div class="company-logo2">
                <img src="assets/images/patho.png" alt="logo"></div>
                 
            <i class="fa-jelly fa-regular fa-bookmark"></i></div>
            <p class="c-loc"><i class="fa-solid fa-location-dot"></i>Bihar</p>
            <p class="c-desc">A fast-growing life sciences company focused on quality healthcare products.</p>
            <div class="card-bottom"><span><i class="fa-solid fa-briefcase"></i> 5 Openings</span><a href="#" class="btn-view">View Jobs →</a></div>
            <span class="hiring-tag">Hiring</span>
          </div>
        </div>

        
        <div class="col-md-6 col-lg-3">
          <div class="company-card">
            <div class="d-flex justify-content-between">
                <!-- <b class="c-logo text-primary">Infosys</b> -->
            <div class="company-logo2">
                <img src="assets/images/filter-logo2.png" alt="logo">
                </div><i class="fa-jelly fa-regular fa-bookmark"></i></div>
            <p class="c-loc"><i class="fa-solid fa-location-dot"></i> Bangalore, Karnataka</p>
            <p class="c-desc">A global leader in next-generation digital services and consulting.</p>
            <div class="card-bottom"><span><i class="fa-solid fa-briefcase"></i> 25 Openings</span><a href="#" class="btn-view">View Jobs →</a></div>
            <span class="hiring-tag">Hiring</span>
          </div>
        </div>

        
        <div class="col-md-6 col-lg-3">
          <div class="company-card">
            <div class="d-flex justify-content-between">
                <!-- <b class="c-logo">tcs <small>Tata Consultancy Services</small></b> -->
                <div class="company-logo2">
                                <img src="assets/images/filter-logo4.png" alt="logo"></div>
                <i class="fa-jelly fa-regular fa-bookmark"></i></div>
            <p class="c-loc"><i class="fa-solid fa-location-dot"></i> Noida, Uttar Pradesh</p>
            <p class="c-desc">A global IT services, consulting and business solutions organization.</p>
            <div class="card-bottom"><span><i class="fa-solid fa-briefcase"></i> 18 Openings</span><a href="#" class="btn-view">View Jobs →</a></div>
            <span class="hiring-tag">Hiring</span>
          </div>
        </div>

      
        <div class="col-md-6 col-lg-3">
          <div class="company-card">
            <div class="d-flex justify-content-between">
                <!-- <b class="c-logo">accenture</b> -->
            <div class="company-logo2">
                 <img src="assets/images/filter-logo1.png" alt="logo">
                </div><i class="fa-jelly fa-regular fa-bookmark"></i></div>
            <p class="c-loc"><i class="fa-solid fa-location-dot"></i>Remote</p>
            <p class="c-desc">A leading global professional services company in technology and consulting.</p>
            <div class="card-bottom"><span><i class="fa-solid fa-briefcase"></i> 14 Openings</span><a href="#" class="btn-view">View Jobs →</a></div>
            <span class="hiring-tag">Hiring</span>
          </div>
        </div>

        
        <div class="col-md-6 col-lg-3">
          <div class="company-card">
            <div class="d-flex justify-content-between">
                <!-- <b class="c-logo text-primary">HCLTech</b> -->
            <div class="company-logo2">
                <img src="assets/images/filter-logo3.png" alt="logo">
                            </div>
            <i class="fa-jelly fa-regular fa-bookmark"></i></div>
            <p class="c-loc"><i class="fa-solid fa-location-dot"></i>Delhi, India</p>
            <p class="c-desc">A global technology company helping enterprises reimagine their businesses.</p>
            <div class="card-bottom"><span><i class="fa-solid fa-briefcase"></i> 10 Openings</span><a href="#" class="btn-view">View Jobs →</a></div>
            <span class="hiring-tag">Hiring</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<div class="container-fluid px-3">
    <div class="row">
  <div class="why-exact">
    <div class="why-left pe-2">
      <h3>Why Top Companies<br>Choose Techsima?</h3>
    </div>

    <div class="why-divider"></div>

    <div class="why-col">
      <div class="why-icon-box"><i class="fa-solid fa-users text-teal"></i></div>
      <div class="why-text">
        <b>Skilled Candidates</b>
        <span class="fw-bold small">Industry-ready talent pool</span>
      </div>
    </div>

    <div class="why-divider"></div>

    <div class="why-col">
      <div class="why-icon-box"> <i class="fa-solid fa-paperclip"></i></div>
      <div class="why-text">
        <b>Faster Hiring</b>
        <span class="fw-bold small">Reduce hiring time  cost</span>
      </div>
    </div>

    <div class="why-divider"></div>

    <div class="why-col">
      <div class="why-icon-box"><i class="fa-solid fa-building-circle-check"></i></div>
      <div class="why-text">
        <b>Verified Profiles</b>
        <span class="fw-bold small">Trusted genuine applicants</span>
      </div>
    </div>

    <div class="why-divider"></div>
    <div class="why-col">
      <div class="why-icon-box"><i class="fa-solid fa-bars"></i></div>
      <div class="why-text">
        <b>Wider Reach</b>
        <span class="fw-bold small">Connecqualified talent</span>
      </div>
    </div>

  </div>
  </div>
</div>
@endsection