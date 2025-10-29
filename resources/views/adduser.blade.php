<x-base-layout>
<div class="row justify-content-center">
     @if (Session::has('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
            <script>
                setTimeout(function() {
                    document.querySelector('.alert').remove();
                }, 3000); // Remove the alert after 3 seconds
            </script>
        @endif
    <div class="col-md-6">
        <div class="card">
            <article class="card-body">
                <form action="{{route("user.store")}}" method="POST" class="border p-4 rounded">
                    @csrf
                    <h3 style="text-align:center">Add User</h3>
                    <div class="form-group">
                        <label for="inputname" class="col-sm-2 col-form-label">Name</label>
                        <div class="col-sm-6">
                        <input type="text" class="form-control" id="name" name="name">
                            @error('name')
                                <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputname" class="col-sm-2 col-form-label">Email</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" id="email" name="email">
                            @error('email')
                                <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputname" class="col-sm-2 col-form-label">password</label>
                        <div class="col-sm-6">
                        <input type="text" class="form-control" id="password" name="password">
                            @error('password')
                                <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row" style="text-align:center">
                        <button type="submit" class="btn btn-primary btn-block">ADD</button>
                    </div>
                </form>
            </article> <!-- card-body end .// -->
        </div> <!-- card.// -->
    </div> <!-- col.//-->
</div> <!-- row.//-->
</div> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
 <script>
  flatpickr('#start_date',
    {
      dateFormat:"Y-m-d",
    }
  );
 </script>
</body>
</html>
</x-base-layout>