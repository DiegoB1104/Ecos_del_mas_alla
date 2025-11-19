@extends('layouts.app')

@section('title', 'Home - Colombia: Ecos del Más Allá')

@section('content')
@php
    $initialChapter = $featuredChapter ?? null;
    $chaptersPayload = $chapters->map(function ($chapter) {
        return [
            'title' => $chapter->title,
            'summary' => $chapter->summary,
            'video_url' => $chapter->video_url,
            'image' => $chapter->cover_image_url,
            'lat' => $chapter->latitude,
            'lng' => $chapter->longitude,
            'department' => $chapter->department,
            'location_name' => $chapter->location_name,
        ];
    });
@endphp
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
                    <h3 class="episode-title" id="episodeTitle">
                        {{ $initialChapter?->title ?? 'Aún no hay capítulos registrados' }}
                    </h3>
                    <div class="episode-card-body">
                        <div class="episode-card-content">
                            <p class="episode-description" id="episodeDescription">
                                {{ $initialChapter?->summary ?? 'Cuando registres tus primeros capítulos desde el panel administrativo, podrás ver la información aquí.' }}
                            </p>
                            <div id="episodeMeta" class="episode-meta">
                                @if($initialChapter)
                                    <p class="episode-location">
                                        {{ $initialChapter->department }} {{ $initialChapter->location_name ? '— '.$initialChapter->location_name : '' }}
                                    </p>
                                @endif
                            </div>
                            <a href="{{ $initialChapter?->video_url ?? '#' }}" target="_blank" class="btn-paranormal episode-youtube-btn" id="episodeLink" @if(!$initialChapter?->video_url) style="pointer-events: none; opacity: .5;" @endif>
                                Ver Capítulo
                            </a>
                        </div>
                        <div class="episode-card-image-section">
                            <div class="episode-image-wrapper">
                                <img id="episodeImage" src="{{ $initialChapter?->cover_image_url ?? asset('images/LOGO SUCRE.png') }}" alt="Capítulo reciente" class="episode-image">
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
        const chapters = @json($chaptersPayload);

        const mapCenter = chapters.length
            ? [chapters[0].lat, chapters[0].lng]
            : [4.5709, -74.2973];

        const map = L.map('map').setView(mapCenter, chapters.length ? 6 : 5);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap & CARTO',
            subdomains: 'abcd',
            maxZoom: 19
        }).addTo(map);

        const redIcon = L.divIcon({
            className: 'custom-marker',
            html: '<div style="background-color: #8b0000; width: 20px; height: 20px; border-radius: 50%; border: 3px solid #fff; box-shadow: 0 0 10px rgba(139, 0, 0, 0.8); animation: pulse 2s infinite;"></div>',
            iconSize: [20, 20],
            iconAnchor: [10, 10]
        });

        const updateCard = (chapter) => {
            const titleEl = document.getElementById('episodeTitle');
            const descriptionEl = document.getElementById('episodeDescription');
            const metaEl = document.getElementById('episodeMeta');
            const link = document.getElementById('episodeLink');
            const imageEl = document.getElementById('episodeImage');

            titleEl.textContent = chapter.title;
            descriptionEl.textContent = chapter.summary?.trim() || 'Explora pronto este capítulo.';

            const locationParts = [chapter.department, chapter.location_name].filter(Boolean);
            if (locationParts.length) {
                metaEl.innerHTML = `<p class="episode-location">${locationParts.join(' — ')}</p>`;
            } else {
                metaEl.innerHTML = '';
            }

            if (chapter.video_url) {
                link.href = chapter.video_url;
                link.style.pointerEvents = 'auto';
                link.style.opacity = 1;
            } else {
                link.href = '#';
                link.style.pointerEvents = 'none';
                link.style.opacity = 0.5;
            }

            if (chapter.image) {
                imageEl.src = chapter.image;
            } else {
                imageEl.src = '{{ asset('images/LOGO SUCRE.png') }}';
            }
        };

        chapters.forEach((chapter) => {
            const marker = L.marker([chapter.lat, chapter.lng], { icon: redIcon }).addTo(map);
            marker.on('click', () => {
                updateCard(chapter);
                setTimeout(() => updateConnectionLine(L.latLng(chapter.lat, chapter.lng)), 100);
            });
        });

        function updateConnectionLine(targetLatLng) {
            const mapContainer = document.getElementById('mapContainer');
            const episodeCard = document.getElementById('episodeCard');
            const connectionLine = document.getElementById('connectionLine');
            const sectionContainer = mapContainer.closest('.map-episode-section .row');
            
            if (!mapContainer || !episodeCard || !connectionLine || !sectionContainer) return;

            let latLng = targetLatLng;
            if (!latLng && chapters.length) {
                latLng = L.latLng(chapters[0].lat, chapters[0].lng);
            }
            if (!latLng) return;

            const markerPoint = map.latLngToContainerPoint(latLng);
            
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
        if (chapters.length) {
            setTimeout(() => updateConnectionLine(L.latLng(chapters[0].lat, chapters[0].lng)), 500);
        }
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

