@extends('layouts.default')
@section('title', 'About | Department of Technical Education Training and Skill Development')
@section('content')
    <div class="page-title">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0" style="font-family: verdana;">About The Department</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ config('app.url') }}" style="font-family: verdana;">Home</a></li>
                    <li class="current" style="font-family: verdana;">About The Department</li>
                </ol>
            </nav>
        </div>
    </div><!-- End Page Title -->
    <section id="places" class="about section">
        <div class="container">
            <div class="row">
                <div class="welcome_txt inner_content_right_section">
                    <h2 style="font-family: verdana;">About The Department</h2>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <h3 style="font-family: verdana;">
                            Department of Technical Education,
                            Training and Skill Development<br> Government Of West Bengal
                        </h3>
                    </div>
                    <div class="col-md-5 col-sm-12 col-xs-12">
                        <img class="welcome_txt_image" src="{{ env('APP_URL') . 'assets/images/about_img_new.jpg' }}"
                            alt="Electronics Lab">
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <p class="welcome_txt_top_para" style="font-family: verdana;">The Technical Education, Training
                            &amp;
                            Skill Development
                            (TET&amp;SD) Department is the nodal department for all the skill development interventions of
                            the Government of West Bengal. All the skilling interventions of other departments are
                            channelized through the TET&amp;SD Development.</p>
                        <p class="welcome_txt_top_para" style="font-family: verdana;">A 3-tier model of skilling is being
                            adopted by the department with
                            vocational training centers at the panchayat level leading to a vertical integration possibility
                            to an ITI at the block level and on to Polytechnic Institute at the sub divisional level which
                            are being benchmarked. The state is also trying to set up Centres of Excellence (COEs) in
                            collaboration with industry as well as Industry associations in sectors/areas having high
                            employment potential.</p>

                        <p class="welcome_txt_top_para" style="font-family: verdana;">While the TET &amp;SD Development
                            through its Directorates and
                            Councils supervises 278 ITIs, 183 polytechnics and around 2613 vocational training centers
                            operating all over the state, it also provides requisite support for short term skill
                            Development. The annual target of skilling in the state would be around 6 lakh youths under the
                            institutional and non-institutional mode.
                        </p>
                    </div>

                        <div class="col-12 mb-2">
							<div class="card official-card h-100">
								<div class="card-header text-center p-2" style="background: linear-gradient(119.54deg, #FF9933, #FFCC66);">
									<h6 class="mb-0 fw-bold" style="font-size:0.9rem; color:#b35400;">Hon'ble Cabinet Minister</h6>
								</div>
								<div class="card-body text-center p-2 d-flex flex-column justify-content-center">
									<h5 class="fw-bold mb-1" style="font-size:1rem; color: #b35400;">Shri Jagannath Chattopadhyay</h5>
									<small class="text-muted" style="font-size:0.9rem; font-family: verdana;">
										Dept of Higher Education &amp; TETSD
									</small>
								</div>
							</div>
						</div>

                        <div class="col-12 mb-2">
							<div class="card official-card h-100">
								<div class="card-header text-center p-2" style="background: linear-gradient(119.54deg, #FF9933, #FFCC66);">
									<h6 class="mb-0 fw-bold" style="font-size:0.9rem; color:#b35400;">Hon'ble Minister of State</h6>
								</div>
								<div class="card-body text-center p-2 d-flex flex-column justify-content-center">
									<h5 class="fw-bold mb-1" style="font-size:1rem; color: #b35400;">Dr. Hare Krishna Bera</h5>
									<small class="text-muted" style="font-size:0.9rem; font-family: verdana;">
										Dept of Higher Education &amp; TETSD
									</small>
								</div>
							</div>
						</div>
                        
                        <div class="col-12 mb-2">
							<div class="card official-card h-100">
								<div class="card-header text-center p-2" style="background: linear-gradient(119.54deg, #FF9933, #FFCC66);">
									<h6 class="mb-0 fw-bold" style="font-size:0.9rem; color:#b35400;">Principal Secretary</h6>
								</div>
								<div class="card-body text-center p-2 d-flex flex-column justify-content-center">
									<h5 class="fw-bold mb-1" style="font-size:1rem; color: #b35400;">Shri Rajeev Kumar, IAS</h5>
									<small class="text-muted" style="font-size:0.9rem; font-family: verdana;">
										TETSD Department
									</small>
								</div>
							</div>
						</div>

                </div>
            </div>
        </div>
    </section>
@endsection
