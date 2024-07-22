<x-base-layout>
    <style>
        .error {
            color: #f00 !important;
        }
    </style>
    <div class="card mb-5 mb-xl-10" id="kt_profile_details_view">
        @if (Session::has('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        @if (Session::has('danger'))
            <div class="alert alert-danger">{{ Session::get('danger') }}</div>
        @endif
        <div class="card-header">
            <div class="card-title m-0">
                <h3 class="fw-bolder m-0">{{ __('Add News') }}</h3>
            </div>
        </div>
        <div class="card">
            <div class="card-body pt-6">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-5 mb-xl-10" id="kt_profile_details_view">
                            <div class="card-body p-9">
                                <form name="create_employee" action="{{ url('add_news') }}" method="POST">
                                    @csrf
                                    <div class="py-2">
                                        <div class="row g-9 mb-7">
                                            <div class="col-md-6 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Language</label>
                                                <select class="form-select form-select-solid" name="language">
                                                    <option value="English" {{ old('type') == 'false' ? 'selected' : '' }}>English</option>
                                                    <option value="Hindi" {{ old('type') == 'true' ? 'selected' : '' }}>Hindi</option>
                                                    <option value="Marathi" {{ old('type') == 'true' ? 'selected' : '' }}>Marathi</option>
                                                </select>
                                                @error('language')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Category</label>
                                                <select class="form-select form-select-solid" name="category">
                                                    <option value="Auto" {{ old('type') == 'false' ? 'selected' : '' }}>Auto</option>
                                                    <option value="Brand Story" {{ old('type') == 'true' ? 'selected' : '' }}>Brand Story</option>
                                                    <option value="Business" {{ old('type') == 'true' ? 'selected' : '' }}>Business</option>
                                                    <option value="Entertainment" {{ old('type') == 'true' ? 'selected' : '' }}>Entertainment</option>
                                                    <option value="Events" {{ old('type') == 'true' ? 'selected' : '' }}>Events</option>
                                                    <option value="Health" {{ old('type') == 'true' ? 'selected' : '' }}>Health</option>
                                                    <option value="Politics" {{ old('type') == 'true' ? 'selected' : '' }}>Politics</option>
                                                    <option value="Sports" {{ old('type') == 'true' ? 'selected' : '' }}>Sports</option>
                                                </select>
                                                @error('category')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row g-9 mb-7">
                                            <div class="col-md-6 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Author</label>
                                                <input class="form-control form-control-solid" placeholder="Author" name="author" value="{{ old('author') }}" />
                                                @error('author')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Title</label>
                                                <input class="form-control form-control-solid" placeholder="Title" name="title" value="{{ old('title') }}" />
                                                @error('title')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            
                                            {{-- <div class="col-md-6 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Minutes To Read</label>
                                                <input type="number" min="1" class="form-control form-control-solid" placeholder="Minutes to Read" name="minutes_to_read" value="{{ old('minutes_to_read') }}" />
                                                @error('minutes_to_read')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div> --}}
                                        </div>
                                        <div class="row g-9 mb-7">
                                            <div class="col-md-12 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Description</label>
                                                <textarea class="form-control form-control-solid" id="description" name="description">{{ old('description') }}</textarea>
                                                @error('description')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row g-9 mb-7">
                                            <div class="col-md-6 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Video URL</label>
                                                <input class="form-control form-control-solid" placeholder="Video URL" name="video_url" value="{{ old('video_url') }}" />
                                                @error('video_url')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Source</label>
                                                <input class="form-control form-control-solid" placeholder="Source" name="source" value="{{ old('source') }}" />
                                                @error('source')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row g-9 mb-7">
                                            <div class="col-md-6 fv-row mb-3">
                                                <label class="required fs-6 fw-semibold mb-2">Schedule Date</label>
                                                <input type="date" class="form-control form-control-solid" name="schedule_date"
                                                    value="{{ old('schedule_date') }}" id="schedule_date" />
                                                @error('schedule_date')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div> 

                                            <div class="col-md-6 fv-row mb-3">
                                                <label class="required fs-6 fw-semibold mb-2">Schedule Time</label>
                                                <input type="time" class="form-control form-control-solid" name="schedule_time"
                                                    value="{{ old('schedule_time') }}" id="schedule_time" />
                                                @error('schedule_time')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-end align-items-center mt-12">
                                            <!--begin::Button-->
                                            <a href="{{ route('news.index') }}" class="btn btn-secondary me-5 px-4 m-2">Cancel</a>
                                            <!--end::Button-->
                                            <!--begin::Button-->
                                            <button type="submit" class="btn btn-primary" id="kt_client_submit">
                                                <span class="indicator-label">Submit</span>
                                            </button>
                                            <!--end::Button-->
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('description');
    </script>
</x-base-layout>
