<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\People;
use Rinvex\Country\CountryLoader;

class PeopleController extends Controller
{

    public function __construct(People $people){
        $this->peopleModel = $people;
    }

    public function view(){
        $countries = CountryLoader::countries();
        $data = array(
            'source' => 'people',
            'countries' => $countries,
        );
        return view('people', ['people' => $this->peopleModel->all(), 'data' => $data]);
    }

    public function add(Request $req){
        $this->peopleModel->name = $req->input('name');
        $this->peopleModel->surname = $req->input('surname');
        $this->peopleModel->birthday = $req->input('birthday');
        $this->peopleModel->citizenship = $req->input('citizenship');

        $this->peopleModel->save();

        return redirect()->to('/people');
    }

    public function edit($id, Request $req){
        $countries = CountryLoader::countries();
        $data = array(
            'title' => 'Edit person',
            'countries' => $countries,
        );
        if($req->isMethod('POST')){
            $this->peopleModel = People::find($id);
            $this->peopleModel->name = $req->input('name');
            $this->peopleModel->surname = $req->input('surname');
            $this->peopleModel->birthday = $req->input('birthday');
            $this->peopleModel->citizenship = $req->input('citizenship');

            $this->peopleModel->save();

            return redirect()->to('/people');
        }
        return view('person', ['data' => $data, 'person' => $this->peopleModel->find($id)]);

    }

    public function delete($id){
            $this->peopleModel->find($id)->delete();
        return redirect()->to('/people');

    }
}
