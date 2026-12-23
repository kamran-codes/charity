<?php

$conn = mysqli_connect("localhost", "root", "", "charity", 3307);

if (!$conn) {
    die("Database connection failed");
}

$action = $_POST['action'];

if ($action == "GET") {
   $id = $_POST['id'];
    $sql = "SELECT * FROM campaigns WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    echo json_encode($row);
    exit;
}


$id = $_POST['id'];
$title = $_POST['title'];
$description = $_POST['description'];
$goal_amount = $_POST['goal_amount'];
$raised_amount = $_POST['raised_amount'];
$end_date = $_POST['end_date'];
$created_at = $_POST['created_at'];
$status = $_POST['status'];


// Image check

if (isset($_FILES['image_path']) && $_FILES['image_path']['error'] == 0) {

    $fileName = time() . "_" . $_FILES['image_path']['name'];

    $folder = "../uploads/";

    move_uploaded_file(
        $_FILES['image_path']['tmp_name'],
        $folder . $fileName
    );

    $image_path = "uploads/" . $fileName;

    $sql = "UPDATE campaigns SET
            title = '$title',
            description = '$description',
            goal_amount = '$goal_amount',
            raised_amount = '$raised_amount',
            image_path = '$image_path',
            end_date = '$end_date',
            created_at = '$created_at',
            status = '$status'
            WHERE id = $id";

} else {


    $sql = "UPDATE campaigns SET
            title = '$title',
            description = '$description',
            goal_amount = '$goal_amount',
            raised_amount = '$raised_amount',
            end_date = '$end_date',
            created_at = '$created_at',
            status = '$status'
            WHERE id = $id";
}


if (mysqli_query($conn, $sql)) {

    echo "Campaign updated successfully";

} else {

    echo "Error: " . mysqli_error($conn);
}

?>