@extends('layouts.admin-default')
@section('title', 'Upload Activity & Events')
@section('content')

    <!-- Breadcubs Area Start Here -->
    <div class="breadcrumbs-area">
        <h3>Upload Activity & Events</h3>
        <ul>
            <li>
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li>Upload Activity & Events</li>
        </ul>
    </div>
    <!-- Breadcubs Area End Here -->
    <!-- Dashboard summery Start Here -->
    <div class="card height-auto">
        <div class="card-body">
            <div class="heading-layout1">
                <div class="item-title">
                    <h3>Upload Activity & Events</h3>
                </div>
            </div>
            @if (session('errors'))
                <div class="alert alert-danger">
                    {{ session('errors') }}
                </div>
            @endif
            @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following errors:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            {{-- <form class="new-added-form" method="post" class="employee-form" action="{{ url()->secure('save-activity') }}"
                enctype="multipart/form-data"> jnc --}}
                
            <form class="new-added-form" method="post" class="employee-form" action="{{ route('save-activity') }}"
                enctype="multipart/form-data">
                @csrf
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label for="publication-type" class="fw-bold">Add Title <span class="text-danger">*</span></label>

                    </div>
                    <div class="form-group col-md-10">

                        <input type="text" class="form-control border-dark" id="title" name="title" value="{{ old('title') }}"
                            placeholder="Title" style="border-bottom: 1px solid #e1e1e1;" required="">
                    </div>

                    <div class="form-group col-2">
                        <label for="publication-type" class="fw-bold">Description<span class="text-danger">*</span></label>

                    </div>
                    <div class="form-group col-10">
                        <textarea type="text" class="form-control border-dark" id="description" name="description" placeholder="Description"
                            style="border-bottom: 1px solid #e1e1e1;" rows="3" required>{{ old('description') }}</textarea>
                    </div>
                    <div class="form-group col-2">
                        <label for="publication-type" class="fw-bold">Venue Name <span class="text-danger">*</span></label>
                    </div>
                    <div class="form-group col-10">
                        <input type="text" class="form-control border-dark" id="venue_name" name="venue_name" value="{{ old('venue_name') }}"
                            placeholder="Venue name" style="border-bottom: 1px solid #e1e1e1;" required>
                    </div>
                    <div class="form-group col-2">
                        <label for="publication-type" class="fw-bold">Event Date <span class="text-danger">*</span></label>
                    </div>
                    <div class="form-group col-10">
                        <input type="date" class="form-control border-dark" id="event_date" name="event_date" value="{{ old('event_date') }}"
                            placeholder="dd/mm/yyyy" style="border-bottom: 1px solid #e1e1e1;" required>
                    </div>
                    <div class="form-group col-md-12 mt-3" id="image-fields">
                        <!-- New fields will be appended here -->
                        <div class="row image-row mb-3">
                            <div class="form-group col-md-5">
                                <label for="publication-type" class="fw-bold">Caption <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control border-dark" id="caption0" name="caption[]" value="{{ old('caption.0') }}"
                                    placeholder="Description" style="border-bottom: 1px solid #e1e1e1;" required>
                                    @error('caption.0')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                            </div>
                            <div class="form-group col-md-5">
                                <label for="publication-type" class="fw-bold">Upload image (Max size 2MB)<span
                                        class="text-danger">*</span></label>
                                <input type="file" name="doc_name[]" id="doc_events_0"
                                    class="form-control-file doc_events" accept="image/png, image/jpeg" required>
                                    @error('doc_name.0')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                            </div>
                            <!--<div class="form-group col-md-2 d-flex align-items-end">
                                                                                    <button type="button" class="btn btn-danger btn-sm remove-image-field">Remove</button>
                                                                                </div>-->
                        </div>
                    </div>

                    <div class="form-group col-md-12 mt-3">
                        <button type="button" id="add-image-field" class="btn btn-primary btn-sm">+ Add More
                            Image</button>
                    </div>

                    <br><br>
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
