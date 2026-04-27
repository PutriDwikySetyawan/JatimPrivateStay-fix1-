<?php

use App\Models\Setting;
use Illuminate\Support\Str;

if (! function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        return Setting::where('key', $key)->value('value') ?? $default;
    }
}

if (! function_exists('storage_asset')) {
    function storage_asset(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//', 'data:'])) {
            return $path;
        }

        $normalizedPath = ltrim($path, '/');

        $candidates = [
            [
                'absolute' => public_path('storage/' . $normalizedPath),
                'url' => asset('storage/' . $normalizedPath),
            ],
            [
                'absolute' => storage_path('app/public/' . $normalizedPath),
                'url' => asset('storage/' . $normalizedPath),
            ],
            [
                'absolute' => base_path('storage/' . $normalizedPath),
                'url' => asset('../storage/' . $normalizedPath),
            ],
        ];

        foreach ($candidates as $candidate) {
            if (file_exists($candidate['absolute'])) {
                return $candidate['url'];
            }
        }

        return asset('storage/' . $normalizedPath);
    }
}
