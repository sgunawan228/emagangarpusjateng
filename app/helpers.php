<?php

if (!function_exists('dayInIndonesian')) {
    function dayInIndonesian($date) {
        $dayNames = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        return $dayNames[date('l', strtotime($date))] ?? date('l', strtotime($date));
    }
}