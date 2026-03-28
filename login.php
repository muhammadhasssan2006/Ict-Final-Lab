<?php
session_start();
include "connection.php";

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($email) || empty($password)) {
    echo "<script>
    localStorage.setItem('toast','All fields required');
    localStorage.setItem('page','login');
    window.location='index.php';
    </script>";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        // ✅ STORE USER
        $_SESSION['user'] = $user['name'];
        $_SESSION['email'] = $user['email'];

        echo "<script>
        localStorage.setItem('toast','Login successful');
        window.location='index.php';
        </script>";

    } else {
        echo "<script>
        localStorage.setItem('toast','Wrong password');
        localStorage.setItem('page','login');
        window.location='index.php';
        </script>";
    }
} else {
    echo "<script>
    localStorage.setItem('toast','User not found');
    localStorage.setItem('page','login');
    window.location='index.php';
    </script>";
}
?>