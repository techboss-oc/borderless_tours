<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /** Explicit extension -> MIME map so shared cPanel hosts without ext-fileinfo never throw HTTP 500. */
    private const MIME_MAP = [
        'webp' => 'image/webp',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'pdf' => 'application/pdf',
    ];

    /** @var array<string, string>|null */
    private static ?array $legacyMap = null;

    public function show(string $path)
    {
        $clean = ltrim(str_replace('\\', '/', $path), '/');
        if ($clean === '' || str_contains($clean, '..') || str_contains($clean, "\0") || preg_match('#(^|/)[._]#', $clean)) {
            abort(404);
        }

        $ext = strtolower(pathinfo($clean, PATHINFO_EXTENSION));
        if (! array_key_exists($ext, self::MIME_MAP)) {
            abort(404);
        }

        $resolved = $this->resolveFile($clean);
        if (! $resolved) {
            abort(404);
        }

        $resolvedExt = strtolower(pathinfo($resolved, PATHINFO_EXTENSION));
        $mime = self::MIME_MAP[$resolvedExt] ?? self::MIME_MAP[$ext];

        return response()->file($resolved, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=15552000',
        ]);
    }

    protected function resolveFile(string $clean): ?string
    {
        $disk = Storage::disk('public');

        // 1. Direct static mirror under public/media/
        $publicCandidate = public_path('media/'.$clean);
        if (is_file($publicCandidate)) {
            return $publicCandidate;
        }

        // 2. Primary storage/app/public/ disk
        if ($disk->exists($clean)) {
            return $disk->path($clean);
        }

        // 3. Legacy random-hash & extension fallback for pre-deterministic seed/ paths
        if (preg_match('#^seed/([a-z0-9-]+?)(-(?:480|960|1440))?\.(webp|jpe?g|png)$#i', $clean, $m)) {
            $base = strtolower($m[1]);
            $suffix = $m[2] ?? '';
            $map = $this->legacyMap();

            $candidates = [];
            if (isset($map[$base])) {
                $slug = $map[$base];
                $candidates[] = "seed/{$slug}{$suffix}.webp";
                $candidates[] = "seed/{$slug}{$suffix}.jpg";
            }
            $candidates[] = "seed/{$base}{$suffix}.webp";
            $candidates[] = "seed/{$base}{$suffix}.jpg";

            foreach ($candidates as $cand) {
                $pubCand = public_path('media/'.$cand);
                if (is_file($pubCand)) {
                    return $pubCand;
                }
                if ($disk->exists($cand)) {
                    return $disk->path($cand);
                }
            }
        }

        return null;
    }

    /** @return array<string, string> */
    protected function legacyMap(): array
    {
        if (self::$legacyMap === null) {
            $file = database_path('seeders/legacy_media_map.json');
            $decoded = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
            self::$legacyMap = is_array($decoded) ? $decoded : [];
        }

        return self::$legacyMap;
    }
}
