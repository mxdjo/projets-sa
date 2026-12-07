<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/**
 * Photos des articles : ré-encodées en JPEG (ce qui supprime les métadonnées EXIF)
 * et réduites à 700 px, sur le disque public car le catalogue est public.
 */
class Photos
{
    public const DISQUE = 'public';

    public const TAILLE_MAX = 700;

    public function enregistrer(UploadedFile $fichier): string
    {
        $chemin = 'articles/'.Str::uuid().'.jpg';
        $image = (new ImageManager(new Driver))->read($fichier->getRealPath());
        $image->scaleDown(self::TAILLE_MAX, self::TAILLE_MAX);
        Storage::disk(self::DISQUE)->put($chemin, $image->toJpeg(80)->toString());

        return $chemin;
    }

    public function supprimer(?string $chemin): void
    {
        if ($chemin) {
            Storage::disk(self::DISQUE)->delete($chemin);
        }
    }
}
