<x-base-layout>
    <style>
        .btn-light-primary { margin-left: 20px; }
        .btn:not(.btn-outline):not(.btn-dashed):not(.border-hover):not(.border-active):not(.btn-flush):not(.btn-icon) {
            margin-right: 20px !important;
        }
        .dataTable tbody tr td { padding: 0; text-align: center !important; }
        .pb-3 { padding-top: 0.75rem !important; }
        .min-w-175px { min-width: 100px !important; }
        table.dataTable>thead>tr>th:not(.sorting_disabled) {
            padding-right: 0; padding-left: 0; color: #1d0557; padding: 1rem 2rem;
        }
        div.dataTables_wrapper div.dt-buttons { float: right; }
        .btn.btn-secondary { background-color: white !important; }
        .btn.btn-secondary:hover:not(.btn-active) { color: #ffffff; background-color: #1c0e40 !important; }
        ul.pagination { float: right; }
        .excel-btn { float: inline-end; margin: -28px !important; }
        table.dataTable th, table.dataTable td { border: 1px solid #EBEDF3; }
        .table > :not(:last-child) > :last-child > * { border-bottom-color: #EBEDF3; }
    </style>

    <div class="card mb-5 mb-xl-10">
        @if (Session::has('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
        <script> setTimeout(() => document.querySelector('.alert').remove(), 3000); </script>
        @endif

        <div class="card-header d-flex justify-content-between">
            <h3 class="fw-bolder m-2 mt-3">{{ __('Sub-Category') }}</h3>
            <a href="{{ route('sub_categories.create') }}" class="btn btn-primary m-3">Add New Sub-Category</a>
        </div>

        <div class="card m-5 p-4">
            <div class="row mb-xl-3">
                <div class="d-flex align-items-center position-relative my-1 w-100">
                    <input type="text" class="form-control form-control-solid w-200px ps-13" placeholder="Search" id="mySearchInput" />
                </div>
            </div>

            <div class="table-responsive">
                <table class="table dataTable" id="data-table">
                    <thead>
                        <tr class="fs-7 fw-bold text-gray-400">
                            <th class="min-w-175px text-center">ID</th>
                            <th class="min-w-175px text-center">SubCategory_Name</th>
                            <th class="min-w-175px text-center">Category</th>
                            <th class="min-w-175px text-center">Icon</th>
                            <th class="min-w-175px text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subCategories as $subCategory)
                        <tr>
                            <td class="text-center">{{ $subCategory->id }}</td>
                            <td class="text-center">{{ $subCategory->name }}</td>
                            <td class="text-center">{{ $subCategory->category->category_name }}</td>
                            <td class="text-center">
                                @if($subCategory->icon)
                                <img src="{{ asset('storage/app/public/' . $subCategory->icon) }}" width="50" height="50">
                                @else
                                <span class="text-muted">No Icon</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('sub_categories.edit', $subCategory->id) }}" class="btn btn-light-primary">Edit</a>
                                <a href="javascript:void(0)" data-id="{{ $subCategory->id }}" class="btn btn-light-danger delete-btn">Delete</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        document.getElementById('mySearchInput').addEventListener('keyup', function() {
            var searchValue = this.value.toLowerCase();
            var table = document.getElementById('data-table');
            var rows = table.getElementsByTagName('tr');
            for (var i = 1; i < rows.length; i++) {
                var cells = rows[i].getElementsByTagName('td');
                var rowText = '';
                for (var j = 0; j < cells.length; j++) {
                    rowText += cells[j].textContent.toLowerCase();
                }
                rows[i].style.display = rowText.includes(searchValue) ? '' : 'none';
            }
        });

        $(document).ready(function() {
            $('.delete-btn').click(function() {
                var subCategoryId = $(this).data('id');
                var $row = $(this).closest('tr');
                if (confirm('Are you sure you want to delete this sub-category?')) {
                    $.ajax({
                        url: "{{ url('sub_categories') }}/" + subCategoryId,
                        type: 'DELETE',
                        data: { "_token": "{{ csrf_token() }}" },
                        success: function(response) {
                            if (response.success) {
                                $row.remove();
                                alert('Sub-category deleted successfully.');
                            } else {
                                alert('Failed to delete the sub-category.');
                            }
                        },
                        error: function() { alert('Failed to delete the sub-category.'); }
                    });
                }
            });
        });
    </script>
</x-base-layout>