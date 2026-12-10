@extends('layouts.default')
@section('title', 'Gazette Notification')
@section('content')
    <div class="page-title">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0" style="font-family: verdana;">Gazette Notification</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ config('app.url') }}" style="font-family: verdana;">Home</a></li>
                    <li class="current" style="font-family: verdana;">Gazette Notification</li>
                </ol>
            </nav>
        </div>
    </div><!-- End Page Title -->
    <section id="places" class="about section">
        <div class="container">
            <div class="row">
                <div class="welcome_txt inner_content_right_section">
                    <h2 style="font-family: verdana;">Gazette Notification</h2>
                    @if (count($lists) > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="font">SL</th>
                                        <th class="font">Date</th>
                                        <th class="font">Subject</th>
                                        <th class="font">Download PDF</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($lists as $key => $row)
                                        <tr>
                                            <td class="font">{{ $key + 1 }}</td>
                                            <td class="font">{{ $row->publish_date }}</td>
                                            <td class="font">{{ $row->description }}</td>
                                            <td width="5%" class="font">
                                                @if ($row->encoded_status == 1)
                                                    <a href="{{ route('documents.decode', encrypt($row->id)) }}"
                                                    target="_blank"
                                                    class="btn btn-primary">
                                                        PDF
                                                    </a>
                                                @else
                                                <a
                                                    href="{{ url('uploads/' . basename($row->doc_name)) }}" target="_blank"
                                                    class="btn btn-primary">PDF</a>
                                                @endif    
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- Pagination Info -->
                        <div class="d-flex justify-content-between align-items-center" style="font-family: verdana;">
                            <p>
                                Showing page <strong>{{ $lists->currentPage() }}</strong> of
                                <strong>{{ $lists->lastPage() }}</strong>
                                (Total Records: <strong>{{ $lists->total() }}</strong>)
                            </p>
                        </div>

                        <!-- Pagination Links with First & Last Page -->
                        <div class="d-flex justify-content-center" style="font-family: verdana;">
                            <!-- First Page Link -->
                            @if (!$lists->onFirstPage())
                                <a href="{{ $lists->url(1) }}" class="btn btn-primary mx-1">First (1)</a>
                            @endif

                            <!-- Previous Page Link -->
                            @if ($lists->previousPageUrl())
                                <a href="{{ $lists->previousPageUrl() }}" class="btn btn-secondary mx-1">Previous</a>
                            @endif

                            <!-- Page Numbers -->
                            @for ($i = 1; $i <= min(10, $lists->lastPage()); $i++)
                                <a href="{{ $lists->url($i) }}"
                                    class="btn {{ $i == $lists->currentPage() ? 'btn-dark' : 'btn-light' }} mx-1">
                                    {{ $i }}
                                </a>
                            @endfor

                            <!-- Next Page Link -->
                            @if ($lists->nextPageUrl())
                                <a href="{{ $lists->nextPageUrl() }}" class="btn btn-secondary mx-1">Next</a>
                            @endif

                            <!-- Last Page Link -->
                            @if ($lists->hasMorePages())
                                <a href="{{ $lists->url($lists->lastPage()) }}" class="btn btn-primary mx-1">
                                    Last ({{ $lists->lastPage() }})
                                </a>
                            @endif
                        </div>
                    @else
                        <h4 class="text-center" style="font-family: verdana;">No Data Found</h4>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
