@extends('layouts.default')
@section('title', 'Earlier Events')
@section('content')
    <style>
        .activity_events_section h5 {
            color: rgb(255, 255, 255);
            font-size: 18px;
            background: rgb(241, 102, 0);
            padding: 10px;
            font-family: verdana;
        }

        .desc-border-style {
            border-style: solid;
            border-color: #f16600;
            border-width: 1px;
            color: #000000;
            font-size: 13px;
            padding: 10px 10px;
            font-family: verdana;
        }

        .fancybox-custom .fancybox-skin {
            box-shadow: 0 0 50px #222;
        }

        .desc-border-style {
            border-style: solid;
            border-color: #f16600;
            border-width: 1px;
            color: #000000;
            font-size: 13px;
            padding: 10px 10px;
        }
    </style>
    <div class="page-title">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0" style="font-family: verdana;">Earlier Events</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ config('app.url') }}" style="font-family: verdana;">Home</a></li>
                    <li class="current" style="font-family: verdana;">Earlier Events</li>
                </ol>
            </nav>
        </div>
    </div><!-- End Page Title -->
    <section id="places" class="about section">
        <div class="container">
            <div class="row">
                <div class="welcome_txt inner_content_right_section">
                    <h2 style="font-family: verdana;">Earlier Events</h2>
                    @if (count($lists) > 0)
                        @foreach ($lists as $key => $val)
                            <div>
                                <div class="col-md-12 activity_events_section"
                                    style=" border-radius: 4px;text-transform: capitalize;">
                                    <h5>{{ strtoupper($val->title) }}, Venue : {{ $val->venue_name }}, Dated :
                                        {{ date('d F, Y', strtotime($val->event_date)) }}</h5>
                                </div>
                                <div class="col-md-12"
                                    style=" border-radius: 4px;text-transform: capitalize; margin-top:-20px;">
                                    <h4 class="desc-border-style">{{ $val->description }}</h4>
                                </div>
                                <div class="row">
                                    @foreach ($val->activities as $k => $v)
                                        <div class="col-md-4">
                                            <div class="" style="text-align: center;margin-bottom: 20px;">
                                                @if ($v->encoded_status == 1)
                            <img src="data:{{ strtolower(pathinfo($v->doc_name, PATHINFO_EXTENSION)) == 'jpg' || strtolower(pathinfo($v->doc_name, PATHINFO_EXTENSION)) == 'jpeg' ? 'image/jpeg' : 'image/' . strtolower(pathinfo($v->doc_name, PATHINFO_EXTENSION)) }};base64,{{ $v->file_base64 }}"
         style="height: 185px;width:375px;">
                            @else
                                                <img
                                                    class="activity_image" src="{{ url('activity-file/'.$v->doc_name) }}"
                                                    alt="{{ $v->caption }}" style="height: 185px;width:375px;">
                                                    @endif
                                            </div>
                                            <div class="col-md-12"
                                                style="overflow: hidden;text-transform:capitalize; text-align:justify;font-size: 11px;background-color: #dedede;border-radius: 4px; margin-top: -15px;margin-bottom: 10px;height:50px;line-height: 130%; font-family: verdana;">
                                                {{ $v->caption }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @else
                        <h4 class="text-center" style="font-family: verdana;">No Data Found</h4>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
