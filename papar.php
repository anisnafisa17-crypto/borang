<?php
session_start();
$jenis = $_GET['jenis'] ?? 'session';
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paparan Data - <?= strtoupper(htmlspecialchars($jenis)) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4 mb-5 p-4 bg-white shadow-sm rounded">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Data Disimpan: <span class="badge bg-primary"><?= strtoupper(htmlspecialchars($jenis)) ?></span></h4>
        <div class="fw-medium">
            [ <a href="papar.php?jenis=session" class="text-decoration-none text-dark">Session</a> ]
            [ <a href="papar.php?jenis=cookies" class="text-decoration-none text-dark">Cookies</a> ]
            [ <a href="papar.php?jenis=mysql" class="text-decoration-none text-dark">MySQL</a> ]
        </div>
    </div>

    <?php if ($jenis == 'session'): ?>
        <?php if (isset($_SESSION['permohonan'])): $d = $_SESSION['permohonan']; ?>
            <div class="alert alert-info">Data ini disimpan dalam <strong>Session</strong> (akan hilang selepas browser ditutup).</div>
            <ul class="list-group mb-3">
                <li class="list-group-item"><strong>Nama:</strong> <?= htmlspecialchars($d['nama']) ?></li>
                <li class="list-group-item"><strong>No. KP:</strong> <?= htmlspecialchars($d['no_ic']) ?></li>
                <li class="list-group-item"><strong>E-mel:</strong> <?= htmlspecialchars($d['email']) ?></li>
                <li class="list-group-item"><strong>No. Telefon:</strong> <?= htmlspecialchars($d['telefon']) ?></li>
                <li class="list-group-item"><strong>Program:</strong> <?= htmlspecialchars($d['program']) ?></li>
                <li class="list-group-item"><strong>Institusi:</strong> <?= htmlspecialchars($d['institusi']) ?></li>
            </ul>
        <?php else: ?>
            <div class="alert alert-warning">Tiada data dalam Session buat masa ini.</div>
        <?php endif; ?>

    <?php elseif ($jenis == 'cookies'): ?>
        <?php if (isset($_COOKIE['permohonan_cookie'])): $d = json_decode($_COOKIE['permohonan_cookie'], true); ?>
            <div class="alert alert-info">Data ini disimpan dalam <strong>Cookies</strong> (sah selama 1 jam).</div>
            <ul class="list-group mb-3">
                <li class="list-group-item"><strong>Nama:</strong> <?= htmlspecialchars($d['nama']) ?></li>
                <li class="list-group-item"><strong>No. KP:</strong> <?= htmlspecialchars($d['no_ic']) ?></li>
                <li class="list-group-item"><strong>E-mel:</strong> <?= htmlspecialchars($d['email']) ?></li>
                <li class="list-group-item"><strong>No. Telefon:</strong> <?= htmlspecialchars($d['telefon']) ?></li>
                <li class="list-group-item"><strong>Program:</strong> <?= htmlspecialchars($d['program']) ?></li>
                <li class="list-group-item"><strong>Institusi:</strong> <?= htmlspecialchars($d['institusi']) ?></li>
            </ul>
        <?php else: ?>
            <div class="alert alert-warning">Tiada data dalam Cookies atau tempoh telah tamat.</div>
        <?php endif; ?>

    <?php elseif ($jenis == 'mysql'): ?>
        <div class="alert alert-success">Data ini disimpan secara kekal dalam pangkalan data <strong>permohonan_db</strong>.</div>
        <?php
        $conn = @new mysqli("localhost", "root", "", "permohonan_db");
        if ($conn->connect_error) {
            echo "<div class='alert alert-danger'>Ralat sambungan MySQL: " . htmlspecialchars($conn->connect_error) . "</div>";
        } else {
            $res = $conn->query("SELECT * FROM permohonan ORDER BY id DESC");
            if ($res && $res->num_rows > 0) {
                echo "<table class='table table-bordered table-striped'><thead><tr><th>Nama</th><th>No. KP</th><th>E-mel</th><th>Telefon</th><th>Program</th><th>Institusi</th></tr></thead><tbody>";
                while ($row = $res->fetch_assoc()) {
                    echo "<tr>
                        <td>" . htmlspecialchars($row['nama']) . "</td>
                        <td>" . htmlspecialchars($row['no_ic']) . "</td>
                        <td>" . htmlspecialchars($row['email']) . "</td>
                        <td>" . htmlspecialchars($row['telefon']) . "</td>
                        <td>" . htmlspecialchars($row['program']) . "</td>
                        <td>" . htmlspecialchars($row['institusi']) . "</td>
                    </tr>";
                }
                echo "</tbody></table>";
            } else {
                echo "<div class='alert alert-warning'>Tiada rekod dalam jadual <code>permohonan</code>.</div>";
            }
            $conn->close();
        }
        ?>
    <?php endif; ?>

    <a href="index.php" class="btn btn-secondary mt-2">&larr; Kembali ke Borang</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>