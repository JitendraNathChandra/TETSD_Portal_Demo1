@extends('layouts.admin-default')
@section('title', 'Activity Events Lists')
@section('content')
    <!-- Breadcubs Area Start Here -->
    <div class="breadcrumbs-area">
        <h3>Activity Events Lists</h3>
        <ul>
            <li>
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li>Activity Events Lists</li>
        </ul>
    </div>
    <!-- Breadcubs Area End Here -->
    <div class="card height-auto">
        <div class="card-body">
            <div class="heading-layout1">
                <div class="item-title">
                    <h3>Activity Events Lists</h3>
                </div>
            </div>
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="alert alert-success status d-none">
                <span id="success"></span>
            </div>
            <input type="hidden" name="status_url" id="status_url" value="{{ env('APP_URL') . 'activity-change-status' }}">
            <input type="hidden" name="meta_token" id="meta_token" value="{{ csrf_token() }}">
            <div class="table-responsive mt-4">
                @if (count($lists) > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Activity/Event Title</th>
                                    {{-- <th>Title</th> --}}
                                    {{-- <th>Image</th> --}}
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($lists as $key => $row)
                                    <tr>
                                        <td>{{ $row->id }}</td>
                                        <td>{{ $row->title }}</td>
                                        {{-- <td>{{ $row->activities->caption }}</td> --}}
                                        {{-- <td width="14%"><img src="{{ url($row->doc_name) }}"
                                                style="height:100px; width: 150px;"></td> --}}
                                        <td width="10%">
                                            @if ($row->status == '1')
                                                <button class="btn btn-success"
                                                    onclick="statusChange({{ $row->id }},0)">Active</button>
                                            @else
                                                <button class="btn btn-danger"
                                                    onclick="statusChange({{ $row->id }},1)">Inactive</button>
                                            @endif
                                            <a class="btn btn-primary"
                                                href="{{ route('activity-events-details', $row->id) }}">Edit</a>
                                            {{-- <button
                                                class="btn btn-info"onclick="statusChange({{ $row->id }},0,1)">Delete</button> --}}
                                        </td>
                                        {{-- <td width="5%"><a href="{{ env('APP_URL') . 'public/' . $row->doc_name }}"
                                                target="_blank" class="btn btn-primary">PDF</a>
                                        </td> --}}
                                        {{-- <td width="5%"><a href="{{ url($row->doc_name) }}" target="_blank"
                                                class="btn btn-primary">PDF</a>
                                        </td> --}}
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination Details -->
                    <!--<div class="d-flex justify-content-between align-items-center">
                                                                                                                                                                                                                                                                                                                {{-- <p>
                            Showing page {{ $lists->currentPage() }} of {{ $lists->lastPage() }}
                            (Total Records: {{ $lists->total() }})
                        </p> --}}
                                                                                                                                                                                                                                                                                                                {{-- <!-- First Page Link -->
                        @if (!$lists->onFirstPage())
                            <a href="{{ $lists->url(1) }}" class="btn btn-primary">First</a>
                        @endif

                        <!-- Previous Page Link -->
                        @if ($lists->previousPageUrl())
                            <a href="{{ $lists->previousPageUrl() }}" class="btn btn-secondary">Previous</a>
                        @endif

                        <!-- Next Page Link -->
                        @if ($lists->nextPageUrl())
                            <a href="{{ $lists->nextPageUrl() }}" class="btn btn-secondary">Next</a>
                        @endif

                        <!-- Last Page Link -->
                        @if ($lists->hasMorePages())
                            <a href="{{ $lists->url($lists->lastPage()) }}" class="btn btn-primary">Last</a>
                        @endif --}}
                                                                                                                                                                                                                                                                                                            </div>-->
                    <!-- Pagination Info -->
                    <div class="d-flex justify-content-between align-items-center">
                        <p>
                            Showing page <strong>{{ $lists->currentPage() }}</strong> of
                            <strong>{{ $lists->lastPage() }}</strong>
                            (Total Records: <strong>{{ $lists->total() }}</strong>)
                        </p>
                    </div>

                    <!-- Pagination Links with First & Last Page -->
                    <div class="d-flex justify-content-center">
                        <!-- First Page Link -->
                        @if (!$lists->onFirstPage())
                            <a href="{{ $lists->url(1) }}" class="btn btn-primary mx-1">First (1)</a>
                        @endif

                        <!-- Previous Page Link -->
                        @if ($lists->previousPageUrl())
                            <a href="{{ $lists->previousPageUrl() }}" class="btn btn-secondary mx-1">Previous</a>
                        @endif

                        <!-- Page Numbers -->
                        @for ($i = 1; $i <= $lists->lastPage(); $i++)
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
                    {{-- {{ $lists->links() }} --}}
                @else
                    <h4 class="text-center">No Data Found</h4>
                @endif
            </div>
        </div>
        <!-- Footer Area Start Here -->
        <footer class="footer-wrap-layout1">
            <div class="copyright">© Copyrights <a href="#">{{ Auth::user()->name }}</a> {{ date('Y') }}. All
                rights reserved.</div>
        </footer>
        <!-- Footer Area End Here -->

    @endsection
