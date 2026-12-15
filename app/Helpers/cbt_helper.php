<?php

use Carbon\Carbon;

if (! function_exists('normalisasi_bab')) {
    /**
     * Rapikan nama bab soal: buang spasi berlebih; kosong menjadi null.
     */
    function normalisasi_bab(mixed $bab): ?string
    {
        $bab = trim(preg_replace('/\s+/u', ' ', (string) $bab));

        return $bab === '' ? null : mb_substr($bab, 0, 100);
    }
}

if (! function_exists('tampil_media')) {
    /**
     * Render preview tag (video, audio, or image) for media files stored under public/.
     */
    function tampil_media(?string $file, string $width = '', string $height = '', bool $lazy = false): string
    {
        if (empty($file)) {
            return '';
        }

        $cleanFile = ltrim(str_replace('\\', '/', $file), '/');
        $fullPath = public_path($cleanFile);
        if (! is_file($fullPath)) {
            return '';
        }

        $eks = strtolower(pathinfo($cleanFile, PATHINFO_EXTENSION));
        $eksVideo = ['mp4', 'flv', 'mpeg'];
        $eksAudio = ['mp3', 'acc', 'wav'];
        $eksImage = ['jpeg', 'jpg', 'gif', 'bmp', 'png'];

        $url = asset($cleanFile);
        $wAttr = $width !== '' ? ' width="'.e($width).'"' : '';
        $hAttr = $height !== '' ? ' height="'.e($height).'"' : '';
        $preload = $lazy ? ' preload="none"' : '';

        if (in_array($eks, $eksVideo, true)) {
            return '<p><video'.$wAttr.$hAttr.$preload.' controls>'
                .'<source src="'.e($url).'" type="video/mp4">'
                .'<source src="'.e($url).'" type="application/octet-stream">Browser tidak support</video></p>';
        }

        if (in_array($eks, $eksAudio, true)) {
            return '<p><audio'.$wAttr.$hAttr.$preload.' controls>'
                .'<source src="'.e($url).'" type="audio/mpeg">'
                .'<source src="'.e($url).'" type="audio/wav">Browser tidak support</audio></p>';
        }

        if (in_array($eks, $eksImage, true)) {
            $loading = $lazy ? ' loading="lazy" decoding="async"' : '';

            return '<img class="thumbnail w-100" src="'.e($url).'"'.$loading.' style="width: '.e($width).'; height: '.e($height).';">';
        }

        return '';
    }
}

if (! function_exists('format_tanggal_id')) {
    /**
     * Format timestamp or datetime string into Indonesian localized format using Carbon
     * (replaces PHP 8.1+ deprecated strftime()).
     */
    function format_tanggal_id(int|string|null $value = null, string $format = 'l, d F Y'): string
    {
        if ($value === null || $value === '') {
            $carbon = Carbon::now('Asia/Jakarta');
        } elseif (is_numeric($value)) {
            $carbon = Carbon::createFromTimestamp((int) $value, 'Asia/Jakarta');
        } else {
            $carbon = Carbon::parse($value, 'Asia/Jakarta');
        }

        return $carbon->locale('id')->translatedFormat($format);
    }
}
