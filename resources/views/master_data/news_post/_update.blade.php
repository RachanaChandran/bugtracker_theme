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
                <h3 class="fw-bolder m-0">{{ __('Update News') }}</h3>
            </div>
        </div>
        <div class="card">
            <div class="card-body pt-6">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-5 mb-xl-10" id="kt_profile_details_view">
                            <div class="card-body p-9">
                                <form name="create_employee" action="{{ route('update_news', $news->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="py-2">
                                        <div class="row g-9 mb-7">
                                            <div class="col-md-6 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Language</label>
                                                <select class="form-select form-select-solid" name="language">
                                                    <option value="English" {{ old('type', $news->language) == 'English' ? 'selected' : '' }}>English</option>
                                                    <option value="Hindi" {{ old('type', $news->language) == 'Hindi' ? 'selected' : '' }}>Hindi</option>
                                                    <option value="Marathi" {{ old('type', $news->language) == 'Marathi' ? 'selected' : '' }}>Marathi</option>
                                                </select>
                                                @error('language')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Category</label>
                                                <select class="form-select form-select-solid" name="category">
                                                    <option value="Auto" {{ old('type', $news->category) == 'Auto' ? 'selected' : '' }}>Auto</option>
                                                    <option value="Brand Story" {{ old('type', $news->category) == 'Brand Story' ? 'selected' : '' }}>Brand Story</option>
                                                    <option value="Business" {{ old('type', $news->category) == 'Business' ? 'selected' : '' }}>Business</option>
                                                    <option value="Entertainment" {{ old('type', $news->category) == 'Entertainment' ? 'selected' : '' }}>Entertainment</option>
                                                    <option value="Events" {{ old('type', $news->category) == 'Events' ? 'selected' : '' }}>Events</option>
                                                    <option value="Health" {{ old('type', $news->category) == 'Health' ? 'selected' : '' }}>Health</option>
                                                    <option value="Politics" {{ old('type', $news->category) == 'Politics' ? 'selected' : '' }}>Politics</option>
                                                    <option value="Sports" {{ old('type', $news->category) == 'Sports' ? 'selected' : '' }}>Sports</option>
                                                </select>
                                                @error('category')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row g-9 mb-7">
                                            <div class="col-md-6 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Author</label>
                                                <select class="form-select form-select-solid" name="author">
                                                    <option value="Abhishek Das" {{ old('type', $news->author) == 'Abhishek Das' ? 'selected' : '' }}>Abhishek Das</option>
                                                    <option value="Ayesha Abid" {{ old('type', $news->author) == 'Ayesha Abid' ? 'selected' : '' }}>Ayesha Abid</option>
                                                    <option value="Chaitali Sethi" {{ old('type', $news->author) == 'Chaitali Sethi' ? 'selected' : '' }}>Chaitali Sethi</option>
                                                    <option value="Diksha Dubey" {{ old('type', $news->author) == 'Diksha Dubey' ? 'selected' : '' }}>Diksha Dubey</option>
                                                    <option value="Prof. Himanshu Rai" {{ old('type', $news->author) == 'Prof. Himanshu Rai' ? 'selected' : '' }}>Prof. Himanshu Rai</option>
                                                    <option value="V. Nichita" {{ old('type', $news->author) == 'V. Nichita' ? 'selected' : '' }}>V. Nichita</option>
                                                    <option value="Supreet Kaur" {{ old('type', $news->author) == 'Supreet Kaur' ? 'selected' : '' }}>Supreet Kaur</option>
                                                    <option value="Swati Badhan" {{ old('type', $news->author) == 'Swati Badhan' ? 'selected' : '' }}>Swati Badhan</option>
                                                </select>
                                                @error('author')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Minutes To Read</label>
                                                <input type="number" min="1" class="form-control form-control-solid" placeholder="Minutes to Read" name="minutes_to_read" value="{{ old('minutes_to_read', $news->minutes_to_read) }}" />
                                                @error('minutes_to_read')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row g-9 mb-7">
                                            <div class="col-md-12 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Title</label>
                                                <input class="form-control form-control-solid" placeholder="Title" name="title" value="{{ old('title', $news->title) }}" />
                                                @error('title')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row g-9 mb-7">
                                            <div class="col-md-12 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Description</label>
                                                <textarea class="form-control form-control-solid" id="description" name="description">{{ old('description', $news->description) }}</textarea>
                                                @error('description')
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
                                                <span class="indicator-label">Update</span>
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
