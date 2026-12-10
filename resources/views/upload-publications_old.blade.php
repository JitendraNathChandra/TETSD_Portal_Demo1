@extends('layouts.admin-default')
@section('title', 'Upload Publications')
@section('content')

    <!-- Breadcubs Area Start Here -->
    <div class="breadcrumbs-area">
        <h3>Publications</h3>
        <ul>
            <li>
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li>Upload Publications</li>
        </ul>
    </div>
    <!-- Breadcubs Area End Here -->
    <!-- Dashboard summery Start Here -->
    <div class="card height-auto">
        <div class="card-body">
            <div class="heading-layout1">
                <div class="item-title">
                    <h3>Upload Publications</h3>
                </div>
            </div>
            <form class="new-added-form">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="publication-type" class="fw-bold">Publication Type <span
                                class="text-danger">*</span></label>
                        <select class="form-control border-dark rounded-1" name="publication_type" id="publication_type"
                            required style="border-bottom: 1px solid #e1e1e1;">
                            <option value="">Select*</option>
                            <option value="1">Notice</option>
                            <option value="2">Order Notification</option>
                            <option value="3">Tenders</option>
                            <option value="4">Reports</option>
                            <option value="5">Annul Report</option>
                            <option value="6">Admin Calender</option>
                            <option value="7">Download Form</option>
                            <option value="8">Guideline</option>
                            <option value="9">RTI</option>
                        </select>

                    </div>
                    <div class="form-group col-md-6">
                        <label for="publication-type" class="fw-bold">Title<span class="text-danger">*</span></label>
                        <input type="text" class="form-control border-dark" id="title" name="title"
                            placeholder="Title" style="border-bottom: 1px solid #e1e1e1;">
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Dashboard Content End Here -->
    <!-- Footer Area Start Here -->
    <footer class="footer-wrap-layout1">
        <div class="copyright">© Copyrights <a href="#">{{ Auth::user()->name }}</a> {{ date('Y') }}. All
            rights reserved.</div>
    </footer>
    <!-- Footer Area End Here -->

@endsection
