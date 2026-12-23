<?php

$conn = mysqli_connect("localhost", "root", "", "charity", 3307);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$title = $_POST['title'];
$description = $_POST['description'];
$goal_amount = $_POST['goal_amount'];
$raised_amount = $_POST['raised_amount'];
$end_date = $_POST['end_date'];
$created_at = $_POST['created_at'];
$status = $_POST['status'];


$title = mysqli_real_escape_string($conn, $title);
$description = mysqli_real_escape_string($conn, $description);
$goal_amount = mysqli_real_escape_string($conn, $goal_amount);
$raised_amount = mysqli_real_escape_string($conn, $raised_amount);
$end_date = mysqli_real_escape_string($conn, $end_date);
$created_at = mysqli_real_escape_string($conn, $created_at);
$status = mysqli_real_escape_string($conn, $status);



$image_path = '';

if (isset($_FILES['image_path']) && $_FILES['image_path']['error'] === 0) {

    $fileName = time() . "_" . basename($_FILES['image_path']['name']);

    $uploadFolder = "../uploads/";

    // Create uploads folder if it doesn't exist
    if (!is_dir($uploadFolder)) {
        mkdir($uploadFolder, 0777, true);
    }

    $targetPath = $uploadFolder . $fileName;

    if (move_uploaded_file($_FILES['image_path']['tmp_name'], $targetPath)) {

        // Path saved in database
        $image_path = "uploads/" . $fileName;

    } else {

        die("Image upload failed");

    }
}


$sql = "INSERT INTO campaigns
        (title, description, goal_amount, raised_amount, end_date, created_at, image_path, status)
        VALUES
        ('$title', '$description', '$goal_amount', '$raised_amount', '$end_date', '$created_at', '$image_path', '$status')";


$result = mysqli_query($conn, $sql);


if ($result) {

    echo "Campaign added successfully";

} else {

    echo "Error: " . mysqli_error($conn);

}
mysqli_close($conn);

?>