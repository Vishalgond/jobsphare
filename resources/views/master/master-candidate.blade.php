@include('includes.candidate-header')
<section class="dashboard candidate-dashboard">
    <div class="container-fluid">
        <!-- dashboard card -->
        <div class="row">
            <div class="col-xl-2 col-lg-2 sidebar-toggle-2 pt-5">
                <div class="d-flex align-items-center  mb-3">
                    <div class="profile-pic">
                        <img src="../assets/images/profile-pic.jpeg" alt="">
                    </div>
                    <div class="ms-3">
                        <h4 class="mb-0 text-white">JKV</h4>
                        <p class="mb-0 text-white">Candidate</p>
                    </div>
                </div>
                @include('includes.candidate-sidebar')
            </div>
            <main>
                @yield('candidate-main')
            </main>
        </div>
    </div>
</section>