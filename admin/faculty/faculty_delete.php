<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin"){
    header("location:../../index.php");
}
if(!isset($_GET['id'])){
    header("location:faculty.php");
}
$id = $_GET['id'];
require_once "../../config/db.php";

$conn = get_connection();
$sql = "SELECT user_id FROM faculty WHERE faculty_id = ?";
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
            alert("Faculty Deleted");
            window.location = "faculty.php";
        </script>
<?php
    } else {
?>
        <script>
            alert("Faculty Not Deleted");
            window.location = "faculty.php";
        </script>
<?php
    }
} else {
    $conn->close();
    header("location:faculty.php");
}
?>
