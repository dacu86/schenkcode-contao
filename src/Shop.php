<?php

declare(strict_types=1);

namespace Schenkcode\GutscheineBundle;

/**
 * Small helpers for shop names and colours.
 */
final class Shop
{
    /** Shop name from user input; accepts a full shop address. Empty string if invalid. */
    public static function clean(?string $value): string
    {
        $value = strtolower(trim((string) $value));
        if (preg_match('~schenkcode\.[a-z]+/(?:einbau/)?([a-z0-9-]+)~', $value, $m)) {
            $value = $m[1];
        }

        return preg_match('/^[a-z0-9-]{3,40}$/', $value) ? $value : '';
    }

    /** Hex colour like #C8324A (Contao stores colours without "#"). Empty string if invalid. */
    public static function color(?string $value): string
    {
        $value = ltrim(trim((string) $value), '#');

        return preg_match('/^[0-9a-f]{6}$/i', $value) ? '#'.strtoupper($value) : '';
    }

    /** White or dark text, whichever is easier to read on the colour. */
    public static function textColor(string $hex): string
    {
        $hex = ltrim($hex, '#');
        $channel = static function (string $part): float {
            $c = hexdec($part) / 255;

            return $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
        };
        $l = 0.2126 * $channel(substr($hex, 0, 2)) + 0.7152 * $channel(substr($hex, 2, 2)) + 0.0722 * $channel(substr($hex, 4, 2));

        return 1.05 / ($l + 0.05) >= ($l + 0.05) / 0.0599 ? '#FFFFFF' : '#17162B';
    }
}
