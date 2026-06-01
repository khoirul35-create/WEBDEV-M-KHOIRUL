<?php

use Illuminate\Support\Facades\Route;
use App\Models\Training;
use App\Http\Controllers\TrainingController;

Route::get('/', function () {

    $trainings = Training::all();

    return view('welcome', compact('trainings'));

});
Route::resource('trainings', TrainingController::class);



