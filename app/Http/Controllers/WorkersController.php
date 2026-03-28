<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Workers;

class WorkersController extends Controller
{
    public function __construct(Workers $workers){
        $this->workersModel = $workers;
    }

    public function view(){
        $data = array(
            'source' => 'workers',
        );
        return view('workers', ['workers' => $this->workersModel->all(), 'data' => $data]);
    }

    public function add(Request $req){
        $this->workersModel->name = $req->input('name');
        $this->workersModel->surname = $req->input('surname');

        $this->workersModel->save();

        return redirect()->to('/workers');
    }

    public function edit($id, Request $req){
        $data = array(
            'title' => 'Edit worker',
        );
        if($req->isMethod('POST')){
            $this->workersModel = Workers::find($id);
            $this->workersModel->name = $req->input('name');
            $this->workersModel->surname = $req->input('surname');
            $this->workersModel->onDuty = $req->input('onDuty');

            $this->workersModel->save();

            return redirect()->to('/workers');
        }
        return view('worker', ['data' => $data, 'worker' => $this->workersModel->find($id)]);

    }

    public function delete($id){
            $this->workersModel->find($id)->delete();
        return redirect()->to('/workers');

    }
}
