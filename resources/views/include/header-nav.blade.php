<?php
$route = Route::current();
$name = $route->getName();
$home = $about = $resources = $projects = $publications = $lectures_videos = $practices = $events = $partnerships = '';
if ($name == 'home') {
    $home = 'active';
} elseif ($name == 'about') {
    $about = 'active';
} elseif ($name == 'section') {
    $section = 'active';
} elseif ($name == 'criteria') {
    $criteria = 'active';
} elseif ($name == 'guideline') {
    $guideline = 'active';
} elseif ($name == 'applyonline') {
    $apply = 'active';
}
?>
<style>
    .logo-wrap {
        /* padding: 15px 0; */
        box-sizing: border-box;
        background: #fff;
    }

    .header-left-logo {
        width: 100%;
        max-width: 200px;
        height: auto;
        display: block;
    }

    .header-right-logo {
        width: 100%;
        /* max-width: 130px; */
        height: auto;
        display: inline-block;
    }

    .department-title {
        font-size: clamp(17px, 2vw, 26px);
        font-weight: 400;
        line-height: 1.5;
        color: #222;
        text-align: left;
    }

    /* Mobile responsive */
    @media (max-width: 767px) {

        .logo-wrap {
            padding: 10px 0;
        }

        .header-left-logo {
            max-width: 90px;
        }

        .header-right-logo {
            max-width: 65px;
        }

        .department-title {
            font-size: 14px;
            line-height: 1.4;
        }
    }

    @media (max-width: 400px) {
        .department-title {
            font-size: 12px;
        }
    }
</style>
<!--<div class="logo-wrap" style="padding: 4px 0px;box-sizing: border-box;">
    <div class="container">
        <div class="row">
            @if (!request()->routeIs('industry-registration') && !request()->routeIs('candidate-registration'))
                <div class="logo col-lg-2 col-md-2 col-sm-2 col-xs-5">
                    <a href="{{ config('app.url') }}" class="logo d-flex" style="">
                        <img src="{{ env('APP_URL') . 'assets/images/logo-2.png' }}" alt="WBTETSD" class="">
                    </a>
                </div>
                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-0 mt-4">
                    <span class="ftt" style="">Department of
                        Technical
                        Education, Training and Skill
                        Development</br>
                        Government of West Bengal
                    </span>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-5 mt-4">
                    <img src="{{ env('APP_URL') . 'assets/images/KYPB.png' }}" alt="WBTETSD" class="" style="float: right;">
                </div>
            @endif
        </div>
    </div>

</div>-->
<div class="logo-wrap">
    <div class="container">
        <div class="row align-items-center">
            @if (!request()->routeIs('industry-registration') && !request()->routeIs('candidate-registration'))
                <!-- Left Government Logo -->
                <div class="col-3 col-md-2 text-start">
                    <a href="{{ config('app.url') }}" class="logo d-flex" style="">
                        <img src="{{ env('APP_URL') . 'assets/images/logo-2.png' }}" alt="Government of West Bengal" class="header-left-logo">
                    </a>
                </div>

                <!-- Department Name -->
                <div class="col-6 col-md-8">
                    <div class="department-title">
                        
                    Department of Technical Education, Training and Skill Development
                    <br>
                    
                    Government of West Bengal
                    
                        
                    </div>
                    <!-- <span class="ftt" style="">Department of
                        Technical
                        Education, Training and Skill
                        Development</br>
                        Government of West Bengal
                    </span> -->
                </div>

                <!-- Right Logo -->
                <div class="col-3 col-md-2 text-end">
                    <img src="{{ env('APP_URL') . 'assets/images/KYPB.png' }}" alt="Department Logo" class="header-right-logo"
                        style="float: right;"> 
                </div>
            @endif
        </div>
    </div>

</div>

