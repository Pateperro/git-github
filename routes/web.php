<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    echo "********************* Variables y tipos de variables *********************  <br><br> ";

    $name = "Miguel Vargas"; // variable de tipo string

    echo $name; 

    $age = rand(18, 40); // variable tipo entero / integer
    $heigth = 1.86; // variable tipo float o decimal

    $isLogin = true; 

    echo "<br>";
    echo "Mi nombre es $name, tengo $age años y mido $heigth metros <br>";

    echo "<br>";
    echo "********************* Estrucutra de control *********************  <br><br> ";
    echo "<br>";

    $messege = "Hola soy $name";

    if ($age >= 18) {
        $messege .= "Eres mayor de edad <br>";
    
    } else if ($age > 50) {
        $messege .= "Eres Adulto mayor <br>";

    } else {
        $messege .= "Eres menor de edad <br>";

    }

    $messege.= "".($isLogin? "Ya estas logueado": "No estas logueado");

});
