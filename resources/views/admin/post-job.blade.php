@extends('master.master-admin')
@section('admin-main')
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-10 post-main">
          <div class="post-top">
            <div class="row">
              <div class="col-md-7">
                <p><i class="fa-solid fa-house text-teal"></i> Admin>Post a Job</p>
                <h3 class="post-head">Post a Job</h3>
                <p class="post-sub">Create a new job posting and find the right candidates.</p>
              </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-8">
          <div class="job-details-box">
            <h6 class="jd-title"><i class="fa-solid fa-briefcase"></i></i> Job Details</h6>
            <div class="row">
              <div class="col-md-4">
                <label>Job Title *</label>
                <input type="text" placeholder="e.g. Frontend Developer">
              </div>
              <div class="col-md-4">
                <label>Department</label>
                <select>
                  <option>Select Department</option>
                  <option>IT</option>
                  <option>HR</option>
                  <option>Design</option>
                </select>
              </div>
              <div class="col-md-4">
                <label>Company *</label>
                <select>
                  <option>Select Company</option>
                  <option>Techsima Solution Pvt. Ltd.</option>
                  <option>Abc Infotech</option>
                </select>
              </div>
            </div>
            <div class="row">
              <div class="col-md-3">
                <label>Job Type *</label>
                <select>
                  <option>Full Time</option>
                  <option>Part Time</option>
                  <option>Internship</option>
                </select>
              </div>
              <div class="col-md-3">
                <label>Experience *</label>
                <select>
                  <option>Select Experience</option>
                  <option>0 - 2 Years</option>
                  <option>1 - 3 Years</option>
                </select>
              </div>
              <div class="col-md-3">
                <label>Salary Range</label>
                <input type="text" placeholder="e.g. ₹4 - 6 LPA">
              </div>
              <div class="col-md-3">
                <label>Location *</label>
                <input type="text" placeholder="Enter Location">
              </div>
            </div>
            <div class="row">
              <div class="col-md-4">
                <label>Application Deadline *</label>
                <input type="date">
              </div>
            </div>
            <hr>
            <h6 class="jd-title"><i class="fa-regular fa-file-image"></i> Other Information</h6>
            <div class="row">
              <div class="col-md-4">
                <label>Number of Vacancies *</label>
                <input type="number" placeholder="e.g. 5">
              </div>
              <div class="col-md-4">
                <label>Job Level</label>
                <select>
                  <option>Select Job Level</option>
                  <option>Junior</option>
                  <option>Mid Level</option>
                  <option>Senior</option>
                </select>
              </div>
              <div class="col-md-4">
                <label>Job Status</label>
                <select>
                  <option>Active</option>
                  <option>Draft</option>
                  <option>On Hold</option>
                </select>
              </div>
            </div>
            <div class="jd-btns">
              <button type="submit" class="btn-post"><i class="fa-solid fa-briefcase"></i> Post Job</button>
              <button type="reset" class="btn-reset"><i class="fa-solid fa-arrow-rotate-left"></i> Reset</button>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="job-desc-box">
            <h6 class="jd-title"><i class="fa-brands fa-square-xing"></i> Job Description</h6>
            <div class="desc-toolbar">
              <b>B</b>
              <i>I</i>
                <u>U</u> 
                <span>≡</span> 
                <span>☰</span> 
                <span>🔗</span>
            </div>
            <textarea rows="3" placeholder="Write job description, responsibilities, requirements, etc..."></textarea>

            <h6 class="jd-title mt-3"><i class="fa-solid fa-kitchen-set"></i> Required Skills</h6>
            <input type="text" placeholder="Add a skill and press Enter">

            <div class="skill-tags">
              <span>React <b>x</b></span>
              <span>JavaScript <b>x</b></span>
              <span>HTML <b>x</b></span>
              <span>CSS <b>x</b></span>
            </div>

            <h6 class="jd-title mt-3"><i class="fa-solid fa-briefcase"></i> Job Requirements</h6>
            <textarea rows="2" placeholder="Add key requirements (e.g. qualification, skills, etc.)"></textarea>
          </div>
        </div>
      </div>
    </div>
@endsection