<?php
session_start();

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Sambung Belajar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4 mb-5 p-4 bg-white shadow-sm rounded">

    <div class="d-flex justify-content-end mb-2 fw-medium">
        <div>
            [ <a href="papar.php?jenis=session" class="text-decoration-none text-dark">Session</a> ]
            [ <a href="papar.php?jenis=cookies" class="text-decoration-none text-dark">Cookies</a> ]
            [ <a href="papar.php?jenis=mysql" class="text-decoration-none text-dark">MySQL</a> ]
        </div>
    </div>

    <h3 class="text-center mb-4">Borang Permohonan Sambung Belajar</h3>

    <form action="proses.php" method="POST">

        <div class="mb-3">
            <label for="nama" class="form-label fw-bold">Nama Penuh <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nama" name="nama"
                   placeholder="Masukkan nama penuh seperti dalam KP"
                   value="<?= htmlspecialchars($old['nama'] ?? '') ?>">
            <?php if (!empty($errors['nama'])): ?>
                <div class="form-text text-danger fst-italic"><?= $errors['nama'] ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="no_ic" class="form-label fw-bold">No. Kad Pengenalan <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="no_ic" name="no_ic"
                   placeholder="Contoh: 030512095541 atau 030512-09-5541"
                   value="<?= htmlspecialchars($old['no_ic'] ?? '') ?>">
            <?php if (!empty($errors['no_ic'])): ?>
                <div class="form-text text-danger fst-italic"><?= $errors['no_ic'] ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-bold">E-mel <span class="text-danger">*</span></label>
            <input type="email" class="form-control" id="email" name="email"
                   placeholder="Contoh: pelajar@email.com"
                   value="<?= htmlspecialchars($old['email'] ?? '') ?>">
            <?php if (!empty($errors['email'])): ?>
                <div class="form-text text-danger fst-italic"><?= $errors['email'] ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="telefon" class="form-label fw-bold">No. Telefon <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="telefon" name="telefon"
                   placeholder="Contoh: 0123456789"
                   value="<?= htmlspecialchars($old['telefon'] ?? '') ?>">
            <?php if (!empty($errors['telefon'])): ?>
                <div class="form-text text-danger fst-italic"><?= $errors['telefon'] ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="program" class="form-label fw-bold">Program Pengajian <span class="text-danger">*</span></label>
            <select class="form-select" id="program" name="program">
                <option value="">-- Sila Pilih Program --</option>
                <option value="Sarjana Muda Teknologi Maklumat" <?= (($old['program'] ?? '') == 'Sarjana Muda Teknologi Maklumat') ? 'selected' : '' ?>>Sarjana Muda Teknologi Maklumat</option>
                <option value="Sarjana Muda Kejuruteraan Perisian" <?= (($old['program'] ?? '') == 'Sarjana Muda Kejuruteraan Perisian') ? 'selected' : '' ?>>Sarjana Muda Kejuruteraan Perisian</option>
                <option value="Sarjana Muda Sains Komputer" <?= (($old['program'] ?? '') == 'Sarjana Muda Sains Komputer') ? 'selected' : '' ?>>Sarjana Muda Sains Komputer</option>
                <option value="Diploma Lanjutan Teknologi Web" <?= (($old['program'] ?? '') == 'Diploma Lanjutan Teknologi Web') ? 'selected' : '' ?>>Diploma Lanjutan Teknologi Web</option>
            </select>
            <?php if (!empty($errors['program'])): ?>
                <div class="form-text text-danger fst-italic"><?= $errors['program'] ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-4">
            <label for="institusi" class="form-label fw-bold">Institusi Dipohon <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="institusi" name="institusi"
                   placeholder="Contoh: UniMAP / UMP / UiTM"
                   value="<?= htmlspecialchars($old['institusi'] ?? '') ?>">
            <?php if (!empty($errors['institusi'])): ?>
                <div class="form-text text-danger fst-italic"><?= $errors['institusi'] ?></div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary">Hantar Permohonan</button>
        <button type="reset" class="btn btn-secondary">Set Semula</button>
    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>