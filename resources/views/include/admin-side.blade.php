<div class="sidebar-main sidebar-menu-one sidebar-expand-md sidebar-color" style="height: 1000px;">
    <div class="mobile-sidebar-header d-md-none">
        <div class="header-logo">
            <a href="#"><img src="{{ env('APP_URL') . 'public/assets/images/admin/figure/admin.jpg' }}"
                    alt="logo">WBTETSD</a>
        </div>
    </div>
    <div class="sidebar-menu-content">
        <ul class="nav nav-sidebar-menu sidebar-toggle-view">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link"><i
                        class="flaticon-dashboard"></i><span>Dashboard</span></a>
            </li>
            <!-- new NM 15-12-2026 -->
            @if (Auth::check() && Auth::user()->user_type == 1)
            <li class="nav-item sidebar-nav-item">
                <a href="#" class="nav-link"><i class="flaticon-books"></i><span>Publications</span></a>
                <ul class="nav sub-group-menu">
                    <li class="nav-item">
                        <a href="{{ route('upload-publications') }}" class="nav-link"><i
                                class="fas fa-angle-right"></i>Upload
                            Publications</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('publications-list') }}" class="nav-link"><i
                                class="fas fa-angle-right"></i>List of Publications</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('upload-activity-events') }}" class="nav-link"><i
                                class="fas fa-angle-right"></i>Upload
                            Activity & Events</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('activity-events-list') }}" class="nav-link"><i
                                class="fas fa-angle-right"></i>List of Activity & Events</a>
                    </li>
                </ul>
            </li>
            <!-- NM New 15-12-2026 -->
            @endif
            <li class="nav-item sidebar-nav-item">
                <a href="#" class="nav-link"><i class="flaticon-open-book"></i><span>Notices</span></a>
                <ul class="nav sub-group-menu">
                    <li class="nav-item">
                        <a href="{{ route('upload-notices') }}" class="nav-link"><i
                                class="fas fa-angle-right"></i>Upload Notice
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('notices-list') }}" class="nav-link"><i class="fas fa-angle-right"></i>List of
                            Notices</a>
                    </li>
                </ul>
            </li>
            <!--<li class="nav-item">
                <a href="all-subject.html" class="nav-link"><i class="flaticon-open-book"></i><span>Subject</span></a>
            </li>
            <li class="nav-item">
                <a href="all-subject.html" class="nav-link"><i class="flaticon-open-book"></i><span>Subject</span></a>
            </li>
            <li class="nav-item">
                <a href="all-subject.html" class="nav-link"><i class="flaticon-open-book"></i><span>Subject</span></a>
            </li>
            <li class="nav-item">
                <a href="all-subject.html" class="nav-link"><i class="flaticon-open-book"></i><span>Subject</span></a>
            </li>
            <li class="nav-item">
                <a href="all-subject.html" class="nav-link"><i class="flaticon-open-book"></i><span>Subject</span></a>
            </li>
            <li class="nav-item">
                <a href="all-subject.html" class="nav-link"><i class="flaticon-open-book"></i><span>Subject</span></a>
            </li>
            <li class="nav-item">
                <a href="all-subject.html" class="nav-link"><i class="flaticon-open-book"></i><span>Subject</span></a>
            </li>-->

        </ul>
    </div>
</div>
