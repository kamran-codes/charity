<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: /charity/signin.php");
    exit();
}

$conn=mysqli_connect("localhost","root","","charity",3307);

if(!$conn){
    die("Database connection failed");
}

$user_id=$_SESSION['user_id'];

$campaign_id=$_POST['campaign_id'];
$amount=$_POST['amount'];
$transaction_id=$_POST['transaction_id'];
$status=$_POST['status'];
$donated_at=$_POST['donated_at'];

if($donated_at==""){
    $donated_at=date("Y-m-d");
}

$sql="INSERT INTO donations
(user_id,campaign_id,amount,transaction_id,status,donated_at)
VALUES
('$user_id','$campaign_id','$amount','$transaction_id','$status','$donated_at')";

if(mysqli_query($conn,$sql)){
    echo "Donation recorded successfully";
}else{
    echo "Error: ".mysqli_error($conn);
}

?>