</div>
<header id="header" class="header d-flex align-items-center sticky-top">

    <div class="container position-relative" style="max-width:1430px;">

        {{-- <a href="{{ config('app.url') }}" class="logo d-flex align-items-center me-auto me-xl-0">
            <img src="{{ asset('assets/images/logo_govt.png') }}" alt="Heritage Respository">
        </a> --}}

        <nav id="navmenu" class="navmenu" style="background-color: #073c6d; !important;">
            @if (!request()->routeIs('industry-registration') && !request()->routeIs('candidate-registration'))
                <ul>
                    <li><a href="{{ config('app.url') }}" class="{{ $home }} fw-bold"
                            style="color: #ffff !important; font-family: verdana;">Home</a></li>
                    {{-- <li><a href="{{ route('underconstruction') }}" class="{{ $places }}">Places</a></li>
                    <li><a href="{{ route('underconstruction') }}">Resources</a></li> --}}
                    <li class="dropdown"><a href="#" class="fw-bold"
                            style="color: #ffff !important; font-family: verdana;"><span>About
                                Us</span><i class="bi bi-chevron-down toggle-dropdown fw-bold"></i></a>
                        <ul>
                            <li><a href="{{ route('about') }}" style="font-family: verdana;" class="dropdown-item">About The
                                    Department</a>
                            </li>
                            {{-- <li><a href="{{ route('minister-in-charge') }}">Minister of State( IC)</a></li>
                            <li><a href="{{ route('addtional-chief-secretary') }}">Additional Chief Secretary</a></li>
                            <li><a href="{{ route('key-officials') }}">Key Officials</a></li> --}}
                            <li><a href="{{ route('organization-structure') }}" style="font-family: verdana;"
                                    class="dropdown-item">Organogram</a>
                            </li>
                            {{-- <li><a href="{{ route('our-mission') }}">Our Mission & Vision</a></li> --}}
                        </ul>
                    </li>
                    <li class="dropdown"><a href="#" style="color: #ffff !important; font-family: verdana;"
                            class="fw-bold"><span>Verticals</span><i
                                class="bi bi-chevron-down toggle-dropdown fw-bold"></i></a>
                        <ul>
                            <li><a href="https://polytechnic.wbtetsd.gov.in/" target="_blank" style="font-family: verdana;"
                                    class="dropdown-item">DTET</a></li>
                            <li><a href="https://iti.wb.gov.in/" target="_blank" style="font-family: verdana;"
                                    class="dropdown-item">DIT</a></li>
                            <li><a href="https://dvet.wb.gov.in/" target="_blank" style="font-family: verdana;"
                                    class="dropdown-item">DVET</a>
                            </li>

                        </ul>
                    </li>
                    <li class="dropdown"><a href="#" style="color: #ffff !important; font-family: verdana;"
                            class="fw-bold"><span>Parastatals</span><i
                                class="bi bi-chevron-down toggle-dropdown fw-bold"></i></a>
                        <ul>
                            <li><a href="https://scvtwb.in/" target="_blank" style="font-family: verdana;"
                                    class="dropdown-item">WBSCVT</a></li>
                            <li><a href="https://sctvesd.wb.gov.in/" target="_blank" style="font-family: verdana;"
                                    class="dropdown-item">WBSCTEVSD</a></li>
                            <li><a href="https://www.pbssd.gov.in/" target="_blank" style="font-family: verdana;"
                                    class="dropdown-item">PBSSD</a>
                            </li>
                        </ul>
                    </li>
                    <li><a href="{{ route('schemes') }}" style="color: #ffff !important;" class="fw-bold"
                            style="font-family: verdana;">Schemes</a></li>

                    <li class="dropdown"><a href="{{ route('act-rules-notifications') }}" style="color: #ffff !important;"
                            class="fw-bold" style="font-family: verdana;"><span>Acts, Rules and
                                Notifications</span><i class="bi bi-chevron-down toggle-dropdown fw-bold"></i></a>
                        <ul>
                            <li><a href="{{ route('notices') }}" style="font-family: verdana;" class="dropdown-item">Gazette
                                    Notification</a></li>
                            <li><a href="{{ route('notice-lists') }}" style="font-family: verdana;" class="dropdown-item">
                                    Notices</a></li>
                        </ul>
                    </li>
                    <li class="dropdown"><a href="#" class="fw-bold"
                            style="color: #ffff !important; font-family: verdana;"><span>Documents</span><i
                                class="bi bi-chevron-down toggle-dropdown fw-bold"></i></a>
                        <ul>
                            <li><a href="{{ route('best-practices') }}" style="font-family: verdana;"
                                    class="dropdown-item">Best Practices</a>
                            </li>
                            <li><a href="{{ route('policies') }}" style="font-family: verdana;" class="dropdown-item">Policy
                                    Document</a></li>
                            <li><a href="{{ route('achievement') }}" style="font-family: verdana;"
                                    class="dropdown-item">Achievements</a></li>
                            <li><a href="{{ route('bgbs') }}" style="font-family: verdana;" class="dropdown-item">BGBS</a>
                            </li>
                        </ul>
                    </li>
                    <li><a href="{{ route('orders') }}" style="color: #ffff !important; font-family: verdana;"
                            class="fw-bold">Circular/
                            Order</a></li>
                    <li class="dropdown"><a href="#" style="color: #ffff !important; font-family: verdana;"
                            class="fw-bold"><span>Events</span><i
                                class="bi bi-chevron-down toggle-dropdown fw-bold"></i></a>
                        <ul>
                            <li><a href="{{ route('earlier-events') }}" style="font-family: verdana;"
                                    class="dropdown-item">Earlier Events</a>
                            </li>
                            <li><a href="{{ route('upcoming-events') }}" style="font-family: verdana;"
                                    class="dropdown-item">Upcoming
                                    Events</a></li>
                        </ul>
                    </li>
                    {{-- <li><a href="https://www.pbssd.gov.in/employer/" target="_blank">Rozgar Sewa</a></li> --}}
                    {{-- <li><a href="https://tetsd.wb.gov.in/heritage/" target="_blank" style="color: #ffff !important;"
                            class="fw-bold">Heritage Repository</a></li> --}}
                    {{-- <li class="dropdown"><a href="{{ route('underconstruction') }}"><span>Directorate</span><i
                                class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li class="dropdown"><a href="{{ route('underconstruction') }}"><span>Technical Education &amp;
                                        Training</span><i class="bi bi-chevron-down toggle-dropdown"></i></a>
                                <ul>
                                    <li><a href="{{ route('underconstruction') }}">Directorate of Technical Education &
                                            Training</a></li>
                                    <li><a href="{{ route('underconstruction') }}">Diploma Institutes (Eng. &
                                            Tech./Arch./Pharma)</a></li>
                                </ul>
                            </li>
                            <li class="dropdown"><a href="{{ route('underconstruction') }}"><span>Industrial
                                        Training</span><i class="bi bi-chevron-down toggle-dropdown"></i></a>
                                <ul>
                                    <li><a href="{{ route('underconstruction') }}">Directorate of Industrial Training</a>
                                    </li>
                                    <li><a href="{{ route('underconstruction') }}">Industrial Training Institute</a></li>
                                </ul>
                            </li>
                            <li class="dropdown"><a href="{{ route('underconstruction') }}"><span>Vocational Education
                                        &amp;
                                        Training</span><i class="bi bi-chevron-down toggle-dropdown"></i></a>
                                <ul>
                                    <li><a href="{{ route('underconstruction') }}">Directorate of Vocational Education &
                                            Training</a>
                                    </li>
                                    <li><a href="{{ route('underconstruction') }}">Govt. of India Sponsored Scheme</a></li>
                                    <li><a href="{{ route('underconstruction') }}">State Grantee Vocational Education &
                                            Training Centres</a></li>
                                </ul>
                            </li>
                        </ul>

                    </li>
                    <li class="dropdown"><a href="{{ route('underconstruction') }}"><span>Skill Development</span><i
                                class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="http://pbssd.gov.in/" target="_blank">PBSSD</a>
                            </li>
                        </ul>
                    </li>
                    <li class="dropdown"><a href="{{ route('underconstruction') }}"><span>Activity & Events</span><i
                                class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="{{ route('underconstruction') }}">Activity & Events</a>
                            </li>
                            <li><a href="{{ route('underconstruction') }}">Photo Gallery</a>
                            </li>
                            <li><a href="{{ route('underconstruction') }}">Video Gallery</a>
                            </li>
                            <li><a href="{{ route('underconstruction') }}">Logos</a>
                            </li>
                            <li><a href="{{ route('underconstruction') }}">MoUs</a>
                            </li>
                        </ul>
                    </li>
                    <li><a href="{{ route('underconstruction') }}">Councils</a></li>
                    <li class="dropdown"><a href="{{ route('underconstruction') }}"><span>Placement</span><i
                                class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="{{ route('underconstruction') }}">Recent Placement Data</a>
                            </li>
                            <li><a href="{{ route('underconstruction') }}">Ensuing Placement Drive</a>
                            </li>
                        </ul>
                    </li> --}}
                    {{-- <li><a href="{{ route('underconstruction') }}">Role Models</a></li> --}}
                    {{-- <li><a href="{{ route('underconstruction') }}"
                            style="color: #ffff !important; font-family: bandra;" class="fw-bold">Helpline</a></li> --}}
                    {{-- <li><a href="{{ route('underconstruction') }}"
                            style="color: #ffff !important; font-family: bandra;" class="fw-bold">Contact
                            Us</a></li> --}}
                    <li class="dropdown"><a href="#" style="color: #ffff !important; font-family: verdana;"
                            class="fw-bold"><span>Contact Us</span><i
                                class="bi bi-chevron-down toggle-dropdown fw-bold"></i></a>
                        <ul>
                            <li><a href="{{ route('contact-us') }}" target="_blank" style="font-family: verdana;"
                                    class="dropdown-item">Contact Us</a></li>
                            <li><a href="#" target="_blank" style="font-family: verdana;" class="dropdown-item">Helpline</a>
                            </li>
                        </ul>
                    </li>
                    <li><a href="{{ route('login') }}" style="color: #ffff !important; font-family: verdana;"
                            class="fw-bold">Login</a></li>
                </ul>
            @endif
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        {{-- <div class="header-social-links">
            <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
            <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
            <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
            <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
        </div> --}}

    </div>
</header>