<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChapterController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:120'],
            'location_name' => ['nullable', 'string', 'max:255'],
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'video_url' => ['nullable', 'url'],
            'audio_url' => ['nullable', 'url'],
            'summary' => ['nullable', 'string'],
            'published_at' => ['nullable', 'date'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'title.required' => 'El título es obligatorio.',
            'latitude.required' => 'Debes seleccionar una latitud.',
            'longitude.required' => 'Debes seleccionar una longitud.',
        ]);

        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('images', 'public');
            $this->standardizeCoverImage($path);
            $validated['cover_image_path'] = $path;
        }

        Chapter::create($validated);

        return back()->with('status', 'Capítulo registrado correctamente.');
    }

    public function destroy(Chapter $chapter)
    {
        if ($chapter->cover_image_path) {
            Storage::disk('public')->delete($chapter->cover_image_path);
        }

        $chapter->delete();

        return back()->with('status', 'Capítulo eliminado.');
    }

    /**
     * Redimensiona la imagen para que todas las portadas mantengan
     * la misma proporción dentro de la tarjeta del mapa.
     */
    protected function standardizeCoverImage(string $relativePath, int $targetWidth = 600, int $targetHeight = 600): void
    {
        $absolutePath = storage_path('app/public/' . $relativePath);

        if (! file_exists($absolutePath) || ! extension_loaded('gd')) {
            return;
        }

        [$width, $height, $type] = getimagesize($absolutePath);

        if (! $width || ! $height) {
            return;
        }

        $createFunctions = [
            IMAGETYPE_JPEG => 'imagecreatefromjpeg',
            IMAGETYPE_PNG => 'imagecreatefrompng',
            IMAGETYPE_WEBP => 'imagecreatefromwebp',
        ];

        $outputFunctions = [
            IMAGETYPE_JPEG => 'imagejpeg',
            IMAGETYPE_PNG => 'imagepng',
            IMAGETYPE_WEBP => 'imagewebp',
        ];

        if (! isset($createFunctions[$type], $outputFunctions[$type])) {
            return;
        }

        $create = $createFunctions[$type];
        $output = $outputFunctions[$type];

        $source = $create($absolutePath);
        if (! $source) {
            return;
        }

        $srcAspect = $width / $height;
        $targetAspect = $targetWidth / $targetHeight;

        if ($srcAspect > $targetAspect) {
            $cropHeight = $height;
            $cropWidth = (int) ($height * $targetAspect);
            $srcX = (int) (($width - $cropWidth) / 2);
            $srcY = 0;
        } else {
            $cropWidth = $width;
            $cropHeight = (int) ($width / $targetAspect);
            $srcX = 0;
            $srcY = (int) (($height - $cropHeight) / 2);
        }

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);

        if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
        }

        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            $srcX,
            $srcY,
            $targetWidth,
            $targetHeight,
            $cropWidth,
            $cropHeight
        );

        $output($canvas, $absolutePath, $type === IMAGETYPE_JPEG ? 85 : null);

        imagedestroy($source);
        imagedestroy($canvas);
    }
}

