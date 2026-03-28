@include('_partials.header')

<h1 class="ms-2">{{$data['title']}}</h1>

@if($errors->any())
<div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error) 
                <li>{{$error}}</li>
                @endforeach
            </ul>
        </div>
@endif

<form action="/executions/edit/{{$execution->id}}" method="post">
@csrf
            <div class="row m-2">
                <label class="col-2 col-form-label">Worker ID</label>
                <div class="col-2">
                    <input type="text" class="form-control" list="worker_id_list" id="worker_id" name="worker_id_list" placeholder="Worker ID" value="{{$execution->worker_id}}" autocomplete="off" required>
                    <datalist id="worker_id_list">
                        
                    </datalist>
                </div>
            </div>

            <div class="row m-2">
                <label class="col-2 col-form-label">Person ID</label>
                <div class="col-2">
                    <input type="text" class="form-control" list="person_id_list" id="person_id" name="person_id_list" placeholder="Person ID"  value="{{$execution->people_id}}"autocomplete="off" required>
                    <datalist id="person_id_list">
                        
                    </datalist>
                </div>
            </div>
            <div class="row m-2">
                <label class="col-2 col-form-label">Car ID</label>
                <div class="col-2">
                <input type="text" class="form-control" list="car_id_list" id="car_id" name="car_id_list" placeholder="Car ID" value="{{$execution->car_id}}" autocomplete="off" required>
                    <datalist id="car_id_list">
                        
                    </datalist>
                </div>
            </div>
            <div class="row m-2">
                <label class="col-2 col-form-label">Direction</label>
                <div class="col-2">
                    <select class="form-select" aria-label="Default select example" name="direction" value="{{$execution->direction}}">
                        <option value="in">In</option>
                        <option value="out">Out</option>
                    </select>
                </div>
            </div>

      </div>
      <div class="m-3 mt-4">
        <button type="button" class="btn btn-danger" onclick="window.location.href='/executions';">Close</button>
        <button type="submit" class="btn btn-success">Save changes</button>
      </div>
      </form>