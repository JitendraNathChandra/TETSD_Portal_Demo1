@extends('layouts.default')
@section('title', 'Contact Us Department of Technical Education Training and Skill Development')
@section('content')
    <style>
        .welcome_txt {
            float: left;
            width: 100%;
        }

        .welcome_txt p.welcome_txt_top_para {
            color: #1e1e1e;
            /* font-size: larger; */
            line-height: 21px;
            margin-bottom: 10px;
            /* font-family: verdana; */
            font-size: 14px;
        }
    </style>
    <div class="page-title">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0" style="font-family: verdana;">Contact Us</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ config('app.url') }}" style="font-family: verdana;">Home</a></li>
                    <li class="current" style="font-family: verdana;">Contact Us</li>
                </ol>
            </nav>
        </div>
    </div><!-- End Page Title -->
    <section id="places" class="about section">
        <div class="container">
            <div class="row">
                <div class="welcome_txt inner_content_right_section">
                    <h2 style="font-family: verdana;">Contact Us</h2>
                    <div class="row">
                        <div class="col-md-7 col-sm-7 col-xs-7">
                            <div class="welcome_txt">
                                <p class="welcome_txt_top_para" style="font-family: verdana;">Department of Technical
                                    Education,
                                    Training & Skill Development, Government of West Bengal.</p>
                                <p class="welcome_txt_top_para" style="font-family: verdana;">Karigari Bhawan.</p>

                                <p class="welcome_txt_top_para" style="font-family: verdana;">Plot No. B-7, AA-III, 2nd
                                    Floor,
                                </p>
                                <p class="welcome_txt_top_para" style="font-family: verdana;">Newtown, Rajarhat, Kolkata,
                                    West
                                    Bengal 700160
                                </p>
                                <p class="welcome_txt_top_para" style="font-family: verdana;">For any technical assistance,
                                    please
                                    contact <i class="fa fa-envelope"></i> support.tetsd-wb@gov.in
                                </p>
                                <p class="welcome_txt_top_para" style="font-family: verdana;"><i class="fa fa-phone"></i>
                                    +91-8697476496 (Administrative Help Desk)<br> (During working days, 10:00 - 17:00 Hrs)
                                </p>
                                <p class="welcome_txt_top_para" style="font-family: verdana;"><i class="fa fa-phone"></i>
                                    +91-6291620956 (Technical Help Desk)<br> (During working days, 10:00 - 17:00 Hrs)
                                </p>
                            </div>
                        </div>
                        <div class="col-md-5 col-sm-12 col-xs-12" style="">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d29474.330629652723!2d88.49068616242674!3d22.568204799243095!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xd3e7ca57151ca868!2sKolkata+Karigori+Bhavan!5e0!3m2!1sen!2sin!4v1519112130427"
                                width="520" height="300" frameborder="0" style="border:0" allowfullscreen=""></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
