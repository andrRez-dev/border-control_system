@include('_partials.header')

<h1 class="ms-2">{{$data['title']}}</h1>

<form action="/workers/edit/{{$worker->id}}" method="post">
            @csrf
            <div class="row m-2">
                <label class="col-2 col-form-label">Name</label>
                <div class="col-2">
                    <input type="text" class="form-control" name="name" placeholder="Name" value="{{$worker->name}}" autocomplete="off" required>
                </div>
            </div>

            <div class="row m-2">
                <label class="col-2 col-form-label">Surname</label>
                <div class="col-2">
                    <input type="text" class="form-control" name="surname" placeholder="Surname" value="{{$worker->surname}}" autocomplete="off" required>
                </div>
            </div>

            <div class="row m-2">
                <label class="col-2 col-form-label">Is on Duty?</label>
                <div class="col-2">
                    <select class="form-control" name="onDuty" value="{{$worker->onDuty}}" required>
                        @if($worker->onDuty == 1)
                        <option selected value="1">On Duty</option>
                        <option value="0">NOT on Duty</option>
                        @else
                        <option value="1">On Duty</option>
                        <option selected value="0">NOT on Duty</option>
                        @endif
                    </select>
                    <!-- <input type="text" class="form-control" list="onDuty_list" name="onDuty" value="{{$worker->onDuty}}" autocomplete="off" required>
                    <datalist id="onDuty_list">
                        <option value="1">True</option>
                        <option value="0">False</option>
                    </datalist> -->
                </div>
            </div>

      </div>
      <div class="m-3 mt-4">
        <button type="button" class="btn btn-danger" onclick="window.location.href='/workers';">Close</button>
        <button type="submit" class="btn btn-success">Save changes</button>
      </div>
      </form>