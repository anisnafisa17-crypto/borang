<?php
session_start();

// Sambungan database
$conn = new mysqli("localhost", "root", "", "permohonan_db");

// Semak database
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if (isset($_POST['hantar'])) {

    // Ambil data borang
    $nama = trim($_POST['nama']);
    $no_ic = trim($_POST['no_ic']);
    $email = trim($_POST['email']);
    $telefon = trim($_POST['telefon']);
    $program = trim($_POST['program']);
    $institusi = trim($_POST['institusi']);

    // SESSION
    $_SESSION['nama'] = $nama;
    $_SESSION['email'] = $email;
    $_SESSION['program'] = $program;

    // COOKIES (7 hari)
    setcookie("nama_pemohon", $nama, time() + (86400 * 7), "/");

    // MYSQL
    $sql = "INSERT INTO permohonan
    (nama, no_ic, email, telefon, program, institusi)
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssss",
        $nama,
        $no_ic,
        $email,
        $telefon,
        $program,
        $institusi
    );

    if ($stmt->execute()) {

        ?>

        <!DOCTYPE html>
        <html lang="ms">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport"
                  content="width=device-width, initial-scale=1.0">

            <title>Permohonan Berjaya</title>

            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
                  rel="stylesheet">
        </head>

        <body class="bg-light">

        <div class="container mt-5">

            <div class="card shadow mx-auto"
                 style="max-width: 600px;">

                <div class="card-body text-center">

                    <h3 class="text-success">
                        Permohonan Berjaya!
                    </h3>

                    <p>Terima kasih kerana membuat permohonan.</p>

                    <hr>

                    <p>
                        <b>Nama:</b>
                        <?= htmlspecialchars($nama) ?>
                    </p>

                    <p>
                        <b>No. Kad Pengenalan:</b>
                        <?= htmlspecialchars($no_ic) ?>
                    </p>

                    <p>
                        <b>Email:</b>
                        <?= htmlspecialchars($email) ?>
                    </p>

                    <p>
                        <b>No. Telefon:</b>
                        <?= htmlspecialchars($telefon) ?>
                    </p>

                    <p>
                        <b>Program:</b>
                        <?= htmlspecialchars($program) ?>
                    </p>

                    <p>
                        <b>Institusi:</b>
                        <?= htmlspecialchars($institusi) ?>
                    </p>

                    <a href="index.php?success=1"
                       class="btn btn-primary mt-3">
                        Kembali ke Borang
                    </a>

                </div>

            </div>

        </div>

        </body>
        </html>

        <?php

    } else {
        echo "Ralat: " . htmlspecialchars($stmt->error);
    }

    $stmt->close();
    $conn->close();

} else {
    header("Location: index.php");
    exit();
}
?>