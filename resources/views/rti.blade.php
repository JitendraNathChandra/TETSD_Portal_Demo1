@extends('layouts.default')
@section('title', 'RTI')
@section('content')
    <div class="page-title">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">RTI</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ config('app.url') }}">Home</a></li>
                    <li class="current">RTI</li>
                </ol>
            </nav>
        </div>
    </div><!-- End Page Title -->
    <section id="places" class="about section">
        <div class="container">
            <div class="row">
                <div class="welcome_txt inner_content_right_section">
                    <h2>RTI</h2>
                    {{-- @if (count($lists) > 0) --}}
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Date</th>
                                    <th>Subject</th>
                                    <th>Download PDF</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- @foreach ($lists as $key => $row) --}}
                                <!-- <tr>
                                    <td class="font">1</td>
                                    <td class="font">29-11-2024</td>
                                    <td class="font">Directory of officers and employees</td>
                                    <td width="5%" class="font"><a
                                            href="{{ env('APP_URL') . 'assets/images/1733802175.pdf' }}"
                                            target="_blank" class="btn btn-primary">PDF</a>
                                    </td>
                                </tr> -->
                                <tr>
                                    <td class="font">1</td>
                                    <td class="font">13-05-2022</td>
                                    <td class="font">The particulars of organizations & functions</td>
                                    <td width="5%" class="font"><a
                                            href="{{ env('APP_URL') . 'assets/images/1652442608.pdf' }}"
                                            target="_blank" class="btn btn-primary">PDF</a>
                                    </td>
                                </tr>
                                {{-- @endforeach --}}
                            </tbody>
                        </table>
                    </div>



                    {{-- @else --}}
                    {{-- <h4 class="text-center">No Data Found</h4> --}}
                    {{-- @endif --}}
                </div>
            </div>
        </div>
    </section>
@endsection
