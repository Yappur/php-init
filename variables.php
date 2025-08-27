<?php

// Forma de escribir un comentario en PHP

# Otra forma de escribir un comentario en PHP

/* Comentario de 
   múltiples
    líneas
     en PHP
*/

echo "Hello World en PHP \n";

// Tipos de datos
// String
// Integer
// Float o Double
// Boolean

// Variables

$my_string = "Esto es un string";
echo $my_string;


// el Nombre es Double
$my_float = 10.5;
echo "\n" . $my_float;

$my_int = 10;
echo "\n" . $my_int;

echo "\n" . $my_int + $my_float;

$my_boll = true;
echo "\n" . $my_boll;

echo "\n El valor de mi integer es $my_int y el valor de mi float es $my_float ";


//constantes

const MY_CONSTANT = "Esto es una constante";
echo "\n" . MY_CONSTANT;

// Array

$my_array= [$my_string, $my_float, $my_int, $my_boll];
echo "\n" . $my_array[0];
// print_r($my_array); 
// var_dump($my_array);

echo "\n El array tiene " . count($my_array) . " elementos";

// echo $my_array[4]; Error

// Diccionario

$my_dict = array("string" => $my_string, "int" => $my_int, "float" => $my_float, "bool" => $my_boll);
// echo "\n" . $my_dict["string"];

// Agregar elementos al array - Set

array_push($my_dict, "Nuevo elemento");
array_push($my_dict, "Nuevo elemento");

print_r($my_dict);
print_r(array_unique($my_dict)); // Elimina los elementos duplicados. Por ejem: Nuevo elemento

// Bucles

for ($index = 0; $index <= 10; $index++) {
    echo "\n El valor del índice es: $index";
}

foreach ($my_dict as $key => $value) {
    echo "\n La clave es: $key y el valor es: $value";
}

if ($my_int > 5 || $my_string == "Hola") {
    echo "\n El valor de my_int es mayor que 5";
} else if ($my_int == 5 ) {
    echo "\n El valor de my_int es igual a 5";
} else {
    echo "\n El valor de my_int es menor que 5";
} 

// Funciones
// una funcion sirve para reutilizar código y organizarlo mejor en bloques

function print_number($my_int) {
    echo "\n mi número es: $my_int";
}
function saludar() {
    echo "\n Hola a todos";
}

saludar();

print_number(10);

// Clases: sirven para crear objetos con propiedades y métodos. Estructuras con parametros y funciones.
// se usa constructores para inicializar las propiedades de la clase

class Persona {
  public $nombre;
  public $edad;

  function __construct($nombre, $edad) {
    $this->nombre = $nombre;
    $this->edad = $edad;
  }

}

$programador = new Persona("Mateo", 19);
echo "\n Mi nombre es: " . $programador->nombre . " y mi edad es: " . $programador->edad;

// print_r($programador); visualizar objeto

$programador-> nombre = "Juan";
$programador-> edad = 25;
echo "\n Mi nombre es: " . $programador->nombre . " y mi edad es: " . $programador->edad ;

echo gettype($programador); // gettype sirve para saber el tipo de dato de una variable

?>