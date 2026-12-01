<?php
if(!isset($_GET['id'])){
    header("location:subjects.php");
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
        $subject_code = $_POST['subject_code'];
        $subject_name = $_POST['subject_name'];
        $course_id = $_POST['course_id'];
        $semester = $_POST['semester'];
        $faculty_id = $_POST['faculty_id'] == "" ? null : $_POST['faculty_id'];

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
            $sql = "UPDATE subjects
                    SET subject_code = ?, subject_name = ?, course_id = ?, semester = ?, faculty_id = ?
                    WHERE subject_id = ?";
            $ps = $conn->prepare($sql);
            $ps->bind_param("ssiiii", $subject_code, $subject_name, $course_id, $semester, $faculty_id, $id);
            if($ps->execute()){
                $msg = "Subject Updated Successfully";
                $error = false;
            }
        }
    } catch(mysqli_sql_exception $se){
        $msg = "DB Error: " . $se->getMessage();
        $error = true;
    }
}

$courses_rs = $conn->query("SELECT * FROM courses ORDER BY course_name");
$faculty_rs = $conn->query("SELECT * FROM faculty ORDER BY faculty_name");

$sql = "SELECT * FROM subjects WHERE subject_id = ?";
$ps = $conn->prepare($sql);
$ps->bind_param("i", $id);
$ps->execute();
$rs = $ps->get_result();

if($rs->num_rows != 1){
?>
    <script>
        alert("Invalid Subject ID");
        window.location = "subjects.php";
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
                    <h3>Update Subject</h3>
                </div>
                <div class="card-body">
                    <?php if($msg != ""){ ?>
                        <p class="<?php echo $error ? "text-danger" : "text-success"; ?>"><?php echo $msg; ?></p>
                    <?php } ?>

                    <form action="subject_update.php?id=<?php echo $s['subject_id']; ?>" method="post">
                        <label>Subject Code</label>
                        <input type="text" name="subject_code" value="<?php echo $s['subject_code']; ?>" class="form-control mb-2" required>

                        <label>Subject Name</label>
                        <input type="text" name="subject_name" value="<?php echo $s['subject_name']; ?>" class="form-control mb-2" required>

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
                        <input type="number" name="semester" value="<?php echo $s['semester']; ?>" class="form-control mb-2" min="1" required>

                        <label>Assign Faculty</label>
                        <select name="faculty_id" class="form-select mb-3">
                            <option value="">Not Assigned</option>
                            <?php while($f = $faculty_rs->fetch_assoc()){ ?>
                                <option value="<?php echo $f['faculty_id']; ?>"
                                    <?php if($s['faculty_id'] == $f['faculty_id']) echo "selected"; ?>>
                                    <?php echo $f['faculty_name']; ?> (<?php echo $f['department']; ?>)
                                </option>
                            <?php } ?>
                        </select>

                        <input type="submit" class="btn btn-primary" value="Update">
                        <a href="subjects.php" class="btn btn-secondary">Back</a>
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
