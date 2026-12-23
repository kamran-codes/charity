<?php

session_start();

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "charity",
    3307
);

if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}


if($_SERVER["REQUEST_METHOD"] != "POST"){

    header("Location: /charity/signin.php");

    exit();

}


$email = $_POST['email'];
$password = $_POST['password'];


$sql = "SELECT * FROM users WHERE email='$email'";

$result = mysqli_query($conn,$sql);


if(!$result){

    die("Database error: " . mysqli_error($conn));

}


$users = mysqli_fetch_assoc($result);


if(!$users){

    header(
        "Location: /charity/signin.php?error=Wrong email"
    );

    exit();

}


if(!password_verify($password,$users['password'])){

    header(
        "Location: /charity/signin.php?error=Wrong password"
    );

    exit();

}


/* SESSION */

$_SESSION['user_id'] = $users['id'];

$_SESSION['name'] = $users['name'];

$_SESSION['role'] = $users['role'];


/* REDIRECT */

if($users['role'] == "admin"){

    header(
        "Location: /charity/admin/alldata.php"
    );

    exit();

}


header(
    "Location: /charity/index.php"
);

exit();

?>