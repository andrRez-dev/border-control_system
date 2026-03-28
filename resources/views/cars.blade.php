<div class="modal fade" id="carsModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ModalLabel">Adding car</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        @if($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
            const modalElement = document.getElementById('carsModal');
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
            });
        </script>
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error) 
                <li>{{$error}}</li>
                @endforeach
            </ul>
        </div>
        @endif
        
        <form action="/cars" method="post">
            @csrf
            <div class="row m-2">
                <label class="col-2 col-form-label">Owner ID</label>
                <div class="col-5">
                    <input type="text" class="form-control" list="person_id_list" id="person_id" name="person_id_list" placeholder="Owner ID" autocomplete="off" required>
                    <datalist id="person_id_list">
                        
                    </datalist>
                </div>
            </div>

            <div class="row m-2">
                <label class="col-2 col-form-label">Brand</label>
                <div class="col-5">
                    <input type="text" class="form-control" name="brand" placeholder="Brand" autocomplete="off" required>
                </div>
            </div>
            <div class="row m-2">
                <label class="col-2 col-form-label">Model</label>
                <div class="col-5">
                    <input type="text" class="form-control" name="model" placeholder="Model" autocomplete="off" required>
                </div>
            </div>
            <div class="row m-2">
                <label class="col-2 col-form-label">Plate Number</label>
                <div class="col-5 ms-1">
                    <input type="text" class="form-control" name="plate_number" placeholder="Plate Number" autocomplete="off"  required>
                </div>
            </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
      </form>
    </div>
  </div>
</div>

@include('_partials.header')

<div class="mt-2">
    <img src="/storage/add-transport.png" style="width: 2.5%; margin-left: 22%;" data-toggle="modal" data-target="#carsModal" alt="">
</div>

<div class="d-flex mt-2">
@include('_partials.sidePanel')




<table class="table table-hover text-center ms-3 border border-light border-4" style="width: 79%;">
        <thead class="table-info">
            <tr>
                <th>ID</th>
                <th>Owner ID</th>
                <th>Brand</th>
                <th>Model</th>
                <th>Plate Number</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cars as $car)
            <tr>
                <td>{{ $car->id }}</td>
                <td>{{ $car->owner_id }}</td>
                <td>{{ $car->brand }}</td>
                <td>{{ $car->model }}</td>
                <td>{{ $car->plate_number }}</td>
                <td class="text-end">
                    <a class="me-1 text-warning" href="/cars/edit/{{$car->id}}"><i class="fa-solid fa-pen"></i>Edit</a>
                    <a class="text-danger"href="/cars/delete/{{$car->id}}" onclick="return confirm('Confirm deletion?')"><i class="fa-solid fa-trash"></i>Delete</a>
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot class="table-primary">
            <tr>
                <td colspan="10"></td>
            </tr>
        </tfoot>
    </table>



</div>

</body>
</html>