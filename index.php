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
    'nama_penuh' => '',
    'no_kp' => '',
    'emel' => '',
    'tarikh_cuti' => '',
    'sebab' => ''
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
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Cuti Kecemasan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4 mb-5">
    <!-- Kanan atas: 3 button sahaja (Session, Cookies & MySQL) -->
    <div class="d-flex justify-content-end gap-2 mb-3">
        <a href="index.php?sumber=session" class="btn <?= $sumber === 'session' ? 'btn-primary' : 'btn-outline-primary' ?>">Session</a>
        <a href="index.php?sumber=cookies" class="btn <?= $sumber === 'cookies' ? 'btn-primary' : 'btn-outline-primary' ?>">Cookies</a>
        <a href="index.php?sumber=mysql" class="btn <?= $sumber === 'mysql' ? 'btn-primary' : 'btn-outline-primary' ?>">MySQL</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <!-- Tajuk Borang -->
            <h3 class="card-title mb-4">Borang Permohonan Cuti Kecemasan</h3>

            <!-- Borang Permohonan -->
            <form action="proses.php" method="POST" novalidate>
                
                <!-- Nama Penuh -->
                <div class="mb-3">
                    <label for="nama_penuh" class="form-label">Nama Penuh <span class="text-danger">*</span></label>
                    <input type="text" class="form-control <?= isset($errors['nama_penuh']) ? 'is-invalid' : '' ?>" id="nama_penuh" name="nama_penuh" value="<?= htmlspecialchars($data['nama_penuh'] ?? '') ?>">
                    <?php if (isset($errors['nama_penuh'])): ?>
                        <div class="text-danger small mt-1"><?= $errors['nama_penuh'] ?></div>
                    <?php endif; ?>
                </div>

                <!-- Nombor Kad Pengenalan -->
                <div class="mb-3">
                    <label for="no_kp" class="form-label">Nombor Kad Pengenalan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control <?= isset($errors['no_kp']) ? 'is-invalid' : '' ?>" id="no_kp" name="no_kp" value="<?= htmlspecialchars($data['no_kp'] ?? '') ?>">
                    <?php if (isset($errors['no_kp'])): ?>
                        <div class="text-danger small mt-1"><?= $errors['no_kp'] ?></div>
                    <?php endif; ?>
                </div>

                <!-- E-mel -->
                <div class="mb-3">
                    <label for="emel" class="form-label">Alamat E-mel <span class="text-danger">*</span></label>
                    <input type="text" class="form-control <?= isset($errors['emel']) ? 'is-invalid' : '' ?>" id="emel" name="emel" value="<?= htmlspecialchars($data['emel'] ?? '') ?>">
                    <?php if (isset($errors['emel'])): ?>
                        <div class="text-danger small mt-1"><?= $errors['emel'] ?></div>
                    <?php endif; ?>
                </div>

                <!-- Tarikh Cuti -->
                <div class="mb-3">
                    <label for="tarikh_cuti" class="form-label">Tarikh Cuti <span class="text-danger">*</span></label>
                    <input type="date" class="form-control <?= isset($errors['tarikh_cuti']) ? 'is-invalid' : '' ?>" id="tarikh_cuti" name="tarikh_cuti" value="<?= htmlspecialchars($data['tarikh_cuti'] ?? '') ?>">
                    <?php if (isset($errors['tarikh_cuti'])): ?>
                        <div class="text-danger small mt-1"><?= $errors['tarikh_cuti'] ?></div>
                    <?php endif; ?>
                </div>

                <!-- Sebab Permohonan -->
                <div class="mb-4">
                    <label for="sebab" class="form-label">Sebab Permohonan <span class="text-danger">*</span></label>
                    <textarea class="form-control <?= isset($errors['sebab']) ? 'is-invalid' : '' ?>" id="sebab" name="sebab" rows="3"><?= htmlspecialchars($data['sebab'] ?? '') ?></textarea>
                    <?php if (isset($errors['sebab'])): ?>
                        <div class="text-danger small mt-1"><?= $errors['sebab'] ?></div>
                    <?php endif; ?>
                </div>

                <!-- Button Submit -->
                <button type="submit" class="btn btn-success">Submit</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>