<?php

namespace Controller;

use Model\Pelicula;
use View\VistaPelicula;

class PeliculaController
{
    private VistaPelicula $vista;

    public function __construct(VistaPelicula $vista)
    {
        $this->vista = $vista;
    }

    public function mostrarPeliculas()
    {
        $peli1 = new Pelicula("Interestelar", "Ciencia Ficción", 2.3, "PG-13");
        $peli1->agregarCalificacion(5);
        $peli1->agregarCalificacion(4);
        $peli1->agregarCalificacion(5);
        $peli1->agregarCalificacion(10);

        $peli2 = new Pelicula("Hoppers", "Animación", 1.8, "Todo público");
        $peli2->agregarCalificacion(5);
        $peli2->agregarCalificacion(5);
        $peli2->agregarCalificacion(4);

        $peli3 = new Pelicula("En donde estan las rubias?", "Drama  y comedia", 3, "+18");
        $peli3->agregarCalificacion(5);
        $peli3->agregarCalificacion(4);
        $peli3->agregarCalificacion(0);

        $peli4 = new Pelicula("El dictador","Comedia",2,"+18");
        $peli4->agregarCalificacion(2);
        $peli4->agregarCalificacion(3);
        $peli4->agregarCalificacion(0);
        $peliculas = [$peli1, $peli2, $peli3, $peli4];

        return $this->vista->mostrarCatalogo($peliculas);
    }
}
