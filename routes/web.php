<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    echo "********************* Variables y tipos de variables <br><br> ";

    $name = "Miguel Vargas"; // variable de tipo string

    echo $name; 

    $age = rand(18, 40); // variable tipo entero / integer
    $heigth = 1.86; // variable tipo float o decimal

    $isLogin = true; 

    echo "<br>";
    echo "Mi nombre es $name, tengo $age años y mido $heigth metros <br>";

});
