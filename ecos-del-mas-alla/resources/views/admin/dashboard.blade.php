@extends('layouts.app')

@section('title', 'Panel de Control - Ecos del Más Allá')

@section('content')
<div class="dashboard-container container">
    <div class="dashboard-header">
        <div>
            <p class="dashboard-eyebrow">Panel interactivo</p>
            <h1 class="dashboard-title">Centro de operaciones</h1>
            <p class="dashboard-subtitle">Administra capítulos, galería y usuarios desde un mismo lugar.</p>
        </div>
        <div class="dashboard-actions">
            <a href="{{ route('home') }}" class="btn-paranormal btn-sm">Ver sitio</a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn-outline">
                Cerrar sesión
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-success mt-3">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger mt-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="dashboard-stats-grid">
        <div class="stat-card">
            <p class="stat-label">Capítulos activos</p>
            <p class="stat-value">{{ $stats['chapters'] }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Imágenes en galería</p>
            <p class="stat-value">{{ $stats['gallery'] }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Usuarios registrados</p>
            <p class="stat-value">{{ $stats['users'] }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Administradores</p>
            <p class="stat-value">{{ $stats['admins'] }}</p>
        </div>
    </div>

    <div class="dashboard-grid two-columns">
        <section class="dashboard-card">
            <div class="section-heading">
                <div>
                    <h2>Mapa de capítulos</h2>
                    <p class="section-subtitle">Haz clic en el mapa para registrar coordenadas.</p>
                </div>
            </div>
            <div id="adminMap" class="dashboard-map" data-chapters='@json($chapters)'></div>
        </section>

        <section class="dashboard-card">
            <div class="section-heading">
                <div>
                    <h2>Registrar capítulo</h2>
                    <p class="section-subtitle">Sube información clave para el mapa público.</p>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.chapters.store') }}" enctype="multipart/form-data" class="form-grid">
                @csrf
                <div class="form-group">
                    <label for="title">Título</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required>
                </div>
                <div class="form-group">
                    <label for="department">Departamento</label>
                    <input id="department" type="text" name="department" value="{{ old('department') }}">
                </div>
                <div class="form-group">
                    <label for="location_name">Ubicación</label>
                    <input id="location_name" type="text" name="location_name" value="{{ old('location_name') }}">
                </div>
                <div class="form-group">
                    <label for="video_url">URL de video</label>
                    <input id="video_url" type="url" name="video_url" value="{{ old('video_url') }}" placeholder="https://">
                </div>
                <div class="form-group">
                    <label for="audio_url">URL de audio</label>
                    <input id="audio_url" type="url" name="audio_url" value="{{ old('audio_url') }}" placeholder="https://">
                </div>
                <div class="form-group">
                    <label for="published_at">Fecha de publicación</label>
                    <input id="published_at" type="date" name="published_at" value="{{ old('published_at') }}">
                </div>
                <div class="form-group">
                    <label for="summary">Resumen</label>
                    <textarea id="summary" name="summary" rows="4">{{ old('summary') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="cover_image">Imagen destacada</label>
                    <input id="cover_image" type="file" name="cover_image" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Latitud</label>
                    <input id="latitude" type="number" step="any" name="latitude" value="{{ old('latitude') }}" required>
                </div>
                <div class="form-group">
                    <label>Longitud</label>
                    <input id="longitude" type="number" step="any" name="longitude" value="{{ old('longitude') }}" required>
                </div>
                <button type="submit" class="btn-paranormal w-100">Guardar capítulo</button>
            </form>
        </section>
    </div>

    <div class="dashboard-grid two-columns">
        <section class="dashboard-card">
            <div class="section-heading">
                <div>
                    <h2>Capítulos recientes</h2>
                    <p class="section-subtitle">Administra lo que aparece en el mapa.</p>
                </div>
            </div>
            <div class="table-wrapper">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Ubicación</th>
                            <th>Coordenadas</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($chapters as $chapter)
                            <tr>
                                <td>
                                    <strong>{{ $chapter->title }}</strong>
                                    @if($chapter->department)
                                        <span class="badge bg-outline">{{ $chapter->department }}</span>
                                    @endif
                                </td>
                                <td>{{ $chapter->location_name ?? '—' }}</td>
                                <td>{{ number_format($chapter->latitude, 4) }}, {{ number_format($chapter->longitude, 4) }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('admin.chapters.destroy', $chapter) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-danger" onclick="return confirm('¿Eliminar capítulo?')">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Aún no hay capítulos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="dashboard-card">
            <div class="section-heading">
                <div>
                    <h2>Galería</h2>
                    <p class="section-subtitle">Sube imágenes que verán los visitantes.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="form-grid">
                @csrf
                <div class="form-group">
                    <label for="image_title">Título</label>
                    <input id="image_title" type="text" name="title" value="{{ old('title') }}" required>
                </div>
                <div class="form-group">
                    <label for="caption">Descripción breve</label>
                    <textarea id="caption" name="caption" rows="2">{{ old('caption') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="location">Ubicación</label>
                    <input id="location" type="text" name="location" value="{{ old('location') }}">
                </div>
                <div class="form-group">
                    <label for="captured_at">Fecha captura</label>
                    <input id="captured_at" type="date" name="captured_at" value="{{ old('captured_at') }}">
                </div>
                <div class="form-group">
                    <label for="image">Archivo</label>
                    <input id="image" type="file" name="image" accept="image/*" required>
                </div>
                <button type="submit" class="btn-paranormal w-100">Agregar imagen</button>
            </form>

            <div class="gallery-mini-grid">
                @forelse ($galleryImages as $image)
                    <div class="gallery-mini-card">
                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->title }}">
                        <div class="gallery-mini-meta">
                            <p>{{ $image->title }}</p>
                            <form method="POST" action="{{ route('admin.gallery.destroy', $image) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link-danger" onclick="return confirm('¿Eliminar imagen?')">Eliminar</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Aún no hay imágenes para mostrar.</p>
                @endforelse
            </div>
        </section>
    </div>

    <section class="dashboard-card">
        <div class="section-heading">
            <div>
                <h2>Gestión de usuarios</h2>
                <p class="section-subtitle">Controla roles y privilegios especiales.</p>
            </div>
        </div>
        <div class="table-wrapper">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Privilegios</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.usuarios.update-role', $user) }}" class="role-form">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" onchange="this.form.submit()" @if(auth()->id() === $user->id) disabled @endif>
                                        @foreach(\App\Models\User::getAvailableRoles() as $key => $label)
                                            <option value="{{ $key }}" @selected($user->role === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.usuarios.toggle-privileges', $user) }}">
                                    @csrf
                                    <button type="submit" class="badge {{ $user->admin_privileges ? 'bg-success' : 'bg-secondary' }}" @if($user->isAdmin()) disabled @endif>
                                        {{ $user->admin_privileges ? 'Con privilegios' : 'Sin privilegios' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('admin.usuarios.destroy', $user) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-danger" onclick="return confirm('¿Eliminar usuario?')" @if(auth()->id() === $user->id) disabled @endif>
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof L === 'undefined') return;

        const adminMap = L.map('adminMap').setView([4.5709, -74.2973], 6);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap & CARTO',
            subdomains: 'abcd',
            maxZoom: 19
        }).addTo(adminMap);

        const latitudeInput = document.getElementById('latitude');
        const longitudeInput = document.getElementById('longitude');

        let markerGroup = L.layerGroup().addTo(adminMap);

        const chapters = @json($chapterMarkers);

        chapters.forEach(chapter => {
            const marker = L.circleMarker([chapter.lat, chapter.lng], {
                radius: 8,
                color: '#ff4d4d',
                fillColor: '#ff4d4d',
                fillOpacity: 0.8
            }).addTo(markerGroup);

            marker.bindPopup(`
                <strong>${chapter.title}</strong><br>
                ${chapter.location ?? ''}<br>
                <small>${chapter.summary ?? ''}</small>
            `);
        });

        let selectionMarker;

        adminMap.on('click', (event) => {
            const { lat, lng } = event.latlng;
            latitudeInput.value = lat.toFixed(6);
            longitudeInput.value = lng.toFixed(6);

            if (selectionMarker) {
                selectionMarker.setLatLng(event.latlng);
            } else {
                selectionMarker = L.marker(event.latlng, {
                    draggable: true
                }).addTo(adminMap);

                selectionMarker.on('dragend', (dragEvent) => {
                    const point = dragEvent.target.getLatLng();
                    latitudeInput.value = point.lat.toFixed(6);
                    longitudeInput.value = point.lng.toFixed(6);
                });
            }
        });
    });
</script>
@endpush

