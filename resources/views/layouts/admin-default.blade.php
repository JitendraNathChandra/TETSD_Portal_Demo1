<!doctype html>
<html lang="en">

<head>
    @include('include.admin-header')
</head>

<body>
    <!-- Preloader Start Here -->
    <div id="preloader"></div>
    <!-- Preloader End Here -->
    <div id="wrapper" class="wrapper bg-ash">
        <!-- Header Menu Area Start Here -->
        <div class="navbar navbar-expand-md header-menu-one bg-light">
            @include('include.admin-nav')
        </div>
        <!-- Header Menu Area End Here -->
        <!-- Page Area Start Here -->
        <div class="dashboard-page-one">
            <!-- Sidebar Area Start Here -->
            {{-- <div class="sidebar-main sidebar-menu-one sidebar-expand-md sidebar-color"> --}}
            @include('include.admin-side')
            {{-- </div> --}}
            <!-- Sidebar Area End Here -->
            <div class="dashboard-content-one">
                @yield('content')
            </div>
        </div>
        <!-- Page Area End Here -->
    </div>
    @include('include.admin-footer')
</body>

</html>
