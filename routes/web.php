<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

$projects=[
    [
        'title'=>'Project 1',
        'description'=>'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptatum.'
    ],
    [
        'title'=>'Project 2',
        'description'=>'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptatum.'
    ],
    [
        'title'=>'Project 3',
        'description'=>'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptatum.'
    ]];
    return view('home',['name'=>'John Doe','projects'=>$projects]);
});
