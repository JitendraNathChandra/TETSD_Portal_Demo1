@extends('layouts.admin-default')
@section('title', 'Activity & Events Details')
@section('content')

    <!-- Breadcubs Area Start Here -->
    <div class="breadcrumbs-area">
        <h3>Activity & Events Details</h3>
        <ul>
            <li>
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li>Activity & Events Details</li>
        </ul>
    </div>
    <!-- Breadcubs Area End Here -->
    <!-- Dashboard summery Start Here -->
    <div class="card height-auto">
        <div class="card-body">
            <div class="heading-layout1">
                <div class="item-title">
                    <h3>Activity & Events Details</h3>
                </div>
            </div>
            @if (session('errors'))
                <div class="alert alert-danger">
                    {{ session('errors') }}
                </div>
            @endif
            @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            {{-- <form class="new-added-form" method="post" class="employee-form" action="{{ url()->secure('activity-update') }}"
                enctype="multipart/form-data"> jnc--}}
            <form class="new-added-form" method="post" class="employee-form" action="{{ route('activity-update') }}"
                enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="id" id="id" value="{{ $id }}">
                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label for="publication-type" class="fw-bold">Title Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control border-dark" id="title" name="title"
                            placeholder="Title" value="{{ $details[0]->title?? '' }}" style="border-bottom: 1px solid #e1e1e1;"
                            required>

                    </div>

                </div>
                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label for="publication-type" class="fw-bold">Description<span class="text-danger">*</span></label>
                        <textarea type="text" class="form-control border-dark" id="description" name="description" placeholder="Description"
                            style="border-bottom: 1px solid #e1e1e1;" rows="3" required>{{ $details[0]->description?? '' }}</textarea>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label for="publication-type" class="fw-bold">Venue Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control border-dark" id="venue_name" name="venue_name"
                            placeholder="Venue name" style="border-bottom: 1px solid #e1e1e1;"
                            value="{{ $details[0]->venue_name?? '' }}" required>

                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label for="publication-type" class="fw-bold">Event Date <span class="text-danger">*</span></label>
                        <input type="text" class="form-control border-dark air-datepicker" id="start_date"
                            name="event_date" value="{{ $details[0]->event_date ?? '' }}" placeholder="dd/mm/yyyy"
                            style="border-bottom: 1px solid #e1e1e1;" required><i class="far fa-calendar-alt"></i>

                    </div>
                </div>
                <div class="item-title mt-3">
                    <h3>Existing Images</h3>
                </div>
                {{-- Existing Images --}}
                <div class="row" id="existing-images">
                    @foreach ($details as $image)
                        <div class="form-group col-md-4 mb-3">
                            @if ($image->encoded_status == 1)
                            <img src="data:{{ strtolower(pathinfo($image->doc_name, PATHINFO_EXTENSION)) == 'jpg' || strtolower(pathinfo($image->doc_name, PATHINFO_EXTENSION)) == 'jpeg' ? 'image/jpeg' : 'image/' . strtolower(pathinfo($image->doc_name, PATHINFO_EXTENSION)) }};base64,{{ $image->file_base64 }}"
         width="100">
                            @else
                            <img src="{{ url('activity-file/'.$image->doc_name) }}" width="100">
                            @endif
                            <input type="hidden" name="existing_images[{{ $image->id }}][id]"
                                value="{{ $image->id }}">
                            <label for="publication-type" class="fw-bold">Caption <span class="text-danger">*</span></label>
                            <input type="text" class="form-control border-dark"
                                name="existing_images[{{ $image->id }}][caption]"
                                style="border-bottom: 1px solid #e1e1e1;" value="{{ $image->caption }}" required>
                            <button type="button" class="btn btn-danger btn-sm mt-2 remove-existing">Remove</button>
                        </div>
                    @endforeach
                </div>

                <hr>

                <div class="form-group col-md-12 mt-3" id="image-fields">
                </div>
                <div class="form-group col-md-12 mt-3">
                    <button type="button" id="add-image-field" class="btn btn-primary btn-sm">+ Add More Image</button>
                </div>

                <div class="col-12 form-group mg-t-8">
                    <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark">Update</button>
                    <a type="button" class="btn-fill-lg bg-blue-dark btn-hover-yellow"
                        href="{{ route('activity-events-list') }}">Back</a>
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let imageIndex = 0;

            document.getElementById('add-image-field').addEventListener('click', function() {
                const container = document.getElementById('image-fields');
                const html = `
                <div class="row image-row mb-3">
                    <div class="form-group col-md-5">
                        <label for="publication-type" class="fw-bold">Caption <span class="text-danger">*</span></label>
                        <input type="text" class="form-control border-dark" id="caption${imageIndex}" name="caption[]" placeholder="Description" style="border-bottom: 1px solid #e1e1e1;" required>
                    </div>
                    <div class="form-group col-md-5">
                        <label for="publication-type" class="fw-bold">Upload image (Max size 2MB)<span class="text-danger">*</span></label>
                        <input type="file" name="doc_name[]" id="doc_events_${imageIndex}" class="form-control-file doc_events" accept="image/png, image/jpeg" required>
                    </div>
                    <div class="form-group col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-danger btn-sm remove-image-field">Remove</button>
                    </div>
                </div>`;
                container.insertAdjacentHTML('beforeend', html);
                imageIndex++;
            });

            // Remove new image fields
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-image-field')) {
                    e.target.closest('.image-row').remove();
                }
            });

            // Remove existing image (optional: mark for deletion if needed)
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-existing')) {
                    e.target.closest('.form-group').remove();
                }
            });
        });
    </script>

@endsection
