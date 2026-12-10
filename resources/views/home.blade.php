@extends('layouts.default')
@section('title', 'Home')
@section('content')
    <style>
        .custom_notice {
            background: #fff;
            padding-top: 20px;
        }

        a {
            transition: all 0.2sease;
            text-decoration: none;
        }

        a {
            color: #337ab7;
            text-decoration: none;
        }

        .panel-default {
            border-color: #ddd !important;
        }

        .panel {
            margin-bottom: 20px;
            background-color: #fff;
            border: 1px solid transparent;
            border-radius: 4px;
            -webkit-box-shadow: 0 1px 1px rgba(0, 0, 0, .05);
            box-shadow: 0 1px 1px rgba(0, 0, 0, .05);
        }

        .panel-default>.panel-heading {
            color: #333;
            background-color: #f5f5f5;
            border-color: #ddd;
        }

        .panel-heading {
            padding: 10px 15px;
            border-bottom: 1px solid transparent;
            border-top-left-radius: 3px;
            border-top-right-radius: 3px;
        }

        .text-center {
            text-align: center;
        }

        @media (min-width: 768px) {
            .col-md-1 {
                flex: 0 0 auto;
                width: 1.33333333%;
            }
        }

        .section-title-imp h2:after {
            content: "";
            position: absolute;
            display: block;
            width: 50px;
            height: 3px;
            background: var(--accent-color);
            left: 0;
            right: 0;
            bottom: 0;
            margin: auto;
        }

        .title {
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
            color: #098ade;
            text-transform: uppercase;
            font-family: verdana;
        }
    </style>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            //$('#casteCategoryModal').modal('show');
        });
    </script>
    <!-- Slider Section -->
    <section id="slider" class="slider section dark-background">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="swiper init-swiper">

                <script type="application/json" class="swiper-config">
                                                                                                                                                                                                                          {
                                                                                                                                                                                                                            "loop": true,
                                                                                                                                                                                                                            "speed": 600,
                                                                                                                                                                                                                            "autoplay": {
                                                                                                                                                                                                                              "delay": 7000
                                                                                                                                                                                                                            },
                                                                                                                                                                                                                            "slidesPerView": "auto",
                                                                                                                                                                                                                            "centeredSlides": true,
                                                                                                                                                                                                                            "pagination": {
                                                                                                                                                                                                                              "el": ".swiper-pagination",
                                                                                                                                                                                                                              "type": "bullets",
                                                                                                                                                                                                                              "clickable": true
                                                                                                                                                                                                                            },
                                                                                                                                                                                                                            "navigation": {
                                                                                                                                                                                                                              "nextEl": ".swiper-button-next",
                                                                                                                                                                                                                              "prevEl": ".swiper-button-prev"
                                                                                                                                                                                                                            }
                                                                                                                                                                                                                          }
                                                                                                                                                                                                                        </script>

                <div class="swiper-wrapper">



                    <div class="swiper-slide"
                        style="background-image: url('{{ env('APP_URL') . 'assets/images/PMIS Banner.jpg' }}');">
                        <a href="https://mybharat.gov.in/" target="_blank"
                            style="position: absolute; inset: 0; z-index: 2;"></a>
                        <div class="content">
                            <h2><a href="#"></a></h2>
                            {{-- <p>Vocational Education and Training programme at VIII + level (6 months’ duration) and at
                                X+2
                                level (2 years’ duration) are offered through different vocational Training Centres (VTCs).
                            </p> --}}
                        </div>
                    </div>
                    <?php if (sizeof($bgbs) > 0) {
        foreach ($bgbs as $val) {    
                                                                                                                                                                                                                                    ?>
                    <div class="swiper-slide" style="background-image: url('{{ env('APP_URL') . $val->doc_name }}');">
                        <a href="https://tetsd.wb.gov.in/tetsd/bgbs" target="_blank"
                            style="position: absolute; inset: 0; z-index: 2;"></a>
                        <div class="content">
                            <h2><a href="#"></a></h2>
                        </div>
                    </div>
                    <?php    }
    } else { ?>
                    <!--<div class="swiper-slide"
                            style="background-image: url('{{ env('APP_URL') . 'assets/images/third-slide-banner.jpeg' }}');">
                            <a href="https://tetsd.wb.gov.in/tetsd/bgbs" target="_blank"
                                style="position: absolute; inset: 0; z-index: 2;"></a>
                            <div class="content">
                                <h2><a href="#"></a></h2>
                            </div>
                        </div>-->
                    <?php } ?>
                    <div class="swiper-slide"
                        style="background-image: url('{{ env('APP_URL') . 'assets/images/third-slide-banner.jpeg' }}');">
                        {{-- <a href="https://tetsd.wb.gov.in/tetsd/bgbs"
                            style="position: absolute; inset: 0; z-index: 2;"></a> --}}
                        <div class="content">
                            <h2><a href="#"></a></h2>
                            {{-- <p>Vocational Education and Training programme at VIII + level (6 months’ duration) and at
                                X+2
                                level (2 years’ duration) are offered through different vocational Training Centres (VTCs).
                            </p> --}}
                        </div>
                    </div>

    <?php
    if (sizeof($active_jobfair) > 0) { 
                                                                                                                                                                                                                ?>
    <section id="culture-category" class="culture-category section about_heritage">
        <div class="pbssd_news" style="background-color: #91328b; color: white; margin-bottom: 8px; height: 7%;">
            <div class="container-fluid">
                <div class="row">
                    <marquee behavior="scroll" scroll="continuous" onmouseover="stop();" onmouseout="start();">
                        <span class="what_new_scroll"></span>
                        <div class="marquee-scroll noDecortino"
                            style="margin-top:5px; margin-bottom: 5px; border-radius: 10px;">
                            <h4 style="margin-bottom:0; padding-top: 0px; font-family: verdana; color: #fff;">Upcoming Job
                                Fair/Apprenticeship Mela : <?php    foreach ($active_jobfair as $job) {
            echo $job->jobfair_date . ', ' . $job->college_name . ' || ';
        } ?></h4>
                        </div>
                    </marquee>
                </div>
            </div>
        </div>
    </section>
    <?php  }    ?>
    <section id="culture-category" class="culture-category section about_heritage">
        <div class="pbssd_news" style="background-color: #91328b; color: white; margin-bottom: 8px; height: 7%;">
            <div class="container-fluid">


    <section id="culture-category" class="culture-category section about_heritage">
        <div class="custom_notice">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="panel panel-default" style="height: 160px;">
                            <div class="panel-heading text-center">
                                <h4 class="trainee-bg" style="background-color : #025e9b;"><a
                                        href="https://admission-tetsd.wb.gov.in/" target="_blank"
                                        style="font-family: verdana; color: #fff;">Common Admission</a></h4>
                            </div>
                            <div class="panel-body text-center"><a href="https://admission-tetsd.wb.gov.in/"
                                    target="_blank"><img style="height:90px;"
                                        src="{{ env('APP_URL') . '/assets/images/logo-2.png' }}" alt="rti"></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="panel panel-default" style="height: 160px;">
                            <div class="panel-heading text-center">
                                <h4 class="trainee-bg" style="background-color: #068711;"><a
                                        href="https://pbssd.gov.in/apprenticeship/Apprenticeship_home" target="_blank"
                                        style="font-family: verdana; color: #fff;">WBAPS</a></h4>
                            </div>
                            <div class="panel-body text-center"><a
                                    href="https://pbssd.gov.in/apprenticeship/Apprenticeship_home" target="_blank">
                                    <img style="height : 95px;" src="{{ env('APP_URL') . '/assets/images/logo-2.png' }}"
                                        alt="rti">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="panel panel-default" style="height: 160px;">
                            <div class="panel-heading text-center">
                                <h4 class="trainee-bg" style="background-color : #58b0cf"><a
                                        href="https://amarkarmadisha.wb.gov.in/" target="_blank"
                                        style="font-family: verdana; color: #fff;">Amar Karmadisha</a></h4>
                            </div>
                            <div class="panel-body text-center"><a href="https://amarkarmadisha.wb.gov.in/"
                                    target="_blank"><img style="height:100px;"
                                        src="{{ env('APP_URL') . '/assets/images/karmadisha_logo_1.jpeg' }}" alt="rti"></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="panel panel-default" style="height: 160px;">
                            <div class="panel-heading text-center">
                                <h4 class="trainee-bg"><a href="https://tetsd.wb.gov.in/tetsd/industry-registration"
                                        target="_blank" style="font-family: verdana; color: #fff;">Industry
                                        Registration</a></h4>
                            </div>
                            <div class="panel-body text-center"><a
                                    href="https://tetsd.wb.gov.in/tetsd/industry-registration" target="_blank"><img
                                        style="height:90px;" src="{{ env('APP_URL') . '/assets/images/logo-2.png' }}"
                                        alt="rti"></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="panel panel-default" style="height: 160px;">
                            <div class="panel-heading text-center">
                                <h4 class="" style="background-color: rgba(253, 183, 19, 1)"><a
                                        href="https://tetsd.wb.gov.in/rojgar_sewa/" target="_blank"
                                        style="font-family: verdana; color: #fff;">Rojgar Sewa</a></h4>
                            </div>
                            <div class="panel-body text-center"><a href="https://tetsd.wb.gov.in/rojgar_sewa/"
                                    target="_blank"><img style="height:90px;"
                                        src="{{ env('APP_URL') . '/assets/images/logo-2.png' }}" alt="notice board"></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="panel panel-default" style="height: 160px;">
                            <div class="panel-heading text-center">
                                <h4 class="" style="background-color: rgba(235, 28, 45, 1);"><a
                                        href="https://tetsd.wb.gov.in/rojgar_sewa/entreprenuership_development/entrenuership_application"
                                        target="_blank" style="font-family: verdana; color: #fff;">EDP</a></h4>
                            </div>
                            <div class="panel-body text-center"><a
                                    href="https://tetsd.wb.gov.in/rojgar_sewa/entreprenuership_development/entrenuership_application"
                                    target="_blank"><img style="height:90px;"
                                        src="{{ env('APP_URL') . '/assets/images/logo-2.png' }}" alt="rti"></a>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="col-md-3">
                        <div class="panel panel-default">
                            <div class="panel-heading text-center">
                                <h4 class="partner-bg"><a href="#" style="font-family: verdana; color: #ffff;">Notice</a>
                                </h4>
                            </div>
                            <div class="panel-body text-center"><a href="#"><img
                                        src="{{ env('APP_URL') . '/assets/images/notice_board.png' }}"
                                        alt="notification"></a></div>
                        </div>
                    </div> --}}

                    <div class="col-md-4">
                        <div class="panel panel-default" style="height: 160px;">
                            <div class="panel-heading text-center">
                                <h4 class="" style="background-color: rgba(0, 174, 217, 1);"><a href="https://pbssd.gov.in/"
                                        target="_blank" style="font-family: verdana; color: #fff;">PBSSD</a></h4>
                            </div>
                            <!-- <div class="panel-body text-center"><a href="https://pbssd.gov.in/" target="_blank"><img
                                        src="{{ env('APP_URL') . '/assets/images/logo-2.png' }}" alt="rti"
                                        height="90px;"></a>
                            </div> -->
                            <div class="panel-body text-center"><a href="https://pbssd.gov.in/" target="_blank"><img
                                        src="{{ env('APP_URL') . '/assets/images/logo-2.png' }}" alt="rti"
                                        height="90px;"></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="panel panel-default">
                            <div class="panel-heading text-center">
                                <h4 class="" style="background-color: rgba(219, 112, 18);"><a href="{{ route('tenders') }}"
                                        style="font-family: verdana; color: #fff;">Tenders
                                    </a></h4>
                            </div>
                            <div class="panel-body text-center"><a href="https://tetsd.wb.gov.in/tetsd/tenders"><img
                                        src="{{ env('APP_URL') . '/assets/images/tenders.png' }}" alt="tenders"></a>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-4">
                        <div class="panel panel-default" style="height: 160px;">
                            <div class="panel-heading text-center">
                                <h4 class="partner-bg"><a href="https://tetsd.wb.gov.in/tetsd/rti" target="_blank"
                                        style="font-family: verdana; color: #fff;">RTI</a></h4>
                            </div>
                            <div class="panel-body text-center"><a href="https://tetsd.wb.gov.in/tetsd/rti"
                                    target="_blank"><img src="{{ env('APP_URL') . '/assets/images/RTI.jpg' }}"
                                        alt="rti"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

@endsection