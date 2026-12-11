@extends('master.master-admin')
@section('admin-main')
<section class="adm-top-section">
                        <div class="container-fluid">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h1 class="adm-title">Admin Dashboard</h1>
                                    <p class="adm-sub">Overview of job portal activity.</p>
                                </div>
                                <div class="col-auto">
                                    <button class="adm-days">Last 30 Days <i class="fa-solid fa-chevron-down"></i></button>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="adm-stats-section">
                        <div class="container-fluid">
                            <div class="row g-3">
                                <div class="col-6 col-xl-3">
                                    <div class="adm-stat adm-stat-1">
                                        <span class="adm-stat-icon"><i class="fa-solid fa-briefcase"></i></span>
                                        <div>
                                            <h3>120</h3>
                                            <span>Total Jobs</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-xl-3">
                                    <div class="adm-stat adm-stat-2">
                                        <span class="adm-stat-icon"><i class="fa-solid fa-users"></i></span>
                                        <div>
                                            <h3>500</h3>
                                            <span>Total Candidates</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-xl-3">
                                    <div class="adm-stat adm-stat-3">
                                        <span class="adm-stat-icon"><i class="fa-regular fa-file-lines"></i></span>
                                        <div>
                                            <h3>320</h3>
                                            <span>Applications</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-xl-3">
                                    <div class="adm-stat adm-stat-4">
                                        <span class="adm-stat-icon"><i class="fa-solid fa-check"></i></span>
                                        <div>
                                            <h3>45</h3>
                                            <span>Shortlisted</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
@endsection