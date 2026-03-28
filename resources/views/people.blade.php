<div class="modal fade" id="peopleModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ModalLabel">Adding person</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
        <form action="/people" method="post">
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
            <div class="row m-2">
                <label class="col-2 col-form-label">Birthday</label>
                <div class="col-5">
                    <input type="date" class="form-control" name="birthday" placeholder="Birthday" autocomplete="off" required>
                </div>
            </div>
            <div class="row m-2">
                <label class="col-2 col-form-label">Citizenship</label>
                <div class="col-5 ms-1">
                    <input type="text" class="form-control" list="citizenship" name="citizenship" required>
                    <datalist id="citizenship">
                        @foreach($data['countries'] as $country)
                                <option value="{{ $country['name'] }}">{{ $country['name'] }}</option>
                        @endforeach
                        
                    </datalist>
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
    <img src="/storage/add-user.png" style="width: 2.5%; margin-left: 22%;" data-toggle="modal" data-target="#peopleModal" alt="">
</div>

<div class="d-flex mt-2">
@include('_partials.sidePanel')




<table class="table table-hover text-center ms-3 border border-light border-4" style="width: 79%;">
        <thead class="table-info">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Surname</th>
                <th>Birthday</th>
                <th>Citizenship</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($people as $person)
            <tr>
                <td>{{ $person->id }}</td>
                <td>{{ $person->name }}</td>
                <td>{{ $person->surname }}</td>
                <td>{{ $person->birthday }}</td>
                <td>{{ $person->citizenship }}</td>
                <td class="text-end">
                    <a class="me-1 text-warning" href="/people/edit/{{$person->id}}"><i class="fa-solid fa-pen"></i>Edit</a>
                    <a class="text-danger"href="/people/delete/{{$person->id}}" onclick="return confirm('Confirm deletion?')"><i class="fa-solid fa-trash"></i>Delete</a>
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