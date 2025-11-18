<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ParanormalController extends Controller
{
    /**
     * Muestra la página principal con el mapa interactivo
     */
    public function index()
    {
        return view('home');
    }

    /**
     * Muestra la página de banda sonora
     */
    public function banda()
    {
        return view('banda');
    }

    /**
     * Muestra la galería de imágenes
     */
    public function galeria()
    {
        return view('galeria');
    }
}

