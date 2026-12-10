<?php
session_start();

// Sambungan ke pangkalan data MySQL
$conn = mysqli_connect("localhost", "root", "", "dfp40443_fasa1");
if (!$conn) {
    die("Sambungan pangkalan data gagal: " . mysqli_connect_error());
}

// Ambil ralat validasi dan input lama (jika ada selepas gagal validasi)
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

// Tentukan sumber data (Default: 'session')
$sumber = $_GET['sumber'] ?? 'session';

$data = [
    'nama_penuh'  => '',
    'no_kp'       => '',
    'emel'        => '',
    'tarikh_cuti' => '',
    'sebab'       => ''
];

// Jika baru lepas ralat validasi, kekalkan input yang pengguna taip tadi
if (!empty($old)) {
    $data = array_merge($data, $old);
} else {
    // Papar data mengikut butang yang diklik (Session, Cookies, atau MySQL)
    if ($sumber === 'session' && isset($_SESSION['data_permohonan'])) {
        $data = $_SESSION['data_permohonan'];
    } elseif ($sumber === 'cookies' && isset($_COOKIE['data_permohonan'])) {
        $decoded = json_decode($_COOKIE['data_permohonan'], true);
        if (is_array($decoded)) {
            $data = $decoded;
        }
    } elseif ($sumber === 'mysql') {
        $result = mysqli_query($conn, "SELECT * FROM permohonan WHERE id = 1");
        if ($row = mysqli_fetch_assoc($result)) {
            $data = $row;
        }
    }
}

mysqli_close($conn);

require 'borang.view.php';