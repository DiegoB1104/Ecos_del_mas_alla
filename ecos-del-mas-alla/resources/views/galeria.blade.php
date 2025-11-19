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

    @if($galleryImages->isNotEmpty())
        <div class="gallery-grid fade-in">
            @foreach($galleryImages as $image)
                <div class="gallery-item">
                    <a href="{{ asset('storage/' . $image->image_path) }}" data-lightbox="galeria" data-title="{{ $image->title }}@if($image->caption) - {{ $image->caption }}@endif">
                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->title }}">
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="section-container fade-in" style="margin-top: 3rem;">
            <p class="section-text" style="font-size: 0.95rem;">
                <em>Todavía no hay imágenes en la galería. En cuanto las subas desde el panel administrativo, aparecerán aquí automáticamente.</em>
            </p>
        </div>
    @endif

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

