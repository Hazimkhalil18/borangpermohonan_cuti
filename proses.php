<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$conn = mysqli_connect("localhost", "root", "", "cuti_db");
if (!$conn) {
    die("Sambungan pangkalan data gagal: " . mysqli_connect_error());
}

// Ambil & bersihkan input
$data = [
    'nama'         => trim($_POST['nama'] ?? ''),
    'no_kp'        => trim($_POST['no_kp'] ?? ''),
    'emel'         => trim($_POST['emel'] ?? ''),
    'jenis_cuti'   => trim($_POST['jenis_cuti'] ?? ''),
    'tarikh_mula'  => trim($_POST['tarikh_mula'] ?? ''),
    'tarikh_tamat' => trim($_POST['tarikh_tamat'] ?? ''),
    'sebab'        => trim($_POST['sebab'] ?? '')
];

// Validasi PHP sepenuhnya (tanpa JavaScript)
$errors = [];

if ($data['nama'] === '') {
    $errors['nama'] = 'Sila isi nama penuh.';
}

if ($data['no_kp'] === '') {
    $errors['no_kp'] = 'Sila isi nombor kad pengenalan.';
} elseif (!ctype_digit($data['no_kp'])) {
    $errors['no_kp'] = 'Nombor kad pengenalan mestilah angka semata-mata.';
} elseif (strlen($data['no_kp']) !== 12) {
    $errors['no_kp'] = 'Nombor kad pengenalan mestilah 12 digit.';
}

if ($data['emel'] === '') {
    $errors['emel'] = 'Sila isi alamat e-mel.';
} elseif (!filter_var($data['emel'], FILTER_VALIDATE_EMAIL)) {
    $errors['emel'] = 'E-mel anda tidak lengkap.';
}

if ($data['jenis_cuti'] === '') {
    $errors['jenis_cuti'] = 'Sila pilih jenis cuti.';
}

if ($data['tarikh_mula'] === '') {
    $errors['tarikh_mula'] = 'Sila pilih tarikh mula cuti.';
}

if ($data['tarikh_tamat'] === '') {
    $errors['tarikh_tamat'] = 'Sila pilih tarikh tamat cuti.';
} elseif ($data['tarikh_mula'] !== '' && $data['tarikh_tamat'] < $data['tarikh_mula']) {
    $errors['tarikh_tamat'] = 'Tarikh tamat tidak boleh lebih awal daripada tarikh mula.';
}

if ($data['sebab'] === '') {
    $errors['sebab'] = 'Sila nyatakan sebab bercuti.';
}

// Jika ada ralat, balik ke index.php untuk paparkan mesej ralat
if (!empty($errors)) {
    $_SESSION['errors']      = $errors;
    $_SESSION['input_ralat'] = $data;
    header('Location: index.php');
    exit;
}

// 1. Simpan ke SESSION
$_SESSION['permohonan_cuti'] = $data;

// 2. Simpan ke COOKIES (tamat tempoh dalam 2 minit = 120 saat untuk ujian)
setcookie('permohonan_cuti', json_encode($data), time() + 120, "/");

// 3. Simpan ke MySQL (1 Rekod sahaja: INSERT kali pertama, UPDATE jika sudah ada)
$semak = mysqli_query($conn, "SELECT id FROM permohonan_cuti WHERE id = 1");

if (mysqli_num_rows($semak) > 0) {
    $stmt = mysqli_prepare($conn, "UPDATE permohonan_cuti SET nama=?, no_kp=?, emel=?, jenis_cuti=?, tarikh_mula=?, tarikh_tamat=?, sebab=? WHERE id=1");
    mysqli_stmt_bind_param($stmt, "sssssss", $data['nama'], $data['no_kp'], $data['emel'], $data['jenis_cuti'], $data['tarikh_mula'], $data['tarikh_tamat'], $data['sebab']);
} else {
    $stmt = mysqli_prepare($conn, "INSERT INTO permohonan_cuti (id, nama, no_kp, emel, jenis_cuti, tarikh_mula, tarikh_tamat, sebab) VALUES (1, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssssss", $data['nama'], $data['no_kp'], $data['emel'], $data['jenis_cuti'], $data['tarikh_mula'], $data['tarikh_tamat'], $data['sebab']);
}

mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
mysqli_close($conn);

// Terus balik ke index.php dan paparkan semula data yang diisi
header('Location: index.php?sumber=session');
exit;