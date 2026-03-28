<div class="modal fade" id="executionsModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ModalLabel">Adding execution</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      @if($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
            const modalElement = document.getElementById('executionsModal');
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
        <form action="/executions" method="post">
            @csrf
            <div class="row m-2">
                <label class="col-2 col-form-label">Worker ID</label>
                <div class="col-5">
                    <input type="text" class="form-control" list="worker_id_list" id="worker_id" name="worker_id_list" placeholder="Worker ID" autocomplete="off" required>
                    <datalist id="worker_id_list">
                        
                    </datalist>
                </div>
            </div>

            <div class="row m-2">
                <label class="col-2 col-form-label">Person ID</label>
                <div class="col-5">
                    <input type="text" class="form-control" list="person_id_list" id="person_id" name="person_id_list" placeholder="Person ID" autocomplete="off" required>
                    <datalist id="person_id_list">
                        
                    </datalist>
                </div>
            </div>
            <div class="row m-2">
                <label class="col-2 col-form-label">Car ID</label>
                <div class="col-5">
                <input type="text" class="form-control" list="car_id_list" id="car_id" name="car_id_list" placeholder="Car ID" autocomplete="off" required>
                    <datalist id="car_id_list">
                        
                    </datalist>
                </div>
            </div>
            <div class="row m-2">
                <label class="col-2 col-form-label">Direction</label>
                <div class="col-5 ms-1">
                    <select class="form-select" aria-label="Default select example" name="direction">
                        <option value="in">In</option>
                        <option value="out">Out</option>
                    </select>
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
    <img src="/storage/add.png" style="width: 2.5%; margin-left: 22%;" data-toggle="modal" data-target="#executionsModal" alt="">
</div>
<div class="d-flex mt-2">
@include('_partials.sidePanel')




<table class="table table-hover text-center ms-3 border border-light border-4" style="width: 79%;">
        <thead class="table-info">
            <tr>
                <th>ID</th>
                <th>Worker ID</th>
                <th>Person ID</th>
                <th>Car ID</th>
                <th>Direction</th>
                <th>Date</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($executions as $execution)
            <tr>
                <td>{{ $execution->id }}</td>
                <td>{{ $execution->worker_id }}</td>
                <td>{{ $execution->people_id }}</td>
                <td>{{ $execution->car_id }}</td>
                <td>{{ $execution->direction }}</td>
                <td>{{ $execution->date }}</td>
                <td class="text-end">
                    <a class="me-1 text-warning" href="/executions/edit/{{$execution->id}}"><i class="fa-solid fa-pen"></i>Edit</a>
                    <a class="text-danger"href="/executions/delete/{{$execution->id}}" onclick="return confirm('Confirm deletion?')"><i class="fa-solid fa-trash"></i>Delete</a>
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