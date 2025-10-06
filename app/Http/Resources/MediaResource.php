<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use Illuminate\Filesystem\FilesystemAdapter;

class MediaResource extends JsonResource
{
    public function toArray($request): array
    {
        $disk = $this->disk ?? 'public';
        $path = $this->path;

        $url = null;

        /** @var FilesystemAdapter $fs */
        $fs = Storage::disk($disk);

        if ($path && $fs->exists($path)) {
            // If the driver supports generating URLs (e.g., public/local/s3), use it.
            if (method_exists($fs, 'url')) {
                $url = $fs->url($path);
            } else {
                // Fallback for drivers without url() support
                $url = asset('storage/' . ltrim($path, '/'));
            }
        }

        return [
            'id'         => $this->id,
            'disk'       => $disk,
            'path'       => $path,
            'url'        => $url,
            'type'       => $this->type,
            'is_primary' => (bool) $this->is_primary,
            'position'   => (int) $this->position,
        ];
    }
}
