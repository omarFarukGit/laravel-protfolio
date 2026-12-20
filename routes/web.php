<?php

use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\UserController;
use App\Models\Project;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

// $projects=[
//     [
//         'title'=>'Project 1',
//         'description'=>'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptatum.'
//     ],
//     [
//         'title'=>'Project 2',
//         'description'=>'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptatum.'
//     ],
//     [
//         'title'=>'Project 3',
//         'description'=>'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptatum.'
//     ]
// ];

$projects=Project::all();

    return view('home',['name'=>'John Doe','projects'=>$projects]);
});

Route::redirect('/home','/');

Route::get('/about/{name}',function($name){
    return view('about',['name'=>$name]);
});

// Route::resource('admin/projects',ProjectController::class);
Route::resource('admin/projects',ProjectController::class)->except(['show']);

Route::get('/users',[UserController::class,'index']);
Route::view('/about','about',['name'=>'John Doe']);

