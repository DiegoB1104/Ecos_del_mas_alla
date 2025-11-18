# Colombia: Ecos del Más Allá - Estructura del Proyecto

## 📁 Organización de Archivos

### Vistas Blade
Todas las vistas están ubicadas en `resources/views/`:

- **`home.blade.php`** - Página principal con mapa interactivo
- **`banda.blade.php`** - Página de banda sonora
- **`galeria.blade.php`** - Galería de imágenes con lightbox
- **`layouts/app.blade.php`** - Layout principal con header, navegación y footer

### Controlador
- **`app/Http/Controllers/ParanormalController.php`**
  - `index()` → Retorna vista `home`
  - `banda()` → Retorna vista `banda`
  - `galeria()` → Retorna vista `galeria`

### Rutas
Definidas en `routes/web.php`:
- `/` → Home (ParanormalController@index)
- `/banda` → Banda Sonora (ParanormalController@banda)
- `/galeria` → Galería (ParanormalController@galeria)

### Estilos
- **`public/css/paranormal.css`** - Estilos principales del tema oscuro y místico

## 🖼️ Recursos e Imágenes

### Imágenes de Fondo (Ya configuradas)
Ubicadas en `public/vistas/`:
- `inicio.jpeg` - Fondo para la página principal
- `banda.jpeg` - Fondo para la página de banda sonora
- `galeria.jpeg` - Fondo para la galería

### Imágenes del Proyecto
Ubicadas en `public/images/`:
- `LOGO COLOMBIA ECOS DEL MÁS ALLÁ.png` - Logo principal
- `LOGO SUCRE.png` - Logo de Sucre (usado en el popup del mapa)
- `fondo.jpeg` - Fondo por defecto (fallback)

### Galería de Imágenes
**Ubicación:** `public/images/gallery/`

**Archivos necesarios:**
- `gallery-1.jpg` - Imagen 1 de la galería
- `gallery-2.jpg` - Imagen 2 de la galería
- `gallery-3.jpg` - Imagen 3 de la galería
- `gallery-4.jpg` - Imagen 4 de la galería
- `gallery-5.jpg` - Imagen 5 de la galería
- `gallery-6.jpg` - Imagen 6 de la galería

**Nota:** Puedes agregar más imágenes siguiendo el patrón `gallery-X.jpg`. El lightbox las mostrará automáticamente.

### Archivos de Audio
**Ubicación:** `public/audio/`

**Archivos necesarios:**
- `tema-principal.mp3` (o `.ogg`) - Tema principal de la banda sonora
- `ambiente-paranormal.mp3` (o `.ogg`) - Ambiente paranormal

**Nota:** Los reproductores de audio están configurados para soportar ambos formatos (MP3 y OGG).

## 🎨 Características del Diseño

### Tipografías
- **Principal:** Cormorant Garamond (serif elegante)
- **Secundaria:** Devasia (serif con personalidad)

### Colores
- Fondo oscuro: `#0a0a0a` y `#050505`
- Texto claro: `#e8e8e8`
- Acento rojo: `#8b0000` (rojo oscuro)
- Bordes: `#2a2a2a`

### Características
- ✅ Diseño totalmente responsivo
- ✅ Animaciones suaves en botones y elementos
- ✅ Mapa interactivo con Leaflet.js
- ✅ Lightbox para galería de imágenes
- ✅ Reproductores de audio personalizados
- ✅ Efectos de hover y transiciones
- ✅ Tema oscuro y místico

## 🗺️ Mapa Interactivo

### Configuración
- **Biblioteca:** Leaflet.js
- **Estilo del mapa:** Dark theme (CartoDB Dark Matter)
- **Marcador:** Punto rojo pulsante en Sucre, Colombia
- **Coordenadas de Sucre:** Lat: 8.8143, Lng: -74.7239

### Popup del Mapa
Al hacer clic en el marcador de Sucre, se muestra:
- Título: "SUCRE – TESORO PARANORMAL"
- Descripción del episodio
- Imagen del logo de Sucre
- Botón que redirige a YouTube

**Nota:** Actualmente el botón de YouTube apunta a `https://www.youtube.com`. Debes actualizar la URL en `home.blade.php` línea 87 con el enlace real del capítulo.

## 🎵 Banda Sonora

La página incluye dos reproductores de audio:
1. **Tema Principal - Ecos del Más Allá**
2. **Ambiente Paranormal - Investigación Nocturna**

Los archivos de audio deben colocarse en `public/audio/` con los nombres especificados.

## 📸 Galería

La galería utiliza Lightbox2 para mostrar las imágenes en un modal elegante. Las imágenes se organizan en una cuadrícula responsiva que se adapta al tamaño de la pantalla.

## 🚀 Instalación y Uso

1. Asegúrate de tener Laravel instalado y configurado
2. Coloca las imágenes en las carpetas correspondientes
3. Coloca los archivos de audio en `public/audio/`
4. Ejecuta `php artisan serve` para iniciar el servidor
5. Accede a `http://localhost:8000` en tu navegador

## 📝 Notas Importantes

- Las imágenes de la galería son opcionales. Si no existen, se mostrará un mensaje informativo.
- Los archivos de audio son opcionales. Si no existen, los reproductores mostrarán un mensaje.
- El fondo de cada página se aplica automáticamente según la ruta activa.
- Todas las rutas están nombradas para facilitar la navegación.

## 🔧 Personalización

### Cambiar el enlace de YouTube
Edita `resources/views/home.blade.php` línea 87:
```php
<a href="TU_URL_DE_YOUTUBE" target="_blank" class="btn-paranormal episode-youtube-btn">
```

### Agregar más imágenes a la galería
Simplemente agrega más elementos `<div class="gallery-item">` en `galeria.blade.php` siguiendo el mismo patrón.

### Modificar estilos
Todos los estilos están en `public/css/paranormal.css`. Las variables CSS al inicio del archivo permiten cambiar fácilmente los colores principales.

