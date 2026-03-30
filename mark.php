<?php
include "db.php";

if (isset($_GET['id'])) {

    $student_id = $_GET['id'];
    $date = date("Y-m-d");
    $time = date("H:i:s");

    // prevent duplicate attendance
    $check = "SELECT * FROM attendance 
              WHERE student_id='$student_id' AND date='$date'";

    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "Attendance already marked!";
    } else {
        $sql = "INSERT INTO attendance (student_id, date, time, status)
                VALUES ('$student_id', '$date', '$time', 'Present')";

        mysqli_query($conn, $sql);

        echo "Attendance Marked Successfully ✅";
    }
}
?>