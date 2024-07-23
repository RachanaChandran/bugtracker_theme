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
                <h3 class="fw-bolder m-0">{{ __('Send Notification') }}</h3>
            </div>
        </div>
        <div class="card">
            <div class="card-body pt-6">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-5 mb-xl-10" id="kt_profile_details_view">
                            <div class="card-body p-9">
                                <form name="create_employee" action="{{ route('send_notification.store') }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="py-2">
                                        <div class="row g-9 mb-7">
                                            <div class="col-md-6 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Notification Type</label>
                                                <select class="form-select form-select-solid" name="notification_type">
                                                    <option value="points" {{ old('notification_type') == 'points' ? 'selected' : '' }}>Points</option>
                                                    <option value="news_published" {{ old('notification_type') == 'news_published' ? 'selected' : '' }}>
                                                        News Published</option>
                                                    <option value="both" {{ old('notification_type') == 'both' ? 'selected' : '' }}>Both</option>
                                                </select>
                                                @error('notification_type')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">App Type</label>
                                                <select class="form-select form-select-solid" name="app_type">
                                                    <option value="android" {{ old('app_type') == 'android' ? 'selected' : '' }}>
                                                        Android</option>
                                                    <option value="ios" {{ old('app_type') == 'ios' ? 'selected' : '' }}>
                                                        IOS
                                                    </option>
                                                    <option value="both" {{ old('app_type') == 'both' ? 'selected' : '' }}>Both
                                                    </option>
                                                </select>
                                                @error('app_type')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row g-9 mb-7">
                                            <div class="col-md-6 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Title</label>
                                                <input class="form-control form-control-solid" placeholder=""
                                                    name="title" value="{{ old('title') }}" />
                                                @error('title')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6 fv-row">
                                                <div class="custom-file">
                                                    <label class="required fs-6 fw-semibold mb-2">Upload Iamge</label>
                                                    <input type="file" accept="image/*"
                                                        class="form-control form-control-solid custom-file-input"
                                                        name="icon" placeholder="" id="customFile"
                                                        value="{{ old('icon') }}" />
                                                    @error('icon')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-9 mb-7">
                                            <div class="col-md-12 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Description</label>
                                                <textarea class="form-control form-control-solid" name="discription"
                                                    rows="5">{{ old('discription') }}</textarea>
                                                @error('discription')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end align-items-center mt-12">
                                            <a href="{{ route('send_notification.index') }}"
                                                class="btn btn-secondary me-5 px-4 m-2">Cancel</a>
                                            <button type="submit" class="btn btn-primary" id="kt_client_submit">
                                                <span class="indicator-label">Send</span>
                                            </button>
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

    <script>
        document.addEventListener('DOMContentLoaded', (event) => {
            setTimeout(function () {
                let successAlert = document.getElementById('success-alert');
                if (successAlert) {
                    successAlert.style.display = 'none';
                }
                let dangerAlert = document.getElementById('danger-alert');
                if (dangerAlert) {
                    dangerAlert.style.display = 'none';
                }
            }, 3000);
        });
    </script>
</x-base-layout>