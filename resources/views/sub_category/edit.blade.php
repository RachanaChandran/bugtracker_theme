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
                <h3 class="fw-bolder m-0">{{ __('Edit Sub-Category') }}</h3>
            </div>
        </div>
        <div class="card">
            <div class="card-body pt-6">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-5 mb-xl-10" id="kt_profile_details_view">
                            <div class="card-body p-9">
                                <form action="{{ route('sub_categories.update', $subCategory->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="py-2">
                                        <div class="row g-9 mb-7">
                                            <div class="col-md-6 fv-row">
                                                <label class="required fs-6 fw-semibold mb-2">Sub-Category Name</label>
                                                <input class="form-control form-control-solid" name="name" value="{{ old('name', $subCategory->name) }}" required />
                                                @error('name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6 fv-row">
                                                <label class="fs-6 fw-semibold mb-2">Select Category</label>
                                                <select class="form-select form-select-solid" name="parent_id">
                                                    <option value="">Choose Category</option>
                                                    @foreach($categories as $category)
                                                        <option value="{{ $category->id }}" {{ old('parent_id', $subCategory->parent_id) == $category->id ? 'selected' : '' }}>
                                                            {{ $category->category_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row g-9 mb-7">
                                            <div class="col-md-6 fv-row">
                                                <label class="fs-6 fw-semibold mb-2">Current Icon</label>
                                                <div>
                                                    @if($subCategory->icon)
                                                        <img src="{{ asset('storage/app/public/' . $subCategory->icon) }}" width="50" height="50">
                                                    @else
                                                        <span class="text-muted">No Icon</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-6 fv-row">
                                                <label class="fs-6 fw-semibold mb-2">Upload New Icon</label>
                                                <input type="file" class="form-control" name="icon">
                                                @error('icon')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-end align-items-center mt-12">
                                            <a href="{{ route('sub_categories.index') }}" class="btn btn-secondary me-5 px-4 m-2">Cancel</a>
                                            <button type="submit" class="btn btn-primary">
                                                <span class="indicator-label">Update</span>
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
</x-base-layout>
