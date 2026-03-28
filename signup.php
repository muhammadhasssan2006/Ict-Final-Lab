<?php
include "connection.php";

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$confirm_password = trim($_POST['confirm_password'] ?? '');

// VALIDATION
if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
    echo "<script>
    localStorage.setItem('toast','All fields required');
    localStorage.setItem('page','signup');
    window.location='index.php';
    </script>";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>
    localStorage.setItem('toast','Invalid email');
    localStorage.setItem('page','signup');
    window.location='index.php';
    </script>";
    exit;
}

if (strlen($password) < 6) {
    echo "<script>
    localStorage.setItem('toast','Password must be at least 6 characters');
    localStorage.setItem('page','signup');
    window.location='index.php';
    </script>";
    exit;
}

if ($password !== $confirm_password) {
    echo "<script>
    localStorage.setItem('toast','Passwords do not match');
    localStorage.setItem('page','signup');
    window.location='index.php';
    </script>";
    exit;
}

// CHECK EMAIL EXISTS
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<script>
    localStorage.setItem('toast','Email already exists');
    localStorage.setItem('page','signup');
    window.location='index.php';
    </script>";
    exit;
}

// INSERT USER
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $hashed_password);

if ($stmt->execute()) {
    echo "<script>
    localStorage.setItem('toast','Signup successful');
    localStorage.setItem('page','login');
    window.location='index.php';
    </script>";
} else {
    echo "<script>
    localStorage.setItem('toast','Something went wrong');
    window.location='index.php';
    </script>";
}
?>