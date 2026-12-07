<?php

namespace App\Support;

class Whatsapp
{
    /** Garde uniquement les chiffres, sans le préfixe international « 00 ». */
    public static function normaliser(?string $numero): string
    {
        $chiffres = preg_replace('/\D/', '', (string) $numero) ?? '';

        return str_starts_with($chiffres, '00') ? substr($chiffres, 2) : $chiffres;
    }

    public static function estValide(?string $numero): bool
    {
        $n = self::normaliser($numero);

        return strlen($n) >= 8 && strlen($n) <= 15;
    }

    public static function formaterPrix(int $prix): string
    {
        return number_format($prix, 0, ',', ' ').' FCFA';
    }
}
