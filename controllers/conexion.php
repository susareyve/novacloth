<?php
$servidor="localhost";
$usuario="root";
$password="";
$db="novacloth";
$conexion="mysql_connect($servidor,$usuario,$password,$db)" or die (mysql_error());

if ($conexion){


    echo "se realizo la conexion";
} else {
    echo " no se realizo la conexion";
}

?>
