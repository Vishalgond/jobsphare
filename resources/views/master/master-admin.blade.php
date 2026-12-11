@include('includes.admin-header')
<section class="adm-section">
    <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-auto">
                @include('includes.admin-sidebar')
            </div>

            <div class="col">
                <main class="adm-main">
                    @yield('admin-main')
                </main>
            </div>
        </div>
    </div>
</section>
@include('includes.admin-footer')