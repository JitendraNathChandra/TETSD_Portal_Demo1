@extends('layouts.default')
@section('title', 'Organization Structure || Department of Technical Education Training and Skill Development')
@section('content')
    <div class="page-title">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0" style="font-family: bandra;">Organization Structure</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ config('app.url') }}" style="font-family: bandra;">Home</a></li>
                    <li style="font-family: bandra;">About Us</li>
                    <li class="current" style="font-family: bandra;">Organization Structure</li>
                </ol>
            </nav>
        </div>
    </div><!-- End Page Title -->
    <section id="places" class="about section">
        <div class="container">
            <div class="row">
                <div class="inner_content_right_section">
                    <div class="organization_structure_new">
                        <ul class="nav nav-tabs">
                            <li class="active"><a data-toggle="tab" style="font-family: bandra;" href="#chart"
                                    aria-expanded="false" class="selected"><span><i
                                            class="fa fa-edit"></i></span>Organization Structure Chart</a>
                            </li>
                            <li class=""><a data-toggle="tab" style="font-family: bandra;" href="#table"
                                    class="" aria-expanded="true"><span><i class="fa fa-table"></i></span>
                                    Organization Structure
                                    Table</a></li>
                        </ul>

                        <div class="tab-content">
                            <div id="chart" class="tab-pane fade in active show">
                                <img src="{{ env('APP_URL') . 'assets/images/depertment-structure.jpg' }}"
                                    alt="organization structure" class="img-responsive" width="100%" height="1200px">
                            </div>
                            <div id="table" class="tab-pane fade">

                                <div class="table-responsive">
                                    <table class="table table-bordered college_tables" id="organization_structure_table">
                                        <thead>
                                            <tr>
                                                <th class="to_upper" style="font-family: bandra;">Sl.</th>
                                                <th class="to_upper" style="font-family: bandra;">Designation</th>
                                                <th class="to_upper" style="font-family: bandra;">Code</th>
                                                <th class="to_upper" style="font-family: bandra;">Rank</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td width="5%" class="to_upper" style="font-family: bandra;">1</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">Minister Of
                                                    State( Independent Charge)
                                                </td>
                                                <td width="25%" class="to_upper" style="font-family: bandra;">MOSIC</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">Minister of
                                                    State( Independent Charge)
                                                </td>
                                            </tr>
                                            <tr>
                                                <td width="5%" class="to_upper" style="font-family: bandra;">2</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">PRINCIPAL
                                                    SECRETARY</td>
                                                <td width="25%" class="to_upper" style="font-family: bandra;">PrSECY</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">Principal
                                                    Secretary</td>
                                            </tr>
                                            <tr>
                                                <td width="5%" class="to_upper" style="font-family: bandra;">3</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">ADDITIONAL
                                                    SECRETARY</td>
                                                <td width="25%" class="to_upper" style="font-family: bandra;">ADS</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">Additional
                                                    Sectetary</td>
                                            </tr>
                                            <tr>
                                                <td width="5%" class="to_upper" style="font-family: bandra;">4</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">
                                                    COMMISSIONER</td>
                                                <td width="25%" class="to_upper" style="font-family: bandra;">COMM</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">
                                                    Commissioner</td>
                                            </tr>
                                            <tr>
                                                <td width="5%" class="to_upper" style="font-family: bandra;">5</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">JOINT
                                                    SECRETARY</td>
                                                <td width="25%" class="to_upper" style="font-family: bandra;">JS</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">Joint
                                                    Secretary</td>
                                            </tr>
                                            <tr>
                                                <td width="5%" class="to_upper" style="font-family: bandra;">6</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">DEPUTY
                                                    SECRETARY </td>
                                                <td width="25%" class="to_upper" style="font-family: bandra;">DS</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">Deputy
                                                    Secretary</td>
                                            </tr>
                                            <tr>
                                                <td width="5%" class="to_upper" style="font-family: bandra;">7</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">
                                                    ASSISTANT SECRETARY</td>
                                                <td width="25%" class="to_upper" style="font-family: bandra;">AS</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">
                                                    Assistant Secretary</td>
                                            </tr>
                                            <tr>
                                                <td width="5%" class="to_upper" style="font-family: bandra;">8</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">OFFICER
                                                    ON SPECIAL DUTY</td>
                                                <td width="25%" class="to_upper" style="font-family: bandra;">OSD</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">Officer
                                                    on Spl. Duty</td>
                                            </tr>
                                            <tr>
                                                <td width="5%" class="to_upper" style="font-family: bandra;">9</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">
                                                    REGISTRAR CUM DRAWING AND DISBURSING
                                                    OFFICER</td>
                                                <td width="25%" class="to_upper" style="font-family: bandra;">REGR
                                                </td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">
                                                    Registrar</td>
                                            </tr>
                                            <tr>
                                                <td width="5%" class="to_upper" style="font-family: bandra;">10</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">SECTION
                                                    OFFICER</td>
                                                <td width="25%" class="to_upper" style="font-family: bandra;">SO</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">Section
                                                    Officer</td>
                                            </tr>
                                            <tr>
                                                <td width="5%" class="to_upper" style="font-family: bandra;">11</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">HEAD
                                                    ASSISTANT</td>
                                                <td width="25%" class="to_upper" style="font-family: bandra;">HA</td>
                                                <td width="35%" class="to_upper" style="font-family: bandra;">Head
                                                    Assistant</td>
                                            </tr>


                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
