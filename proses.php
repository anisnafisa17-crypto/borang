<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama      = trim($_POST['nama'] ?? '');
    $no_ic     = trim($_POST['no_ic'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $telefon   = trim($_POST['telefon'] ?? '');
    $program   = trim($_POST['program'] ?? '');
    $institusi = trim($_POST['institusi'] ?? '');

    $errors = [];

    if (empty($nama)) {
        $errors['nama'] = "Sila masukkan nama penuh anda.";
    }
    if (empty($no_ic)) {
        $errors['no_ic'] = "Sila masukkan No. Kad Pengenalan.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Sila masukkan alamat e-mel yang sah.";
    }
    if (empty($telefon) || !preg_match('/^[0-9]{10,11}$/', $telefon)) {
        $errors['telefon'] = "Sila masukkan nombor telefon yang sah (10-11 digit).";
    }
    if (empty($program)) {
        $errors['program'] = "Sila pilih program pengajian.";
    }
    if (empty($institusi)) {
        $errors['institusi'] = "Sila masukkan nama institusi.";
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $_POST;
        header("Location: index.php");
        exit();
    }

    $dataPermohonan = [
        'nama'      => $nama,
        'no_ic'     => $no_ic,
        'email'     => $email,
        'telefon'   => $telefon,
        'program'   => $program,
        'institusi' => $institusi
    ];

    // 1. SIMPAN KE SESSION
    $_SESSION['permohonan'] = $dataPermohonan;

    // 2. SIMPAN KE COOKIES (sah selama 1 jam)
    setcookie("permohonan_cookie", json_encode($dataPermohonan), time() + 3600, "/");

    // 3. SIMPAN KE MYSQL
    $conn = new mysqli("localhost", "root", "", "permohonan_db");
    if ($conn->connect_error) {
        die("Sambungan MySQL gagal: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO permohonan (nama, no_ic, email, telefon, program, institusi) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $nama, $no_ic, $email, $telefon, $program, $institusi);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: papar.php?jenis=mysql");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>