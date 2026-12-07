<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;

/**
 * Photos des articles : ré-encodées en JPEG (ce qui supprime les métadonnées EXIF,
 * après avoir appliqué leur orientation) et réduites à 700 px, sur le disque public
 * car le catalogue est public. Une rotation manuelle peut être demandée.
 */
class Photos
{
    public const DISQUE = 'public';

    public const TAILLE_MAX = 700;

    /** Rotations proposées, en degrés dans le sens des aiguilles d'une montre. */
    public const ROTATIONS = [0, 90, 180, 270];

    public function enregistrer(UploadedFile $fichier, int $rotation = 0): string
    {
        $image = $this->images()->read($fichier->getRealPath());
        $image->scaleDown(self::TAILLE_MAX, self::TAILLE_MAX);

        return $this->ecrire($image, $rotation);
    }

    /** Fait pivoter une photo déjà enregistrée ; renvoie le nouveau chemin (nouveau nom pour éviter le cache). */
    public function pivoter(string $chemin, int $rotation): string
    {
        $image = $this->images()->read(Storage::disk(self::DISQUE)->get($chemin));

        return $this->ecrire($image, $rotation);
    }

    public function supprimer(?string $chemin): void
    {
        if ($chemin) {
            Storage::disk(self::DISQUE)->delete($chemin);
        }
    }

    private function ecrire(ImageInterface $image, int $rotation): string
    {
        if ($rotation % 360 !== 0) {
            $image->rotate(-$rotation); // Intervention tourne dans le sens inverse des aiguilles d'une montre
        }
        $chemin = 'articles/'.Str::uuid().'.jpg';
        Storage::disk(self::DISQUE)->put($chemin, $image->toJpeg(80)->toString());

        return $chemin;
    }

    private function images(): ImageManager
    {
        return new ImageManager(new Driver);
    }
}
