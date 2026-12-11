@extends('master.master-layout')
@section('main')
  <section class="hero-about py-5">
    <div class="container">
      <p class="text-muted small">
        <i class="fa-solid fa-house text-teal"></i> Home > About Us</p>
      <div class="row align-items-center">
        <div class="col-lg-6">
          <h1 class="fw-bold display-5">About <span class="text-teal">Techsima</span></h1>
          <h5 class="fw-semibold mt-1">Empowering Talent, Connecting Opportunities</h5>
          <p class="text-muted mt-3">
            Techsima Job Application Portal is a modern platform that bridges
            the gap between talented job seekers and leading employers We aim to make the hiring process simple, transparent, and effective for everyone. </p>
          <a href="jobs.php" class="btn btn-teal mt-2">
            Explore Jobs <i class="fa-solid fa-arrow-right-long"></i> </a>

        </div> 
        
      </div>
    </div>
  </section>
  <section class="container my-4">
    <div class="row g-3">
      <div class="col-md-4">
        <div class="card h-100 p-3 border-0 shadow-sm mission-card">
          <div class="d-flex gap-3">
            <div class="icon-circle"><i class="fa-solid fa-helmet-un"></i></div>
            <div>
              <h5 class="fw-bold mb-1">Our Mission</h5>
              <p class="text-muted our mb-0">
                To empower individuals by connecting them with the right career opportunities and help organizations find the best talent.
              </p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 p-3 border-0 shadow-sm mission-card">
          <div class="d-flex gap-3">
            <div class="icon-circle"><i class="fa-regular fa-eye"></i></div>
            <div>
              <h5 class="fw-bold mb-1">Our Vision</h5>
              <p class="our text-muted mb-0">
                To become a trusted platform that creates a stronger, more skilled, and future-ready workforce.
              </p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 p-3 border-0 shadow-sm mission-card">
          <div class="d-flex gap-3">
            <div class="icon-circle"><i class="fa-regular fa-gem"></i></div>
            <div>
              <h5 class="fw-bold mb-1">Our Values</h5>
              <div class="row our text-muted">
                <div class="col-6">
                  <p class="mb-1"><i class="fa-solid fa-check text-teal"></i> Transparency</p>
                  <p class="mb-1"><i class="fa-solid fa-check  text-teal"></i> Trust & Integrity</p>
                  <p class="mb-0"><i class="fa-solid fa-check  text-teal"></i> Equal Opportunity</p>
                </div>
                <div class="col-6">
                  <p class="mb-1"><i class="fa-solid fa-check text-teal"></i> Innovation</p>
                  <p class="mb-1"><i class="fa-solid fa-check text-teal"></i> Candidate First</p>
                  <p class="mb-0"><i class="fa-solid fa-check  text-teal"></i> Continuous Growth</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
  <section class="container">
    <div class="stats-bar row text-center text-white p-4 rounded-3">

      <div class="col-6 col-md-3">
        <h3 class="fw-bold mb-0">50+</h3>
        <p class="mb-0">Hiring Companies</p>
      </div>

      <div class="col-6 col-md-3">
        <h3 class="fw-bold mb-0">5,000+</h3>
        <p class="mb-0">Active Candidates</p>
      </div>

      <div class="col-6 col-md-3">
        <h3 class="fw-bold mb-0">200+</h3>
        <p class="mb-0">Job Openings</p>
      </div>

      <div class="col-6 col-md-3">
        <h3 class="fw-bold mb-0">98%</h3>
        <p class="mb-0">Candidate Satisfaction</p>
      </div>

    </div>
  </section>

  <section class="container my-5">
    <div class="row align-items-center">

      
      <div class="col-lg-6">
        <img src="assets/images/techsima.png" class="img-fluid rounded-5 shadow-sm" alt="Techsima Office">
      </div>
      <div class="col-lg-6 mt-4 mt-lg-0">
        <h2 class="fw-bold">Who <span class="text-teal">We Are</span></h2>

        <p class="text-muted">
          Techsima Solution Pvt. Ltd. is an IT company dedicated to building industry-ready talent and digital solutions. Through our Job Application Portal, we provide a reliable, easy-to-use platform where job seekers can explore career opportunities and employers can hire the right talent.
        </p> 
        <div class="row text-center mt-4">
          <div class="col-3">
            <i class="fa-solid fa-laptop text-teal"></i>
            <p class="small fw-bold mt-1">Trusted<br>Platform</p>
          </div>
          <div class="col-3">
            <i class="fa-solid fa-shield text-teal"></i>
            <p class="small fw-bold mt-1">Secure &<br>Reliable</p>
          </div>
          <div class="col-3">
            <i class="fa-solid fa-forward text-teal"></i>
            <p class="small fw-bold mt-1">Fast<br>Hiring</p>
          </div>
          <div class="col-3">
            <i class="fa-solid fa-bullseye text-teal"></i>
            <p class="small fw-bold mt-1">Industry<br>Focused</p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <div class="container why-sec">
    <h3 class="why-title">Why Choose <span>Techsima?</span></h3>
    <div class="why-line"></div>

    <div class="row">

      <div class="col-md-6 col-lg-3">
        <div class="why-box">
          <div class="why-icon"><i class="fa-solid fa-users text-teal"></i></div>
          <div>
            <b>Wide Opportunities</b>
            <p>Explore jobs from multiple industries.</p>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="why-box">
          <div class="why-icon"><i class="fa-solid fa-rocket"></i></div>
          <div>
            <b>Easy Application</b>
            <p>Apply to your dream jobs in a few clicks.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="why-box">
          <div class="why-icon"><i class="fa-solid fa-chart-area"></i></div>
          <div>
            <b>Career Growth</b>
            <p>Get matched with roles that fit your skills.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="why-box">
          <div class="why-icon"><i class="fa-sharp fa-regular fa-headphones"></i></div>
          <div>
            <b>Dedicated Support</b>
            <p>We're here to help you at every step.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
  <div class="career-sec">
    <div class="container">
      <div class="row career-row">

        <div class="col-md-3 text-center">
          <div class="career-img">
            <i class="bi bi-laptop"></i>
          </div>
        </div>
        <div class="col-md-6">
          <h4 class="career-title">Start Your Career Journey Today!</h4>
          <p class="career-text">Join Techsima and connect with top companies hiring now.</p>
        </div>

        <div class="col-md-3 text-center">
          <a href="jobs.php" class="career-btn">Browse Jobs →</a>
        </div>

      </div>
    </div>
  </div>
@endsection