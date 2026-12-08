<?php
require __DIR__ . "/vendor/autoload.php";
use Controller\PeliculaController;
use View\VistaPelicula;

$vista = new VistaPelicula();
$controller = new PeliculaController($vista);

echo $controller->mostrarPeliculas();
