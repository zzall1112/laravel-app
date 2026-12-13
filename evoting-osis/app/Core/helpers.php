<?php

if (!function_exists('appAssetUrl')) {
    function appAssetUrl(string $path): string
    {
        if ($path === '') {
            return '';
        }

        if (preg_match('/^(?:[a-z][a-z0-9+.-]*:|\\/\\/)/i', $path)) {
            return $path;
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');
        if (strpos($path, 'public/') === 0) {
            $path = substr($path, strlen('public/'));
        }

        $publicUrl = defined('EVOTING_PUBLIC_URL')
            ? EVOTING_PUBLIC_URL
            : '';

        return rtrim($publicUrl, '/') . '/' . $path;
    }
}

if (!function_exists('appAsset')) {
    function appAsset(string $path): string
    {
        return htmlspecialchars(appAssetUrl($path), ENT_QUOTES, 'UTF-8');
    }
}
