<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin"){
    header("location:../../index.php");
}
if(!isset($_GET['id'])){
    header("location:students.php");
}
$id = $_GET['id'];
require_once "../../config/db.php";

$conn = get_connection();
$sql = "SELECT user_id FROM students WHERE student_id = ?";
$ps = $conn->prepare($sql);
$ps->bind_param("i", $id);
$ps->execute();
$rs = $ps->get_result();

if($rs->num_rows == 1){
    $row = $rs->fetch_assoc();
    $user_id = $row['user_id'];

    $sql = "DELETE FROM users WHERE user_id = ?";
    $ps = $conn->prepare($sql);
    $ps->bind_param("i", $user_id);
    $res = $ps->execute();
    $conn->close();

    if($res){
?>
        <script>
            alert("Student Deleted");
            window.location = "students.php";
        </script>
<?php
    } else {
?>
        <script>
            alert("Student Not Deleted");
            window.location = "students.php";
        </script>
<?php
    }
} else {
    $conn->close();
    header("location:students.php");
}
?>
