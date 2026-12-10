<?php
session_start();

// Sambungan ke MySQL
$conn = mysqli_connect("localhost", "root", "", "cuti_db");
if (!$conn) {
    die("Sambungan pangkalan data gagal: " . mysqli_connect_error());
}

$senarai_cuti = [
    'Cuti Rehat',
    'Cuti Sakit (MC)',
    'Cuti Kecemasan (EL)',
    'Cuti Tanpa Rekod'
];

// Tentukan sumber data apabila butang di kanan atas diklik (Default: session)
$sumber = $_GET['sumber'] ?? 'session';
$data   = [
    'nama'         => '',
    'no_kp'        => '',
    'emel'         => '',
    'jenis_cuti'   => '',
    'tarikh_mula'  => '',
    'tarikh_tamat' => '',
    'sebab'        => ''
];

// Ambil mesej ralat & input lama jika validasi gagal di proses.php
$errors = $_SESSION['errors'] ?? [];
if (!empty($errors) && isset($_SESSION['input_ralat'])) {
    $data = $_SESSION['input_ralat'];
} else {
    // Paparkan data berdasarkan sumber yang dipilih
    if ($sumber === 'session' && isset($_SESSION['permohonan_cuti'])) {
        $data = $_SESSION['permohonan_cuti'];
    } elseif ($sumber === 'cookies' && isset($_COOKIE['permohonan_cuti'])) {
        $data = json_decode($_COOKIE['permohonan_cuti'], true) ?? $data;
    } elseif ($sumber === 'mysql') {
        $res = mysqli_query($conn, "SELECT * FROM permohonan_cuti WHERE id = 1");
        if ($row = mysqli_fetch_assoc($res)) {
            $data = $row;
        }
    }
}

// Bersihkan ralat selepas dibaca
unset($_SESSION['errors'], $_SESSION['input_ralat']);

// Panggil fail antaramuka (View)
require 'borang.view.php';