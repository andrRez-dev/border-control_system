<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\People;
use App\Models\Cars;
use App\Models\Workers;

class SearchController extends Controller
{

    public function search(Request $req, People $people, Cars $cars, Workers $workers){
        $query = $req->get('q');
        $table = $req->get('table');
        
        $allowedTables = ['people', 'workers', 'cars'];

        if (!in_array($table, $allowedTables)) {
            return response()->json([], 400);
        }

        if($table == 'people'){
            $this->model = $people;
        }
        else if($table == 'cars'){
            $this->model = $cars;

            $results = $this->model
            ->where('plate_number', 'like', '%' . $query . '%')
            ->orWhere('id', $query)
            ->limit(10)
            ->select('id', 'brand', 'model', 'plate_number')
            ->get();

            return response()->json($results);
        }
        else if($table == 'workers'){
            $this->model = $workers;
        }

        $results = $this->model
        ->where('name', 'like', '%' . $query . '%')
        ->orWhere('surname', 'like', '%' . $query . '%')
        ->orWhere('id', $query)
        ->limit(10)
        ->select('id', 'name', 'surname')
        ->get();

        return response()->json($results);

    }
}
