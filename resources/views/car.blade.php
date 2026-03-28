@include('_partials.header')

<h1 class="ms-2">{{$data['title']}}</h1>

@if($errors->any())
        <!-- <script>
            document.addEventListener('DOMContentLoaded', function() {
            const modalElement = document.getElementById('carsModal');
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
            });
        </script> -->
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error) 
                <li>{{$error}}</li>
                @endforeach
            </ul>
        </div>
        @endif

<form action="/cars/edit/{{$car->id}}" method="post">
            @csrf
            <div class="row m-2">
                <label class="col-2 col-form-label">Owner ID</label>
                <div class="col-2">
                    <input type="text" class="form-control" list="person_id_list" id="person_id" name="person_id_list" placeholder="Owner ID" value="{{$car->owner_id}}" autocomplete="off" required>
                    <datalist id="person_id_list">
                        
                    </datalist>
                </div>
            </div>

            <div class="row m-2">
                <label class="col-2 col-form-label">Brand</label>
                <div class="col-2">
                    <input type="text" class="form-control" name="brand" placeholder="Brand" value="{{$car->brand}}" autocomplete="off" required>
                </div>
            </div>

            <div class="row m-2">
                <label class="col-2 col-form-label">Model</label>
                <div class="col-2">
                    <input type="text" class="form-control" name="model" value="{{$car->model}}" autocomplete="off" required>
                </div>
            </div>
            <div class="row m-2">
                <label class="col-2 col-form-label">Plate Number</label>
                <div class="col-2">
                    <input type="text" class="form-control" name="plate_number" value="{{$car->plate_number}}" autocomplete="off" required>
                </div>
            </div>

      </div>
      <div class="m-3 mt-4">
        <button type="button" class="btn btn-danger" onclick="window.location.href='/cars';">Close</button>
        <button type="submit" class="btn btn-success">Save changes</button>
      </div>
      </form>