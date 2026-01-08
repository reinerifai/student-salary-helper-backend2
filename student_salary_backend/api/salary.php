<?php
include "../config/db.php";
$student_id = $_POST['student_id'];

$res = mysqli_query($con,"SELECT * FROM salaries WHERE student_id='$student_id'");
$data = [];
while($row = mysqli_fetch_assoc($res)){
    $data[] = $row;
}
echo json_encode($data);
?>