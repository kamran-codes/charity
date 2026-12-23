<?php

$conn = mysqli_connect("localhost", "root", "", "charity", 3307);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$role = $_POST['role'];

$password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (name, email, password, address, phone_number, role)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssssss",
    $name,
    $email,
    $password,
    $address,
    $phone,
    $role
);

if (mysqli_stmt_execute($stmt)) {
    echo "Successfully inserted";
} else {
    echo "Error: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>