<?php
if(!isset($_GET['id'])){
    header("location:students.php");
}
$id = $_GET['id'];

$base = "../../";
$required_role = "admin";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$msg = "";
$error = false;

$conn = get_connection();

if($_SERVER['REQUEST_METHOD'] == "POST"){
    try{
        $roll_no = $_POST['roll_no'];
        $student_name = $_POST['student_name'];
        $email = $_POST['email'];
        $mobile = $_POST['mobile'];
        $course_id = $_POST['course_id'];
        $semester = $_POST['semester'];

        $ps = $conn->prepare("SELECT total_semesters FROM courses WHERE course_id = ?");
        $ps->bind_param("i", $course_id);
        $ps->execute();
        $course = $ps->get_result()->fetch_assoc();

        if(!$course){
            $msg = "Select a valid course";
            $error = true;
        } elseif($semester < 1 || $semester > $course['total_semesters']){
            $msg = "Semester must be between 1 and " . $course['total_semesters'];
            $error = true;
        } else {
            $sql = "UPDATE students
                    SET roll_no = ?, student_name = ?, email = ?, mobile = ?, course_id = ?, semester = ?
                    WHERE student_id = ?";
            $ps = $conn->prepare($sql);
            $ps->bind_param("ssssiii", $roll_no, $student_name, $email, $mobile, $course_id, $semester, $id);
            if($ps->execute()){
                $msg = "Student Updated Successfully";
                $error = false;
            }
        }
    } catch(mysqli_sql_exception $se){
        $msg = "DB Error: " . $se->getMessage();
        $error = true;
    }
}

$courses_rs = $conn->query("SELECT * FROM courses ORDER BY course_name");

$sql = "SELECT * FROM students WHERE student_id = ?";
$ps = $conn->prepare($sql);
$ps->bind_param("i", $id);
$ps->execute();
$rs = $ps->get_result();

if($rs->num_rows != 1){
?>
    <script>
        alert("Invalid Student ID");
        window.location = "students.php";
    </script>
<?php
}
$s = $rs->fetch_assoc();
?>

<main class="container py-4 min-vh-75">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h3>Update Student</h3>
                </div>
                <div class="card-body">
                    <?php if($msg != ""){ ?>
                        <p class="<?php echo $error ? "text-danger" : "text-success"; ?>"><?php echo $msg; ?></p>
                    <?php } ?>

                    <form action="student_update.php?id=<?php echo $s['student_id']; ?>" method="post">
                        <label>Roll Number</label>
                        <input type="text" name="roll_no" value="<?php echo $s['roll_no']; ?>" class="form-control mb-2" required>

                        <label>Student Name</label>
                        <input type="text" name="student_name" value="<?php echo $s['student_name']; ?>" class="form-control mb-2" required>

                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo $s['email']; ?>" class="form-control mb-2">

                        <label>Mobile</label>
                        <input type="text" name="mobile" value="<?php echo $s['mobile']; ?>" class="form-control mb-2">

                        <label>Course</label>
                        <select name="course_id" class="form-select mb-2" required>
                            <option value="">Select Course</option>
                            <?php while($c = $courses_rs->fetch_assoc()){ ?>
                                <option value="<?php echo $c['course_id']; ?>"
                                    <?php if($s['course_id'] == $c['course_id']) echo "selected"; ?>>
                                    <?php echo $c['course_name']; ?> (<?php echo $c['total_semesters']; ?> Semesters)
                                </option>
                            <?php } ?>
                        </select>

                        <label>Semester</label>
                        <input type="number" name="semester" value="<?php echo $s['semester']; ?>" class="form-control mb-3" min="1" required>

                        <input type="submit" class="btn btn-primary" value="Update">
                        <a href="students.php" class="btn btn-secondary">Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
$conn->close();
include_once "../../config/footer.php";
?>
