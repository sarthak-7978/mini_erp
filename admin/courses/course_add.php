<?php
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
        $sql = "INSERT INTO courses(course_name, total_semesters) VALUES(?, ?)";
        $ps = $conn->prepare($sql);
        $ps->bind_param("si", $course_name, $total_semesters);
        if($ps->execute()){
            $msg = "Course Added Successfully";
            $error = false;
        }
        $conn->close();
    } catch(mysqli_sql_exception $se){
        $msg = "DB Error: " . $se->getMessage();
        $error = true;
    }
}
?>

<main class="container py-4 min-vh-75">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h3>Add Course</h3>
                </div>
                <div class="card-body">
                    <?php if($msg != ""){ ?>
                        <p class="<?php echo $error ? "text-danger" : "text-success"; ?>"><?php echo $msg; ?></p>
                    <?php } ?>

                    <form action="course_add.php" method="post">
                        <label>Course Name</label>
                        <input type="text" name="course_name" class="form-control mb-2" required>

                        <label>Total Semesters</label>
                        <input type="number" name="total_semesters" class="form-control mb-3" min="1" value="6" required>

                        <input type="submit" class="btn btn-primary" value="Add Course">
                        <a href="courses.php" class="btn btn-secondary">View Courses</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include_once "../../config/footer.php"; ?>
