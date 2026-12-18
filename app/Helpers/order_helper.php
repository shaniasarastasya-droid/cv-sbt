<?php

if (!function_exists('format_status')) {
    function format_status(string $status): string
    {
        $labels = [
            'pending'       => 'Menunggu Verifikasi',
            'verified'      => 'Terverifikasi',
            'processing'    => 'Diproses',
            'ready_to_ship' => 'Siap Dikirim',
            'shipped'       => 'Dikirim',
            'completed'     => 'Selesai',
            'cancelled'     => 'Dibatalkan',
        ];

        return $labels[$status] ?? $status;
    }
}

if (!function_exists('format_price')) {
    function format_price(int $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}

if (!function_exists('format_date')) {
    function format_date(string $date): string
    {
        return date('d/m/Y H:i', strtotime($date));
    }
}
