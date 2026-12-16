@extends('layouts.admin-default')
@section('title', 'Upload Notices')
@section('content')

    <!-- Breadcubs Area Start Here -->
    <div class="breadcrumbs-area">
        <h3>Notices</h3>
        <ul>
            <li>
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li>Upload Notices</li>
        </ul>
    </div>
    <!-- Breadcubs Area End Here -->
    <!-- Dashboard summery Start Here -->
    <div class="card height-auto">
        <div class="card-body">
            <div class="heading-layout1">
                <div class="item-title">
                    <h3>Upload Notices</h3>
                </div>
                @if (session('errors'))
                    <div class="alert alert-danger">
                        {{ session('errors') }}
                    </div>
                @endif
            </div>
            {{-- <form class="new-added-form" method="post" class="employee-form" action="{{ url()->secure('/save-notices') }}"
                enctype="multipart/form-data"> --}}
                <form class="new-added-form" method="post" class="employee-form"   action="{{ route('save-notices') }}"
                enctype="multipart/form-data">
                @csrf
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="publication-type" class="fw-bold">Publication Type <span
                                class="text-danger">*</span></label>
                        <select class="form-control border-dark rounded-1" name="publication_type" id="publication_type"
                            required style="border-bottom: 1px solid #e1e1e1;">
                            <option value="">Select*</option>
                            <!--<option value="1">Gazette Notification</option>
                                <option value="2">Policy Document</option>
                                <option value="3">Tenders</option>
                                <option value="4">Best Practices</option>
                                <option value="5">BGBS</option>
                                <option value="6">Upcoming Events</option>
                                <option value="7">Circular/Order</option>
                                <option value="8">Schemes</option>
                                <option value="9">Acts, Rules and Notifications</option>
                                <option value="10">Achievement Upload</option>-->
                            <option value="11">Notice Upload</option>
                            {{-- <option value="5">Annul Report</option>
                            <option value="6">Admin Calender</option>
                            <option value="7">Download Form</option>
                            <option value="8">Guideline</option>
                            <option value="9">RTI</option> --}}
                        </select>

                    </div>
                    <div class="form-group col-md-6">
                        <label for="publication-type" class="fw-bold">Title<span class="text-danger">*</span></label>
                        <input type="text" class="form-control border-dark" id="title" name="title" placeholder="Title"
                            style="border-bottom: 1px solid #e1e1e1;">
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-12">
                        <label for="publication-type" class="fw-bold">Description<span class="text-danger">*</span></label>
                        <textarea type="text" class="form-control border-dark" id="description" name="description"
                            placeholder="Description" style="border-bottom: 1px solid #e1e1e1;" rows="3"></textarea>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="publication-type" class="fw-bold">Document No </label>
                        <input type="text" class="form-control border-dark" id="doc_no" name="doc_no"
                            placeholder="Document no" style="border-bottom: 1px solid #e1e1e1;">

                    </div>
                    <div class="form-group col-md-6">
                        <label for="publication-type" class="fw-bold">Date of Issue / Publishing<span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control border-dark air-datepicker" id="publish_date"
                            name="publish_date" placeholder="dd/mm/yyyy" style="border-bottom: 1px solid #e1e1e1;"
                            required><i class="far fa-calendar-alt"></i>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="publication-type" class="fw-bold">Start Date</label>
                        <input type="text" class="form-control border-dark air-datepicker" id="start_date" name="start_date"
                            placeholder="dd/mm/yyyy" style="border-bottom: 1px solid #e1e1e1;"><i
                            class="far fa-calendar-alt"></i>

                    </div>
                    <div class="form-group col-md-6">
                        <label for="publication-type" class="fw-bold">End Date</label>
                        <input type="text" class="form-control border-dark air-datepicker" id="end_date" name="end_date"
                            placeholder="dd/mm/yyyy" style="border-bottom: 1px solid #e1e1e1;"><i
                            class="far fa-calendar-alt"></i>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="publication-type" class="fw-bold">Upload PDF file only (Max size 5MB)<span
                                class="text-danger">*</span></label>
                    </div>
                    <div class="form-group col-md-6">
                        <input type="file" name="doc_name" id="doc_name" class="form-control-file" accept=".pdf" required>
                    </div>
                </div>
                <div class="col-12 form-group mg-t-8">
                    <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark">Save</button>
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