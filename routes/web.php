<?php

use Illuminate\Support\Facades\Route;
use PhpParser\Node\Stmt\Return_;

Route::get('/contacto', function () {   
    return view("formulario");
});

Route::get('/contacto/store', function () {   
    print_r($_POST);
}) -> name("contacto.store");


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

    $messege .= "" . ($isLogin ? "Ya estas logueado" : "No estas logueado");

    echo $messege;

    echo "<br>";
    echo "********************* Funciones *********************  <br><br> ";
    echo "<br>";

    echo printUser(age: $age, name: $name);

    printUserWithCallBack(name: $name, age: $age, callable: function () {
        echo "Esta es una funcion callback(lambda), saludos !!! <br>";
    });


    echo "<br>";
    echo "********************* Listas y mapas *********************  <br><br> ";
    echo "<br>";

    $lista = ["Miguel", "Vargas", 5, true];

    echo $lista[1];

    $ListProduc = [
        "Camiseta" => [
            "name" => "Camisa",
            "price" => 20.5,
            "stock" => 100,
            "isActive" => true
        ],
        "Pantalon" => [
            "name" => "Pantalon",
            "price" => 20.5,
            "stock" => 100,
            "isActive" => true
        ]

    ];

    echo $ListProduc["Camiseta"]["stock"];


    for ($i = 0; $i< count($lista); $i++){
        echo $lista[$i] . "<br>";
    }
    foreach ($ListProduc as $product) {
        echo $product["name"] . "-" . $product["price"] . "<br>";
    }

});


function printUser(string $name, int $age)
{
    return "El nombre del usuario es $name y su edad es $age años <br>";
}


function printUserWithCallBack(string $name, int $age, callable $callable)
{

    echo "Soy $name, tengo $age años <br>";
    $callable();
}
