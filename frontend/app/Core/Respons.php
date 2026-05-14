<?php
declare(strict_types=1);

namespace Ncc\Core;

final class Response
{
    public static function redirect(string $location): never
    {
        header('Location: ' . $location);
        exit();
    }

    public static function alertAndRedirect(string $message, string $location): never
    {
        echo '<script>alert(' . self::toJavascriptString($message) . '); window.location.href = ' . self::toJavascriptString($location) . ';</script>';
        exit();
    }

    public static function alertAndBack(string $message): never
    {
        echo '<script>alert(' . self::toJavascriptString($message) . '); window.history.back();</script>';
        exit();
    }

    private static function toJavascriptString(string $value): string
    {
        return (string) json_encode($value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
    }
}
