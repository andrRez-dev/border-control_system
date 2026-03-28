<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Cars;

use App\Rules\IsOwnerId;

class CarsController extends Controller
{
    public function __construct(Cars $cars){
        $this->carsModel = $cars;
    }

    public function view(){
        $data = array(
            'source' => 'cars',
        );
        return view('cars', ['cars' => $this->carsModel->all(), 'data' => $data]);
    }

    public function add(Request $req){
        $req->validate([
            'person_id_list' => new IsOwnerId,
            'brand' => 'required|string',
            'model' => 'required|string',
            'plate_number' => 'required'
        ]);

        $this->carsModel->owner_id = $req->input('person_id_list');
        $this->carsModel->brand = $req->input('brand');
        $this->carsModel->model = $req->input('model');
        $this->carsModel->plate_number = $req->input('plate_number');

        $this->carsModel->save();

        return redirect()->to('/cars');
    }

    public function edit($id, Request $req){
        $data = array(
            'title' => 'Edit car',
        );
        
        if($req->isMethod('POST')){
            $req->validate([
                'person_id_list' => new IsOwnerId,
                'brand' => 'required|string',
                'model' => 'required|string',
                'plate_number' => 'required'
            ]);
            $this->carsModel = Cars::find($id);
            $this->carsModel->owner_id = $req->input('person_id_list');
            $this->carsModel->brand = $req->input('brand');
            $this->carsModel->model = $req->input('model');
            $this->carsModel->plate_number = $req->input('plate_number');

            $this->carsModel->save();

            return redirect()->to('/cars');
        }
        return view('car', ['data' => $data, 'car' => $this->carsModel->find($id)]);

    }

    public function delete($id){
            $this->carsModel->find($id)->delete();
        return redirect()->to('/cars');

    }
}
