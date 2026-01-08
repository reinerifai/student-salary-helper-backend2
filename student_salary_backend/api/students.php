<?php
include "../config/db.php";
$user_id = $_POST['user_id'];

$res = mysqli_query($con,"SELECT * FROM students WHERE user_id='$user_id'");
$data = [];
while($row = mysqli_fetch_assoc($res)){
    $data[] = $row;
}
echo json_encode($data);
?>