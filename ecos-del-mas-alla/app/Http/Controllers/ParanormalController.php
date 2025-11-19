<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\GalleryImage;

class ParanormalController extends Controller
{
    /**
     * Muestra la página principal con el mapa interactivo
     */
    public function index()
    {
        $chapters = Chapter::latest()->get();
        $featuredChapter = $chapters->first();

        return view('home', compact('chapters', 'featuredChapter'));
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
        $galleryImages = GalleryImage::latest()->get();

        return view('galeria', compact('galleryImages'));
    }
}

