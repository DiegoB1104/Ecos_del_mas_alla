@extends('layouts.app')

@section('title', 'Home - Colombia: Ecos del Más Allá')

@section('content')
<div class="container">
    <!-- Sección Mapa e Información del Capítulo -->
    <div class="map-episode-section fade-in">
        <div class="row g-4 position-relative">
            <!-- SVG para la línea conectiva (fuera de las columnas para que se extienda) -->
            <svg class="connection-line" id="connectionLine" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 10; pointer-events: none; overflow: visible;">
                <line id="linePath" x1="0" y1="0" x2="100" y2="100" stroke="#8b0000" stroke-width="2" stroke-dasharray="5,5" opacity="0.6"/>
            </svg>
            
            <!-- Columna del Mapa -->
            <div class="col-lg-6">
                <div class="map-container-wrapper">
                    <div class="map-container" id="mapContainer">
                        <div id="map"></div>
                    </div>
                </div>
            </div>
            
            <!-- Columna de Información del Capítulo -->
            <div class="col-lg-6">
                <div class="episode-card" id="episodeCard">
                    <h3 class="episode-title">SUCRE – TESORO PARANORMAL</h3>
                    <div class="episode-card-body">
                        <div class="episode-card-content">
                            <p class="episode-description">
                                Adéntrate en los misterios ocultos del departamento de Sucre, donde las leyendas y los fenómenos 
                                paranormales se entrelazan con la historia. En este episodio exploramos lugares embrujados, 
                                testimonios escalofriantes y encuentros con lo desconocido que han marcado a esta región de Colombia.
                            </p>
                            <a href="https://www.youtube.com" target="_blank" class="btn-paranormal episode-youtube-btn">
                                Ver Capítulo en YouTube
                            </a>
                        </div>
                        <div class="episode-card-image-section">
                            <div class="episode-image-wrapper">
                                <img src="{{ asset('images/LOGO SUCRE.png') }}" alt="Sucre" class="episode-image">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección Banda Sonora -->
    <div class="section-container fade-in">
        <h2 class="section-title">BANDA SONORA</h2>
        <p class="section-text">
            Sumérgete en la atmósfera misteriosa de nuestros episodios con una selección musical cuidadosamente elegida 
            que complementa cada investigación paranormal. La música es parte esencial de la experiencia, creando el 
            ambiente perfecto para adentrarse en los misterios del más allá.
        </p>
        <div class="text-center">
            <a href="{{ route('banda') }}" class="btn-paranormal">Explorar Banda Sonora</a>
        </div>
    </div>

    <!-- Sección Galería -->
    <div class="section-container fade-in">
        <h2 class="section-title">GALERÍA</h2>
        <p class="section-text">
            Descubre los momentos detrás de cámaras de nuestras investigaciones. Imágenes que capturan la esencia 
            de cada expedición, los lugares visitados y los momentos más impactantes de nuestras aventuras paranormales 
            por Colombia.
        </p>
        <div class="text-center">
            <a href="{{ route('galeria') }}" class="btn-paranormal">Ver Galería</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Inicializar el mapa
    document.addEventListener('DOMContentLoaded', function() {
        // Coordenadas de Sucre, Colombia (aproximadas)
        const sucreLat = 8.8143;
        const sucreLng = -74.7239;
        
        // Crear el mapa centrado en Colombia
        const map = L.map('map').setView([4.5709, -74.2973], 6);
        
        // Agregar capa de OpenStreetMap con estilo oscuro
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
            subdomains: 'abcd',
            maxZoom: 19
        }).addTo(map);
        
        // Crear icono personalizado rojo
        const redIcon = L.divIcon({
            className: 'custom-marker',
            html: '<div style="background-color: #8b0000; width: 20px; height: 20px; border-radius: 50%; border: 3px solid #fff; box-shadow: 0 0 10px rgba(139, 0, 0, 0.8); animation: pulse 2s infinite;"></div>',
            iconSize: [20, 20],
            iconAnchor: [10, 10]
        });
        
        // Agregar marcador en Sucre
        const marker = L.marker([sucreLat, sucreLng], { icon: redIcon }).addTo(map);
        
        // Función para actualizar la línea conectiva
        function updateConnectionLine() {
            const mapContainer = document.getElementById('mapContainer');
            const episodeCard = document.getElementById('episodeCard');
            const connectionLine = document.getElementById('connectionLine');
            const sectionContainer = mapContainer.closest('.map-episode-section .row');
            
            if (!mapContainer || !episodeCard || !connectionLine || !sectionContainer) return;
            
            // Obtener posición del marcador en píxeles dentro del mapa
            const markerPoint = map.latLngToContainerPoint([sucreLat, sucreLng]);
            
            // Obtener posiciones de los elementos
            const mapRect = mapContainer.getBoundingClientRect();
            const cardRect = episodeCard.getBoundingClientRect();
            const sectionRect = sectionContainer.getBoundingClientRect();
            
            // Calcular posición del marcador relativa al contenedor de la sección
            const markerX = mapRect.left - sectionRect.left + markerPoint.x;
            const markerY = mapRect.top - sectionRect.top + markerPoint.y;
            
            // Calcular posición del inicio de la tarjeta relativa al contenedor
            const cardStartX = cardRect.left - sectionRect.left;
            const cardStartY = cardRect.top - sectionRect.top + (cardRect.height / 2); // Centro vertical de la tarjeta
            
            // Convertir a porcentajes para el SVG
            const sectionWidth = sectionRect.width;
            const sectionHeight = sectionRect.height;
            
            const startXPercent = (markerX / sectionWidth) * 100;
            const startYPercent = (markerY / sectionHeight) * 100;
            const endXPercent = (cardStartX / sectionWidth) * 100;
            const endYPercent = (cardStartY / sectionHeight) * 100;
            
            // Actualizar SVG
            const linePath = document.getElementById('linePath');
            if (linePath) {
                linePath.setAttribute('x1', startXPercent);
                linePath.setAttribute('y1', startYPercent);
                linePath.setAttribute('x2', endXPercent);
                linePath.setAttribute('y2', endYPercent);
            }
        }
        
        // Actualizar línea cuando el mapa se mueva o redimensione
        map.on('moveend', updateConnectionLine);
        map.on('zoomend', updateConnectionLine);
        window.addEventListener('resize', updateConnectionLine);
        
        // Actualizar línea inicial después de que el mapa se cargue
        setTimeout(updateConnectionLine, 500);
        
        // Actualizar línea cuando se hace clic en el marcador
        marker.on('click', function() {
            setTimeout(updateConnectionLine, 100);
        });
    });
    
    // Agregar estilo para el marcador pulsante
    const style = document.createElement('style');
    style.textContent = `
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(139, 0, 0, 0.8);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(139, 0, 0, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(139, 0, 0, 0);
            }
        }
        .custom-popup .leaflet-popup-content-wrapper {
            animation: fadeIn 0.3s ease;
        }
    `;
    document.head.appendChild(style);
</script>
@endpush

@push('styles')
<style>
    .custom-marker {
        background: transparent !important;
        border: none !important;
    }
    
    /* Asegurar que el contenedor del mapa tenga posición relativa */
    .map-container-wrapper {
        position: relative;
    }
    
    /* Ajustes adicionales para la línea en diferentes tamaños de pantalla */
    @media (max-width: 992px) {
        .connection-line {
            display: none;
        }
    }
</style>
@endpush
@endsection

