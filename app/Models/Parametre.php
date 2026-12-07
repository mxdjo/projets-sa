<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parametre extends Model
{
    public const WHATSAPP = 'whatsapp_responsable';

    protected $primaryKey = 'cle';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['cle', 'valeur'];

    public static function lire(string $cle, ?string $defaut = null): ?string
    {
        return static::query()->find($cle)?->valeur ?? $defaut;
    }

    public static function ecrire(string $cle, ?string $valeur): void
    {
        static::query()->updateOrCreate(['cle' => $cle], ['valeur' => $valeur]);
    }

    public static function whatsappResponsable(): string
    {
        return (string) static::lire(self::WHATSAPP, '');
    }
}
