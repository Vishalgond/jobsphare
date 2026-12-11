@extends('master.master-layout')
@section('main')
      <!-- login section start -->
  <section class="login-section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12 col-lg-10 col-xl-9">
          <div class="login-card">
            <div class="row g-0">
              <div class="col-md-6">
                <div class="left-col">
                  <div class="logo-text"><img src="assets/images/logo.png" alt="logo"></div>
                  <div class="logo-sub">Job Application Portal</div>
                  <img src="assets/images/leave.png" alt="Laptop with leaves illustration">
                  <h3>Welcome Back!</h3>
                  <p class="mb-0">Login to your account and continue<br>your career journey.</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="right-col">
                  <h2 class="fw-bold">Login</h2>
                  <p class="text-muted">Access your job sphere account</p>
                  <form>
                    <div class="mb-3">
                      <label class="form-label fw-bold">Email Address</label>
                      <input type="email" class="form-control" placeholder="Enter your email" required>
                    </div>
                    <div class="mb-3">
                      <label class="form-label fw-bold">Password</label>
                      <div class="password-wrap">
                        <input type="password" class="form-control" placeholder="Enter your password" required>
                        <i class="fa-regular fa-eye"></i>
                      </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                      </div>
                      <a href="#" class="link-teal">Forgot Password?</a>
                    </div>
                    <button type="submit" class="btn-login">Login</button>
                    <p class="text-center mt-4 mb-0">
                      Don't have an account? <a href="#" class="link-teal">Register Now</a>
                    </p>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
<!-- login section end -->
@endsection