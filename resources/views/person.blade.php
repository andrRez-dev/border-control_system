@include('_partials.header')

<h1 class="ms-2">{{$data['title']}}</h1>

<form action="/people/edit/{{$person->id}}" method="post">
            @csrf
            <div class="row m-2">
                <label class="col-2 col-form-label">Name</label>
                <div class="col-2">
                    <input type="text" class="form-control" name="name" placeholder="Name" value="{{$person->name}}" autocomplete="off" required>
                </div>
            </div>

            <div class="row m-2">
                <label class="col-2 col-form-label">Surname</label>
                <div class="col-2">
                    <input type="text" class="form-control" name="surname" placeholder="Surname" value="{{$person->surname}}" autocomplete="off" required>
                </div>
            </div>

            <div class="row m-2">
                <label class="col-2 col-form-label">Birthay date</label>
                <div class="col-2">
                    <input type="date" class="form-control" name="birthday" value="{{$person->birthday}}" autocomplete="off" required>
                </div>
            </div>
            <div class="row m-2">
                <label class="col-2 col-form-label">Citizenship</label>
                <div class="col-2">
                    <input type="text" class="form-control" list="citizenship" name="citizenship" value="{{$person->citizenship}}" autocomplete="off" required>
                    <datalist id="citizenship">
                        @foreach($data['countries'] as $country)
                                <option value="{{ $country['name'] }}">{{ $country['name'] }}</option>
                        @endforeach
                        
                    </datalist>
                </div>
            </div>

      </div>
      <div class="m-3 mt-4">
        <button type="button" class="btn btn-danger" onclick="window.location.href='/people';">Close</button>
        <button type="submit" class="btn btn-success">Save changes</button>
      </div>
      </form>