@extends('master.master-layout')
@section('main')
    <!-- resister section start -->
    <section class="reg-section">
      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-12 col-lg-10 col-xl-9">
            <div class="reg-main-box row g-0">
              <div class="reg-left-part col-12 col-md-6">
                <div class="reg-logo"><img src="assets/images/logo.png" alt="logo"></div>
                <div class="reg-sub">Job Application Portal</div>
                <img src="assets/images/reg.png" class="reg-side-img" alt="images">

                <h2 class="reg-welcome-title">Join Job-Sphere</h2>
                <p class="reg-welcome-text">Create your account and start<br>applying for exciting opportunities.</p>
              </div>
              <div class="reg-right-part col-12 col-md-6">
                @session('success')
                  <div class="alert alert-success d-flex align-items-center" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:"><use xlink:href="#check-circle-fill"/></svg>
                    <div>
                     {{$value}}
                    </div>
                  </div>
              @endsession
                <h2 class="reg-form-heading">Create Account</h2>
                <form action="{{route('post.register')}}" method="POST">
                  <div class="mb-2">
                    <label class="reg-form-label">Full Name</label>
                    <input type="text" class="reg-input-field" placeholder="Enter full name" name="name">
                    @error('name')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                  </div>
                  <div class="mb-2">
                    <label class="reg-form-label">Email Address</label>
                    <input type="text" class="reg-input-field" placeholder="Enter your email" name="email">
                    @error('email')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                  </div>
                  <div class="mb-2">
                    <label class="reg-form-label">Mobile Number</label>
                    <input type="text" class="reg-input-field" placeholder="Enter mobile number" name="mobile">
                    @error('mobile')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                  </div>
                  <div class="mb-2">
                    <label class="reg-form-label">Password</label>
                    <div class="reg-pass-box">
                      <input type="password" class="reg-input-field" placeholder="Create password" name="password">
                      <i class="fa-regular fa-eye"></i>
                      @error('password')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                    </div>
                  </div>
                  <div class="mb-2">
                    <label class="reg-form-label">Confirm Password</label>
                    <div class="reg-pass-box">
                      <input type="password" class="reg-input-field" placeholder="Confirm password" name="confirm_password">
                      <i class="fa-regular fa-eye"></i>
                      @error('confirm_password')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                    </div>
                  </div>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="regAgree" name="aggrement">
                    <label class="reg-check-text" for="regAgree">I agree to the <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a></label>
                    @error('aggrement')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                  </div>
                  <button type="submit" class="reg-submit-btn" name="submit">Register</button>
                  <p class="reg-bottom-link">Already have an account? <a href="login.php">Login</a></p>
                </form>
              </div>

            </div>
            

          </div>
        </div>
      </div>
    </section>
    <!-- resister section end -->
@endsection