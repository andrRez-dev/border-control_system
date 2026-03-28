<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Executions extends Model
{
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['id', 'worker_id', 'people_id', 'car_id', 'direction', 'date'];
}
