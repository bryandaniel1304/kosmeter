<?php

use Illuminate\Support\Carbon;

if (! function_exists('rupiah')) {
    /**
     * Format nominal rupiah dari integer, mis. 150000 -> "Rp150.000".
     */
    function rupiah(int|float|null $amount): string
    {
        return 'Rp'.number_format((float) ($amount ?? 0), 0, ',', '.');
    }
}

if (! function_exists('tanggal_indo')) {
    /**
     * Format tanggal ke gaya Indonesia, mis. "30 Agustus 2026".
     */
    function tanggal_indo(Carbon|string|null $date, string $format = 'd F Y'): string
    {
        if ($date === null) {
            return '-';
        }

        $carbon = $date instanceof Carbon ? $date : Carbon::parse($date);

        return $carbon->translatedFormat($format);
    }
}
