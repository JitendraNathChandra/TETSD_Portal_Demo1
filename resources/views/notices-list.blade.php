@extends('layouts.admin-default')
@section('title', 'Noticess Lists')
@section('content')
    <!-- Breadcubs Area Start Here -->
    <div class="breadcrumbs-area">
        <h3>Notices</h3>
        <ul>
            <li>
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li>Notices Lists</li>
        </ul>
    </div>
    <!-- Breadcubs Area End Here -->
    <div class="card height-auto">
        <div class="card-body">
            <div class="heading-layout1">
                <div class="item-title">
                    <h3>Notices Lists</h3>
                </div>
            </div>
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <?php
    $random = env('ENC_KEY');
                ?>
            <div class="alert alert-success status d-none">
                <span id="success"></span>
            </div>
            {{-- <input type="hidden" name="status_url" id="status_url" value="{{ url()->secure('/change-status') }}"> --}}
            <input type="hidden" name="status_url" id="status_url" value="{{ route('change-status') }}">
            <input type="hidden" name="meta_token" id="meta_token" value="{{ csrf_token() }}">
            <!--<form class="mg-b-20" method="GET" action="{{ url()->secure('/notices-list') }}">
                <div class="row gutters-8">
                    <div class="col-3-xxxl col-xl-3 col-lg-3 col-12 form-group">
                        <label for="publication-type" class="fw-bold">Publication Type <span
                                class="text-danger">*</span></label>
                    </div>
                    <div class="col-7-xxxl col-xl-7 col-lg-7 col-12 form-group">
                        <select class="form-control border-dark rounded-1" name="publication_type" id="publication_type"
                            required style="border-bottom: 1px solid #e1e1e1;">
                            <!--<option value="">Select*</option>
                                <option value="1">Gazette Notification</option>
                                <option value="2">Policy Document</option>
                                <option value="3">Tenders</option>
                                <option value="4">Best Practices</option>
                                <option value="5">BGBS</option>
                                <option value="6">Upcoming Events</option>
                                <option value="7">Circular/Order</option>
                                <option value="8">Schemes</option>
                                <option value="9">Acts, Rules and Notifications</option>
                                <option value="10">Achievement Upload</option>-->
                            <!--<option value="">Select*</option>
                            <option value="1" {{ request('publication_type') == '1' ? 'selected' : '' }}>Gazette Notification
                            </option>
                            <option value="2" {{ request('publication_type') == '2' ? 'selected' : '' }}>Policy Document
                            </option>
                            <option value="3" {{ request('publication_type') == '3' ? 'selected' : '' }}>Tenders</option>
                            <option value="4" {{ request('publication_type') == '4' ? 'selected' : '' }}>Best Practices
                            </option>
                            <option value="5" {{ request('publication_type') == '5' ? 'selected' : '' }}>BGBS</option>
                            <option value="6" {{ request('publication_type') == '6' ? 'selected' : '' }}>Upcoming Events
                            </option>
                            <option value="7" {{ request('publication_type') == '7' ? 'selected' : '' }}>Circular/Order
                            </option>
                            <option value="8" {{ request('publication_type') == '8' ? 'selected' : '' }}>Schemes</option>
                            <option value="9" {{ request('publication_type') == '9' ? 'selected' : '' }}>Acts, Rules and
                                Notifications</option>
                            <option value="10" {{ request('publication_type') == '10' ? 'selected' : '' }}>Achievement Upload
                            </option>
                            <option value="11" {{ request('publication_type') == '11' ? 'selected' : '' }}>Notice Upload
                            </option>
                            {{-- <option value="5">Annul Report</option>
                            <option value="6">Admin Calender</option>
                            <option value="7">Download Form</option>
                            <option value="8">Guideline</option>
                            <option value="9">RTI</option> --}}
                        </select>
                    </div>
                    <div class="col-1-xxxl col-xl-2 col-lg-3 col-12 form-group">
                        <button type="submit" class="fw-btn-fill btn-gradient-yellow">SEARCH</button>
                    </div>
                </div>
            </form>-->
            <div class="table-responsive mt-4">
                @if (count($lists) > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Issue/Publishing Date</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Document No</th>
                                        <th>Start Dt</th>
                                        <th>End Dt</th>
                                        <th>Uploaded By User Type</th>
                                        <th>Action</th>
                                        <th>Download PDF</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($lists as $key => $row)
                                                        <tr>
                                                            <td>{{ $key + 1 }}</td>
                                                            <td>{{ $row->publish_date }}</td>
                                                            <td>{{ $row->title }}</td>
                                                            <td>{{ $row->description }}</td>
                                                            <td>{{ $row->doc_no }}</td>
                                                            <td>{{ $row->start_date ?? 'N/A' }}</td>
                                                            <td>{{ $row->end_date ?? 'N/A' }}</td>
                                                            <td>
    @php
        $userType = 'N/A';

        switch ((int) $row->updated_by_user_type) {
            case 1:
                $userType = 'Admin';
                break;

            case 2:
                $userType = 'Polytechnic Admin';
                break;

            case 3:
                $userType = 'ITI Admin';
                break;

            case 4:
                $userType = 'VTC Admin';
                break;

            case 5:
                $userType = 'PBSSD Admin';
                break;

            default:
                $userType = 'N/A';
                break;
        }
    @endphp

    {{ $userType }}
</td>
                                                            <td>
                                                                @if ($row->status == '1')
                                                                    <button class="btn btn-success" onclick="statusChange({{ $row->id }},0)">Active</button>
                                                                @else
                                                                    <button class="btn btn-danger"
                                                                        onclick="statusChange({{ $row->id }},1)">Inactive</button>
                                                                @endif
                                                            </td>
                                                            {{-- <td width="5%"><a href="{{ env('APP_URL') . $row->doc_name }}" target="_blank"
                                                                    class="btn btn-primary">PDF</a>
                                                            </td> url($row->doc_name) route('pdf.publications-download', $row->id) --}}
                                                            <td width="5%">
                                                                @if ($row->encoded_status == 1)
                                                                    <a href="{{ route('documents.decode', encrypt($row->id)) }}" target="_blank"
                                                                        class="btn btn-primary">
                                                                        PDF
                                                                    </a>
                                                                @else
                                                                    <a href="{{ route('pdf.publications-download', encryptHEXFormat($row->id, $random)) }}"
                                                                        target="_blank" class="btn btn-primary">PDF</a>
                                                                @endif
                                                            </td>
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
                            <a href="{{ $lists->withQueryString()->url(1) }}" class="btn btn-primary">First</a>
                        @endif

                        <!-- Previous Page Link -->
                        @if ($lists->previousPageUrl())
                            <a href="{{ $lists->withQueryString()->previousPageUrl() }}" class="btn btn-secondary">Previous</a>
                        @endif

                        <!-- Next Page Link -->
                        @if ($lists->nextPageUrl())
                            <a href="{{ $lists->withQueryString()->nextPageUrl() }}" class="btn btn-secondary">Next</a>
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