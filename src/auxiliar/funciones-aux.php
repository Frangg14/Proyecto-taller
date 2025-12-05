<?php

function contrasenyaGenerada($tam) {
    $pass = "";
    $patron = "123456789abcdefghijklmnopqrstuvwxyz_{}!@#$%^&*/-";
    $max = strlen($patron) - 1; //Longitud de la cadena
    for($i = 0; $i < $tam; $i++) {
        $pass .= substr($patron, mt_rand(0, $max), 1); //Para concatenar cada caracter. substr para que me lo devuelva como string
    }
    return $pass;
}

function subirArchivo(){
    $carpetas = scandir(__DIR__);
    //Si no está la carpeta
    if (!array_search('multimedia', $carpetas)){
        mkdir(__DIR__ . "/multimedia"); //La crea
        move_uploaded_file($_FILES['img-vehiculo']['tmp_name'], __DIR__ . "/multimedia/" . $_FILES['img-vehiculo']['name']);
        //Mueve el archivo, que se desea subir
    } else {
        //Si está la carpeta, se sube directamente el archivo
        move_uploaded_file($_FILES['img-vehiculo']['tmp_name'], __DIR__ . "/multimedia/" . $_FILES['img-vehiculo']['name']);
    }
}