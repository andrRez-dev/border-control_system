<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Executions;
use App\Rules\IsOwnerId;
use App\Rules\IsWorkerId;
use App\Rules\IsCarId;
use App\Rules\IsDirection;

class ExecutionsController extends Controller
{
    public function __construct(Executions $executions){
        $this->executionsModel = $executions;
    }

    public function view(){
        $data = array(
            'source' => 'executions',
        );
        return view('executions', ['executions' => $this->executionsModel->all(), 'data' => $data]);
    }

    public function add(Request $req){
        $validation = $req->validate([
            'worker_id_list' => ['required', 'integer', new IsWorkerId],
            'person_id_list' => ['required', 'integer', new IsOwnerId],
            'car_id_list' => ['required', 'integer', new IsCarId],
            'direction' => ['required', 'string', new IsDirection],
        ]);
        $this->executionsModel->worker_id = $req->input('worker_id_list');
        $this->executionsModel->people_id = $req->input('person_id_list');
        $this->executionsModel->car_id = $req->input('car_id_list');
        $this->executionsModel->direction = $req->input('direction');

        $this->executionsModel->save();

        return redirect()->to('/executions');
    }

    public function edit($id, Request $req){
        $data = array(
            'title' => 'Edit execution',
        );
        if($req->isMethod('POST')){
            $validation = $req->validate([
                'worker_id_list' => ['required', 'integer', new IsWorkerId],
                'person_id_list' => ['required', 'integer', new IsOwnerId],
                'car_id_list' => ['required', 'integer', new IsCarId],
                'direction' => ['required', 'string', new IsDirection],
            ]);
            $this->executionsModel = Executions::find($id);
            $this->executionsModel->worker_id = $req->input('worker_id_list');
            $this->executionsModel->people_id = $req->input('person_id_list');
            $this->executionsModel->car_id = $req->input('car_id_list');
            $this->executionsModel->direction = $req->input('direction');


            $this->executionsModel->save();

            return redirect()->to('/executions');
        }
        return view('execution', ['data' => $data, 'execution' => $this->executionsModel->find($id)]);

    }

    public function delete($id){
        $this->executionsModel->find($id)->delete();
        return redirect()->to('/executions');

    }
}
