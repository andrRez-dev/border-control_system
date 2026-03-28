

<!-- Modal -->
<div class="modal fade" id="workersModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Adding worker</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
        <form action="/workers" method="post">
            @csrf
            <div class="row m-2">
                <label class="col-2 col-form-label">Name</label>
                <div class="col-5">
                    <input type="text" class="form-control" name="name" placeholder="Name" autocomplete="off" required>
                </div>
            </div>

            <div class="row m-2">
                <label class="col-2 col-form-label">Surname</label>
                <div class="col-5">
                    <input type="text" class="form-control" name="surname" placeholder="Surname" autocomplete="off" required>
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
    <img src="/storage/add-user.png" style="width: 2.5%; margin-left: 22%;" data-toggle="modal" data-target="#workersModal" alt="">
</div>

<div class="d-flex mt-2">
@include('_partials.sidePanel')




<table class="table table-hover text-center ms-3 border border-light border-4" style="width: 79%;">
        <thead class="table-info">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Surname</th>
                <th>OnDuty</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($workers as $worker)
            <tr>
                <td>{{ $worker->id }}</td>
                <td>{{ $worker->name }}</td>
                <td>{{ $worker->surname }}</td>
                <td>{{ $worker->onDuty }}</td>
                <td class="text-end">
                    <a class="me-1 text-warning" href="/workers/edit/{{$worker->id}}"><i class="fa-solid fa-pen"></i>Edit</a>
                    <a class="text-danger"href="/workers/delete/{{$worker->id}}" onclick="return confirm('Confirm deletion?')"><i class="fa-solid fa-trash"></i>Delete</a>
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