<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin"){
    header("location:../../index.php");
}
if(!isset($_GET['id'])){
    header("location:subjects.php");
}
$id = $_GET['id'];
require_once "../../config/db.php";

$conn = get_connection();
$sql = "DELETE FROM subjects WHERE subject_id = ?";
$ps = $conn->prepare($sql);
$ps->bind_param("i", $id);
$res = $ps->execute();
$conn->close();

if($res){
?>
    <script>
        alert("Subject Deleted");
        window.location = "subjects.php";
    </script>
<?php
} else {
?>
    <script>
        alert("Subject Not Deleted");
        window.location = "subjects.php";
    </script>
<?php
}
?>
