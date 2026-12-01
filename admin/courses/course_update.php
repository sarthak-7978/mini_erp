<?php
if(!isset($_GET['id'])){
    header("location:courses.php");
}
$id = $_GET['id'];

$base = "../../";
$required_role = "admin";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$msg = "";
$error = false;

if($_SERVER['REQUEST_METHOD'] == "POST"){
    try{
        $course_name = $_POST['course_name'];
        $total_semesters = $_POST['total_semesters'];

        $conn = get_connection();
        $sql = "UPDATE courses SET course_name = ?, total_semesters = ? WHERE course_id = ?";
        $ps = $conn->prepare($sql);
        $ps->bind_param("sii", $course_name, $total_semesters, $id);
        if($ps->execute()){
            $msg = "Course Updated Successfully";
            $error = false;
        }
        $conn->close();
    } catch(mysqli_sql_exception $se){
        $msg = "DB Error: " . $se->getMessage();
        $error = true;
    }
}

$conn = get_connection();
$sql = "SELECT * FROM courses WHERE course_id = ?";
$ps = $conn->prepare($sql);
$ps->bind_param("i", $id);
$ps->execute();
$rs = $ps->get_result();

if($rs->num_rows != 1){
?>
    <script>
        alert("Invalid Course ID");
        window.location = "courses.php";
    </script>
<?php
}
$c = $rs->fetch_assoc();
$conn->close();
?>

<main class="container py-4 min-vh-75">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h3>Update Course</h3>
                </div>
                <div class="card-body">
                    <?php if($msg != ""){ ?>
                        <p class="<?php echo $error ? "text-danger" : "text-success"; ?>"><?php echo $msg; ?></p>
                    <?php } ?>

                    <form action="course_update.php?id=<?php echo $c['course_id']; ?>" method="post">
                        <label>Course Name</label>
                        <input type="text" name="course_name" value="<?php echo $c['course_name']; ?>" class="form-control mb-2" required>

                        <label>Total Semesters</label>
                        <input type="number" name="total_semesters" value="<?php echo $c['total_semesters']; ?>" class="form-control mb-3" min="1" required>

                        <input type="submit" class="btn btn-primary" value="Update">
                        <a href="courses.php" class="btn btn-secondary">Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include_once "../../config/footer.php"; ?>
