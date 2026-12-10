<?php
session_start();

// Jika diakses terus tanpa submit borang, balik ke index.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Ambil dan bersihkan input
$nama_penuh  = trim($_POST['nama_penuh'] ?? '');
$no_kp       = trim($_POST['no_kp'] ?? '');
$emel        = trim($_POST['emel'] ?? '');
$tarikh_cuti = trim($_POST['tarikh_cuti'] ?? '');
$sebab       = trim($_POST['sebab'] ?? '');

$errors = [];

// 1. Validasi Nama Penuh
if ($nama_penuh === '') {
    $errors['nama_penuh'] = "Sila isi nama penuh.";
}

// 2. Validasi Nombor Kad Pengenalan
if ($no_kp === '') {
    $errors['no_kp'] = "Sila isi nombor kad pengenalan.";
} elseif (!ctype_digit($no_kp)) {
    $errors['no_kp'] = "Nombor kad pengenalan mestilah angka semata-mata.";
} elseif (strlen($no_kp) !== 12) {
    $errors['no_kp'] = "Nombor kad pengenalan mestilah 12 digit.";
}

// 3. Validasi E-mel
if ($emel === '') {
    $errors['emel'] = "Sila isi alamat e-mel.";
} elseif (!filter_var($emel, FILTER_VALIDATE_EMAIL)) {
    $errors['emel'] = "E-mel anda tidak lengkap.";
}

// 4. Validasi Tarikh Cuti
if ($tarikh_cuti === '') {
    $errors['tarikh_cuti'] = "Sila pilih tarikh cuti.";
}

// 5. Validasi Sebab
if ($sebab === '') {
    $errors['sebab'] = "Sila nyatakan sebab permohonan.";
}

// Jika ada ralat validasi, simpan ralat & input lama dalam session dan patah balik
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = [
        'nama_penuh'  => $nama_penuh,
        'no_kp'       => $no_kp,
        'emel'        => $emel,
        'tarikh_cuti' => $tarikh_cuti,
        'sebab'       => $sebab
    ];
    header("Location: index.php");
    exit;
}

// Susun data yang sah
$data_permohonan = [
    'nama_penuh'  => $nama_penuh,
    'no_kp'       => $no_kp,
    'emel'        => $emel,
    'tarikh_cuti' => $tarikh_cuti,
    'sebab'       => $sebab
];

// A. SIMPAN DALAM SESSION
$_SESSION['data_permohonan'] = $data_permohonan;

// B. SIMPAN DALAM COOKIES (Tamat tempoh dalam 2 minit / 120 saat untuk ujian)
setcookie('data_permohonan', json_encode($data_permohonan), time() + 120, "/");

// C. SIMPAN DALAM MYSQL (1 data sahaja: INSERT kali pertama, UPDATE seterusnya)
$conn = mysqli_connect("localhost", "root", "", "dfp40443_fasa1");
if (!$conn) {
    die("Sambungan pangkalan data gagal: " . mysqli_connect_error());
}

$semak = mysqli_query($conn, "SELECT id FROM permohonan WHERE id = 1");

if (mysqli_num_rows($semak) === 0) {
    // Kali pertama isi -> INSERT
    $stmt = mysqli_prepare($conn, "INSERT INTO permohonan (id, nama_penuh, no_kp, emel, tarikh_cuti, sebab) VALUES (1, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssss", $nama_penuh, $no_kp, $emel, $tarikh_cuti, $sebab);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} else {
    // Sudah ada data -> UPDATE
    $stmt = mysqli_prepare($conn, "UPDATE permohonan SET nama_penuh = ?, no_kp = ?, emel = ?, tarikh_cuti = ?, sebab = ? WHERE id = 1");
    mysqli_stmt_bind_param($stmt, "sssss", $nama_penuh, $no_kp, $emel, $tarikh_cuti, $sebab);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

mysqli_close($conn);

// Terus balik ke index.php dan paparkan data yang baru disimpan
header("Location: index.php?sumber=session");
exit;