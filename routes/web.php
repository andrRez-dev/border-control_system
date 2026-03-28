<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeopleController;
use App\Http\Controllers\WorkersController;
use App\Http\Controllers\CarsController;
use App\Http\Controllers\ExecutionsController;
use App\Http\Controllers\SearchController;

Route::get('/', function () {
    return view('home');
});

Route::get('/people', [PeopleController::class, 'view']);
Route::post('people', [PeopleController::class, 'add']);
Route::match(['GET', 'POST'], 'people/edit/{id}', [PeopleController::class, 'edit']);
Route::get('/people/delete/{id}', [PeopleController::class, 'delete']);

Route::get('/workers', [WorkersController::class, 'view']);
Route::post('workers', [WorkersController::class, 'add']);
Route::match(['GET', 'POST'], 'workers/edit/{id}', [WorkersController::class, 'edit']);
Route::get('/workers/delete/{id}', [WorkersController::class, 'delete']);

Route::get('/cars', [CarsController::class, 'view']);
Route::post('cars', [CarsController::class, 'add']);
Route::match(['GET', 'POST'], 'cars/edit/{id}', [CarsController::class, 'edit']);
Route::get('/cars/delete/{id}', [CarsController::class, 'delete']);

Route::get('/executions', [ExecutionsController::class, 'view']);
Route::post('executions', [ExecutionsController::class, 'add']);
Route::match(['GET', 'POST'], 'executions/edit/{id}', [ExecutionsController::class, 'edit']);
Route::get('/executions/delete/{id}', [ExecutionsController::class, 'delete']);

Route::get('search/', [SearchController::class, 'search']);