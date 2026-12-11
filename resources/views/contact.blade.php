@extends('master.master-layout')
@section('main')
    <!-- contact section start -->
    <section class="cnt-section">
        <div class="container">
            <div class="row g-0 align-items-center">
                <div class="col-12 col-md-6 cnt-top-left">
                    <span class="cnt-badge">Get In Touch</span>
                    <h1 class="cnt-title">Contact Us</h1>
                    <p class="cnt-subtitle">
                        Have a question, feedback, or need support? We're here to help you.<br>
                        Reach out to the Techisma team.
                    </p>
                    <div class="cnt-top-features">
                        <span>
                            <i class="fa-solid fa-headset cnt-feature-icon"></i> Quick Support
                        </span>
                        <span>
                            <i class="fa-solid fa-bolt cnt-feature-icon"></i> Timely Response
                        </span>
                        <span>
                            <i class="fa-solid fa-circle-check cnt-feature-icon"></i> Trusted Assistance
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- contact form section -->
    <section class="cnt-form-section">
        <div class="container">
            <div class="row g-3 align-items-stretch">
                <div class="col-12 col-lg-7">
                    <div class="cnt-form-card">
                        <div class="cnt-card-head">
                            <span class="cnt-card-icon"><i class="fa-regular fa-envelope"></i></span>
                            <div>
                                <h3 class="cnt-card-title">Send Us a Message</h3>
                                <p class="cnt-card-sub">Fill out the form below and we'll get back to you soon.</p>
                            </div>
                        </div>
        @session('success')
            <div class="alert alert-success d-flex align-items-center" role="alert">
                <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:"><use xlink:href="#check-circle-fill"/></svg>
                <div>
                    {{$value}}
                </div>
            </div>
        @endsession
        <form action="{{route('post.contact')}}" method="post">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="cnt-label">Full Name</label>
                <div class="cnt-field d-flex align-items-center ps-1">
                    <i class="fa-regular fa-user"></i>
                    <input type="text" class="ps-2" placeholder="Enter your full name" name="name">
                    
                </div>
                @error('name')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
            </div>
            <div class="col-12 col-md-6">
                <label class="cnt-label">Email Address</label>
                <div class="cnt-field d-flex align-items-center ps-1">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="text" class="ps-2" placeholder="Enter your email address" name="email">
                </div>
                @error('email')
                        <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <div class="col-12 col-md-6">
                <label class="cnt-label">Phone Number</label>
                <div class="cnt-field d-flex align-items-center ps-1">
                    <i class="fa-solid fa-phone"></i>
                    <input type="tel" class="ps-2" name="mobile" placeholder="Enter your mobile number"/>
                </div>
                @error('mobile')
                        <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <div class="col-12 col-md-6">
                <label class="cnt-label">Subject</label>
                <div class="cnt-field">
                    <select class="cnt-select ps-2 h-100 w-100" name="subject">
                        <option value="">Select a subject</option>
                        <option value="Job enquiry">Job Enquiry</option>
                        <option value="Support">Support</option>
                        <option value="Feedback">Feedback</option>
                        <option value="Other">Other</option>
                    </select>
                    @error('subject')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
            </div>
            <div class="col-12">
                <label class="cnt-label">Message</label>
                <div class="cnt-field-textarea d-flex ">
                    <i class="fa-regular fa-message pt-2 ps-1"></i>
                    <textarea class="cnt-textarea ps-2 w-100 pt-1" rows="3" placeholder="Write your message here..." name="message"></textarea>
                    
                </div>
                @error('message')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
            </div>
            <div class="col-12">
                <button type="submit" class="sms-btn"><i class="fa-solid fa-paper-plane"></i> Send Message</button>
            </div>
        </div>
        </form>
        </div>
        </div>
        <div class="col-12 col-lg-5">
            <div class="cnt-info-card">
                    <div class="cnt-card-head">
                        <span class="cnt-card-icon"><i class="fa-solid fa-phone"></i></span>
                            <div>
                                <h3 class="cnt-card-title">Contact Information</h3>
                                <p class="cnt-card-sub">You can also reach us through the details below.</p>
                            </div>
                        </div>

                        <div class="cnt-info-list">
                            <div class="cnt-info-item">
                                <span class="cnt-info-icon"><i class="fa-solid fa-location-dot"></i></span>
                                <span class="cnt-info-label">Our Address</span>
                                <span class="cnt-info-value">
                                    <a href="#" target="_blank" rel="maps">Techisma Solution Pvt. Ltd.<br>Gomti Nagar, Lucknow, Uttar Pradesh - 226010</a>
                                </span>
                            </div>
                            <div class="cnt-info-item">
                                <span class="cnt-info-icon"><i class="fa-solid fa-phone"></i></span>
                                <span class="cnt-info-label">Phone</span>
                                <span class="cnt-info-value">
                                    <a href="#">+91 9838631000</a>
                                </span>
                            </div>
                            <div class="cnt-info-item">
                                <span class="cnt-info-icon"><i class="fa-regular fa-envelope"></i></span>
                                <span class="cnt-info-label">Email</span>
                                <span class="cnt-info-value">
                                    <a href="#">techismatraining@gmail.com</a>
                                </span>
                            </div>
                            <div class="cnt-info-item cnt-info-last">
                                <span class="cnt-info-icon"><i class="fa-solid fa-globe"></i></span>
                                <span class="cnt-info-label">Website</span>
                                <span class="cnt-info-value">
                                    <a href="https://techisma.in" target="_blank" rel="noopener" class="cnt-link">https://techisma.in</a>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="cnt-follow-card">
                        <div class="cnt-card-head">
                            <span class="cnt-card-icon"><i class="fa-solid fa-share-nodes"></i></span>
                            <div>
                                <h3 class="cnt-card-title">Follow Us</h3>
                                <p class="cnt-card-sub">Stay connected for latest job updates and opportunities.</p>
                            </div>
                        </div>
                        <div class="cnt-social-row px-5">
                            <a href="#" target="_blank" rel="linkedin" class="cnt-social cnt-linkedin"><i class="fa-brands fa-linkedin-in"></i></a>
                            <a href="#" target="_blank" rel="instagram" class="cnt-social cnt-instagram"><i class="fa-brands fa-instagram"></i></a>
                            <a href="#" target="_blank" rel="youtube" class="cnt-social cnt-youtube"><i class="fa-brands fa-youtube"></i></a>
                            <a href="#" target="_blank" rel="facebook" class="cnt-social cnt-facebook"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="#" target="_blank" rel="whatsapp" class="cnt-social cnt-whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- contact form section end -->

    <!-- helps section start -->
    <section class="cnt-help-section">
        <div class="container">
            <div class="cnt-help-card">
                <div class="row g-0">
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="cnt-help-item">
                            <span class="cnt-help-icon"><i class="fa-solid fa-users"></i></span>
                            <div>
                                <h4 class="cnt-help-title">Job Support</h4>
                                <p class="cnt-help-text">Help with job search & application</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="cnt-help-item">
                            <span class="cnt-help-icon"><i class="fa-solid fa-headset"></i></span>
                            <div>
                                <h4 class="cnt-help-title">Application Assistance</h4>
                                <p class="cnt-help-text">Guidance at every step</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="cnt-help-item">
                            <span class="cnt-help-icon"><i class="fa-solid fa-shield-halved"></i></span>
                            <div>
                                <h4 class="cnt-help-title">Account & Technical Help</h4>
                                <p class="cnt-help-text">Login, profile & other issues</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="cnt-help-item cnt-help-last">
                            <span class="cnt-help-icon"><i class="fa-solid fa-circle-info"></i></span>
                            <div>
                                <h4 class="cnt-help-title">General Queries</h4>
                                <p class="cnt-help-text">Any other questions or feedback</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- contact section end -->
@endsection