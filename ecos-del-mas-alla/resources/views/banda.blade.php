@extends('layouts.app')

@section('title', 'Banda Sonora - Colombia: Ecos del Más Allá')

@section('content')
<div class="container">
    <div class="section-container fade-in">
        <h1 class="section-title">BANDA SONORA</h1>
        <p class="section-text">
            La música es el alma de cada investigación paranormal. Cada melodía ha sido cuidadosamente seleccionada 
            para crear una atmósfera única que te transportará a los lugares más misteriosos de Colombia. 
            Sumérgete en los sonidos que acompañan nuestras expediciones y siente la energía del más allá.
        </p>
        <p class="section-text">
            Estas composiciones musicales han sido creadas específicamente para acompañar nuestros episodios, 
            creando una experiencia inmersiva que complementa cada historia, cada testimonio y cada encuentro 
            con lo desconocido.
        </p>
    </div>

    <!-- Reproductor de Audio 1 -->
    <div class="audio-player-container fade-in">
        <h3 class="audio-title">Tema Principal - Ecos del Más Allá</h3>
        <p class="section-text" style="text-align: center; margin-bottom: 1.5rem;">
            La melodía principal que introduce cada episodio, creando el ambiente perfecto para adentrarse 
            en los misterios paranormales de Colombia.
        </p>
        <audio controls class="audio-player">
            <source src="{{ asset('audio/tema-principal.mp3') }}" type="audio/mpeg">
            <source src="{{ asset('audio/tema-principal.ogg') }}" type="audio/ogg">
            Tu navegador no soporta el elemento de audio.
        </audio>
        <p class="section-text" style="font-size: 0.9rem; text-align: center; margin-top: 1rem; color: var(--color-text-muted);">
            <em>Nota: El archivo de audio se cargará cuando esté disponible.</em>
        </p>
    </div>

    <!-- Reproductor de Audio 2 -->
    <div class="audio-player-container fade-in">
        <h3 class="audio-title">Ambiente Paranormal - Investigación Nocturna</h3>
        <p class="section-text" style="text-align: center; margin-bottom: 1.5rem;">
            Una composición atmosférica que evoca la tensión y el misterio de nuestras investigaciones 
            en los lugares más enigmáticos del país.
        </p>
        <audio controls class="audio-player">
            <source src="{{ asset('audio/ambiente-paranormal.mp3') }}" type="audio/mpeg">
            <source src="{{ asset('audio/ambiente-paranormal.ogg') }}" type="audio/ogg">
            Tu navegador no soporta el elemento de audio.
        </audio>
        <p class="section-text" style="font-size: 0.9rem; text-align: center; margin-top: 1rem; color: var(--color-text-muted);">
            <em>Nota: El archivo de audio se cargará cuando esté disponible.</em>
        </p>
    </div>

    <!-- Botón para regresar -->
    <div class="text-center fade-in" style="margin: 3rem 0;">
        <a href="{{ route('home') }}" class="btn-paranormal">Volver al Inicio</a>
    </div>
</div>

@push('styles')
<style>
    .audio-player {
        background: rgba(10, 10, 10, 0.8);
        border-radius: 5px;
        outline: none;
    }
    
    .audio-player::-webkit-media-controls-panel {
        background-color: rgba(10, 10, 10, 0.9);
    }
    
    .audio-player::-webkit-media-controls-play-button,
    .audio-player::-webkit-media-controls-timeline,
    .audio-player::-webkit-media-controls-current-time-display,
    .audio-player::-webkit-media-controls-time-remaining-display,
    .audio-player::-webkit-media-controls-mute-button,
    .audio-player::-webkit-media-controls-volume-slider {
        filter: invert(1);
    }
</style>
@endpush
@endsection

