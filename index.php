<?php
session_start();

$nama = $_SESSION['nama'] ?? '';
$success = $_GET['success'] ?? '';
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Sambung Belajar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <div class="card shadow mx-auto" style="max-width: 700px;">

        <div class="card-header bg-primary text-white text-center">
            <h3>Borang Permohonan Sambung Belajar</h3>
        </div>

        <div class="card-body">

            <?php if ($success == '1') { ?>
                <div class="alert alert-success">
                    Permohonan berjaya dihantar!
                </div>
            <?php } ?>

            <?php if ($nama != '') { ?>
                <div class="alert alert-info">
                    Selamat datang kembali,
                    <?= htmlspecialchars($nama) ?>!
                </div>
            <?php } ?>

            <p class="text-muted small">
                <span class="text-danger">*</span>
                Wajib diisi
            </p>

            <form action="proses.php" method="POST">

                <!-- Nama Penuh -->
                <div class="mb-3">
                    <label class="form-label">
                        Nama Penuh <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="nama"
                           class="form-control"
                           value="<?= htmlspecialchars($nama) ?>"
                           required>
                </div>

                <!-- No Kad Pengenalan -->
                <div class="mb-3">
                    <label class="form-label">
                        No. Kad Pengenalan
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="no_ic"
                           class="form-control"
                           required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">
                        Alamat Email
                        <span class="text-danger">*</span>
                    </label>

                    <input type="email" name="email"
                           class="form-control"
                           required>
                </div>

                <!-- Telefon -->
                <div class="mb-3">
                    <label class="form-label">
                        No. Telefon
                        <span class="text-danger">*</span>
                    </label>

                    <input type="tel" name="telefon"
                           class="form-control"
                           required>
                </div>

                <!-- Program -->
                <div class="mb-3">
                    <label class="form-label">
                        Program Pengajian
                        <span class="text-danger">*</span>
                    </label>

                    <select name="program"
                            class="form-select" required>

                        <option value="">-- Pilih Program --</option>

                        <option value="Diploma Teknologi Maklumat">
                            Diploma Teknologi Maklumat
                        </option>

                        <option value="Diploma Kejuruteraan">
                            Diploma Kejuruteraan
                        </option>

                        <option value="Diploma Perakaunan">
                            Diploma Perakaunan
                        </option>

                        <option value="Diploma Pengurusan">
                            Diploma Pengurusan
                        </option>

                    </select>
                </div>

                <!-- Institusi -->
                <div class="mb-3">
                    <label class="form-label">
                        Institusi Pilihan
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="institusi"
                           class="form-control"
                           required>
                </div>

                <!-- Button -->
                <button type="submit" name="hantar"
                        class="btn btn-primary w-100">
                    Hantar Permohonan
                </button>

            </form>

        </div>

        <div class="card-footer text-center text-muted">
            Sistem Permohonan Sambung Belajar
        </div>

    </div>

</div>

</body>
</html>