
<?php
session_start();

// Pilihan sumber data
$sumber = $_GET['sumber'] ?? 'session';

// Pastikan pilihan sah
if (!in_array($sumber, ['session', 'cookies', 'mysql'])) {
    $sumber = 'session';
}

// Data kosong sebagai nilai permulaan
$data = [];
$errors = [];
$mesej_berjaya = "";

// Senarai jenis cuti
$senarai_cuti = [
    'Cuti Sakit',
    'Cuti Kecemasan',
    'Cuti Urusan Keluarga',
    'Cuti Lain-lain'
];

// Paparkan data mengikut sumber
if ($sumber === 'session') {
    $data = $_SESSION['data'] ?? [];
}

elseif ($sumber === 'cookies') {
    $data = json_decode($_COOKIE['data_cuti'] ?? '{}', true) ?? [];
}

elseif ($sumber === 'mysql') {
    // Data MySQL akan dibaca melalui sambungan database.
}

// Paparkan halaman borang
require 'borang.view.php';
?>
