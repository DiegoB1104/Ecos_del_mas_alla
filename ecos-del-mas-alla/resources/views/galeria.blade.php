@extends('layouts.app')

@section('title', 'Galería - Colombia: Ecos del Más Allá')

@section('content')
<div class="container">
    <div class="section-container fade-in">
        <h1 class="section-title">GALERÍA</h1>
        <p class="section-text">
            Descubre los momentos detrás de cámaras de nuestras investigaciones paranormales. 
            Cada imagen captura la esencia de nuestras expediciones, los lugares visitados y los 
            momentos más impactantes de nuestras aventuras por Colombia.
        </p>
        <p class="section-text">
            Estas fotografías te permitirán adentrarte en el mundo de "Colombia: Ecos del Más Allá" 
            y conocer los lugares donde hemos documentado fenómenos inexplicables, testimonios 
            escalofriantes y encuentros con lo desconocido.
        </p>
    </div>

    <!-- Galería de Imágenes -->
    <div class="gallery-grid fade-in">
        <!-- Imagen 1 -->
        <div class="gallery-item">
            <a href="{{ asset('images/gallery/gallery-1.jpg') }}" data-lightbox="galeria" data-title="Investigación en Sucre - Lugar embrujado">
                <img src="{{ asset('images/gallery/gallery-1.jpg') }}" alt="Investigación en Sucre">
            </a>
        </div>

        <!-- Imagen 2 -->
        <div class="gallery-item">
            <a href="{{ asset('images/gallery/gallery-2.jpg') }}" data-lightbox="galeria" data-title="Equipo de investigación durante expedición nocturna">
                <img src="{{ asset('images/gallery/gallery-2.jpg') }}" alt="Equipo de investigación">
            </a>
        </div>

        <!-- Imagen 3 -->
        <div class="gallery-item">
            <a href="{{ asset('images/gallery/gallery-3.jpg') }}" data-lightbox="galeria" data-title="Lugar histórico con actividad paranormal">
                <img src="{{ asset('images/gallery/gallery-3.jpg') }}" alt="Lugar histórico">
            </a>
        </div>

        <!-- Imagen 4 -->
        <div class="gallery-item">
            <a href="{{ asset('images/gallery/gallery-4.jpg') }}" data-lightbox="galeria" data-title="Momento capturado durante investigación">
                <img src="{{ asset('images/gallery/gallery-4.jpg') }}" alt="Momento de investigación">
            </a>
        </div>

        <!-- Imagen 5 -->
        <div class="gallery-item">
            <a href="{{ asset('images/gallery/gallery-5.jpg') }}" data-lightbox="galeria" data-title="Equipamiento utilizado en investigaciones">
                <img src="{{ asset('images/gallery/gallery-5.jpg') }}" alt="Equipamiento">
            </a>
        </div>

        <!-- Imagen 6 -->
        <div class="gallery-item">
            <a href="{{ asset('images/gallery/gallery-6.jpg') }}" data-lightbox="galeria" data-title="Lugar de interés paranormal en Colombia">
                <img src="{{ asset('images/gallery/gallery-6.jpg') }}" alt="Lugar de interés">
            </a>
        </div>
    </div>

    <!-- Mensaje informativo -->
    <div class="section-container fade-in" style="margin-top: 3rem;">
        <p class="section-text" style="font-size: 0.95rem;">
            <em>Nota: Las imágenes de ejemplo se mostrarán cuando los archivos estén disponibles en la carpeta 
            <code>public/images/gallery/</code>. Por ahora, puedes agregar tus propias imágenes siguiendo el formato 
            <code>gallery-1.jpg</code>, <code>gallery-2.jpg</code>, etc.</em>
        </p>
    </div>

    <!-- Botón para regresar -->
    <div class="text-center fade-in" style="margin: 3rem 0;">
        <a href="{{ route('home') }}" class="btn-paranormal">Volver al Inicio</a>
    </div>
</div>

@push('styles')
<style>
    /* Estilos adicionales para lightbox */
    .lb-overlay {
        background: rgba(0, 0, 0, 0.95) !important;
    }
    
    .lb-container {
        background: rgba(5, 5, 5, 0.98) !important;
    }
    
    .lb-dataContainer {
        background: rgba(5, 5, 5, 0.95) !important;
    }
</style>
@endpush

@push('scripts')
<script>
    // Configuración de Lightbox
    lightbox.option({
        'resizeDuration': 200,
        'wrapAround': true,
        'fadeDuration': 300,
        'imageFadeDuration': 300,
        'showImageNumberLabel': true,
        'alwaysShowNavOnTouchDevices': true
    });
</script>
@endpush
@endsection

