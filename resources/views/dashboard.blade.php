
<x-base-layout>

    @if(session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @elseif(session('delete'))
        <div class="alert alert-danger">
            {{ session('delete') }}
        </div>
    @endif
    <h4 style="text-align: center">Bugs/issues</h4>
    
    <table class="table dataTable"id="issueTable">
        <thead>
            <tr class="fs-7 fw-bold">
                <th>NO.</th>
                <th>issue</th>
                <!-- <th width="10%">comment</th> -->
                <th>Assigned To</th>
                <th>Start Date</th>
                <th width="10%">Hours For Completion</th>
                <th>status</th>
                <th>Priority</th>
                <th>actions</th>
            </tr>
        </thead>
        <tbody>

        </tbody>
    </table>
    @include('layouts.footer')
<script>
    $('#issueTable').DataTable({
      processing:true,
      serverSide:false,
      ajax:"{{route('dashboard.getdata')}}",
      responsive:true,
      columns: [
            // {data: 'id'},
            { 
            data: null, 
            name: 'serial_no',
            render: function (data, type, row, meta) {
                return meta.row + 1; // serial number (starts from 1)
            }
            },
            {data: 'bug'},
            // {data: 'comment'},
            {data:'assigned_to',
                render:function(data,type,row){
                    if (data === 1) {
                        return '<td >Test User</td>';
                    } else if (data === 2) {
                        return '<td >Admin</td >';
                    } else if (data === 3) {
                        return '<td >Developer</td >';
                    } else {
                        return '<td >Tester</td >';
                    }
                }
            },
            {data:'start_date'},
            {data:'hours'},
            {data: 'status',
                render:function(data,type,row){
                    if (data === 'open') {
                        return '<td ><span style="color: green;">Open</span></td>';
                    } else if (data === 'in_progress') {
                        return '<td ><span style="color: orange;">In Progress</span></td >';
                    } else if (data === 'closed') {
                        return '<td ><span style="color: red;">Closed</span></td >';
                    } else {
                        return '<span>' + data + '</span>';
                    }
                }

            },
            {data:'priority'},
            {data:'id',
              name:'action',
              orderable:false,
              searchable:false,
              render:function(data,type,row){
                let buttons = '';
                buttons += `<a href="edit/${data}" class="btn btn-secondary">Edit</a>&nbsp`
                buttons += `<a href="comment/${data}" class="btn btn-secondary">comments</a>`
                buttons +=`@can('isAdmin',auth()->user()->name)
                <form action="delete/${data}" method="POST" style="display:inline-block">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger" onclick="return confirm('are you sure you want to delete?')">Delete</button>
                </form>
                @endcan
                `
                return buttons
              }
            },
            
         ],
        dom: 'Brtip',
        buttons: [
            'excel',
            {
                extend: 'pdf',
                exportOptions: {
                    columns: ':visible' // export only visible columns
                }
            },
            'print',
            // 'colvis' // column visibility toggle
        ],
        pageLength: 6,
        "pagingType": "simple_numbers",
        language: {
        emptyTable: "No issues available" // message when empty
        }
    });
   
</script>
 <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
        <div class="modal-body text-center">
            <img id="modalImage" src="" alt="Issue Photo" height="100px" width="100px" class="img-fluid">
        </div>
        </div>
    </div>
</div>
<script>
    function viewAttachment(url){
    // alert(url);
    document.getElementById('modalImage').src = url;
    // $('#imageModal').attr('src')
    }
</script>
</x-base-layout>