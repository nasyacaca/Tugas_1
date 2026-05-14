<?php
session_start();
include "../koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $dbh->prepare("SELECT * FROM user WHERE username = :username AND password = :password");
$stmt->bindParam(':username', $username);
$stmt->bindParam(':password', $password);
$stmt->execute();

$data = $stmt->fetch(PDO::FETCH_ASSOC);

if ($data) {
    $_SESSION['user'] = $data['username'];
    $_SESSION['idlevel'] = $data['idlevel'];
    $_SESSION['login'] = true;

    header("Location: ../index.php");
    exit;
} else {
    echo "Login gagal!";
}
?>