<x-base-layout>
    <style>
        .btn-light-primary {
            margin-left: 20px;
        }

        .btn:not(.btn-outline):not(.btn-dashed):not(.border-hover):not(.border-active):not(.btn-flush):not(.btn-icon) {
            margin-right: 20px !important;
        }

        .dataTable tbody tr td {
            padding: 0;
            text-align: center !important;
        }

        .pb-3 {
            padding-top: 0.75rem !important;
        }

        .min-w-175px {
            min-width: 115px !important;
        }

        table.dataTable>thead>tr>th:not(.sorting_disabled) {
            padding-right: 0;
            padding-left: 0;
            color: #1d0557;
            /* Text color for th */
            padding: 1rem 2rem;
            /* Padding for th */
        }

        div.dataTables_wrapper div.dt-buttons {
            float: right;
        }

        .btn.btn-secondary {
            background-color: white !important;
        }

        .btn.btn-secondary:hover:not(.btn-active) {
            color: #ffffff;
            background-color: #1c0e40 !important;
        }

        ul.pagination {
            float: right;
        }

        .excel-btn {
            float: inline-end;
            margin: -28px !important;
        }

        table.dataTable th,
        table.dataTable td {
            border: 1px solid #EBEDF3;
        }

        .pagination .page-item .page-link {
            color: #007bff;
        }

        .pagination .page-item.active .page-link {
            background-color: #007bff;
            border-color: #007bff;
            color: white;
        }

        .pagination .page-item.disabled .page-link {
            color: #6c757d;
        }

        .heading-card {
            vertical-align: center;
            padding: 2.25rem 2.25rem 0rem 2.25rem;
        }
    </style>

    <div class="card mb-5 mb-xl-10" id="kt_profile_details_view">
        <!--begin::Card header-->
        @if (Session::has('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
            <script>
                setTimeout(function() {
                    document.querySelector('.alert').remove();
                }, 3000); // Remove the alert after 3 seconds
            </script>
        @endif
        @if (Session::has('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif
        <div class="heading-card">
            <!--begin::Card title-->
            <!-- <div class="card-title m-0 d-flex justify-content-between">
                <div>
                    <h3 class="fw-bolder m-0">{{ __('User') }}</h3>
                </div>

            </div> -->
        </div>

        <!--begin::Card-->
        <div class="card m-5 p-4">
            <div class="table-responsive signing_fees">
                <table class="table dataTable " id="data-table">
                    <!-- begin::Table head -->
                    <thead>
                        <tr class="fs-7 fw-bold text-gray-400">
                            <th class="min-w-175px text-center">Id</th>
                            <th class="min-w-175px text-center">Name</th>
                            <th class="min-w-175px text-center">Email</th>
                            @can('isAdmin')
                                <th class="text-center">Actions</th>
                            @endcan
                        </tr>
                    </thead>
                    <!-- end::Table head -->
                    <!-- begin::Table body -->
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td class="p-0 pb-3 w-50px text-center">{{ $loop->iteration }}</td>
                                <td class="p-0 pb-3 w-50px text-center">{{ $user->name }}</td>
                                <td class="p-0 pb-3 w-50px text-center">{{ $user->email }}</td>
                                @can('isAdmin')
                                <td class="p-0 pb-3 w-50px text-center">
                                    
                                    <div >
                                        <form action="{{ route('users.delete', $user->id) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-light-danger font-weight-bold mr-2"
                                                onclick="return confirm('Are you sure to delete this record?')">Delete</button>
                                        </form>
                                    </div>
                                    
                                </td>
                                @endcan
                            </tr>
                        @endforeach
                    </tbody>
                    <!-- end::Table body -->
                </table>
            </div>
        </div>
        <!-- end::Card body -->
    </div>
    
    <!-- end::Card -->
    </div>

</x-base-layout>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

