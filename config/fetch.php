<?php 
 
$conn = mysqli_connect("localhost", "root", "", "charity", 3307); 
 
if (!$conn) { 
    die("Database connection failed"); 
} 
 
$sql = "SELECT * FROM campaigns"; 
 
$result = mysqli_query($conn, $sql); 
 
if (!$result) { 
    die("Query failed: " . mysqli_error($conn)); 
} 
 
$data = []; 
 
while ($row = mysqli_fetch_assoc($result)) { 
    $data[] = $row; 
} 
 
header("Content-Type: application/json"); 
 
echo json_encode($data); 
 
mysqli_close($conn); 
 
?> 