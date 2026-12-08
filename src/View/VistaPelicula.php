<?php

namespace View;

class VistaPelicula
{
    public function mostrarCatalogo(array $peliculas)
    {
        $resultado= "";

        foreach ($peliculas as $pelicula) {
            $duracionMinutos = $pelicula->convertirHorasAMinutos($pelicula->getDuracionHoras());
            $resultado.= "Título: " . $pelicula->getTitulo()
                . " | Género: " . $pelicula->getGenero()
                . " | Duración: " . $duracionMinutos . " min"
                . " | Clasificación: " . $pelicula->getClasificacion()
                . " | Promedio: " . $pelicula->calcularPromedio()
                . " " . $pelicula->recomendacion() . "<br>";
        }

        $resultado.= "<br>Total de películas registradas: " . count($peliculas) . "<br>";

        return $resultado;
    }
}
