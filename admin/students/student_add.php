<?php
$base = "../../";
$required_role = "admin";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$msg = "";
$error = false;

$conn = get_connection();
$courses_rs = $conn->query("SELECT * FROM courses ORDER BY course_name");

if($_SERVER['REQUEST_METHOD'] == "POST"){
    try{
        $username = strtoupper($_POST['username']);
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
            $hashed_password = password_hash(strtolower($username), PASSWORD_DEFAULT);

            $conn->begin_transaction();

            $sql = "INSERT INTO users(username, password, role) VALUES(?, ?, 'student')";
            $ps = $conn->prepare($sql);
            $ps->bind_param("ss", $username, $hashed_password);
            $ps->execute();

            $user_id = $conn->insert_id;

            $sql = "INSERT INTO students(user_id, roll_no, student_name, email, mobile, course_id, semester)
                    VALUES(?, ?, ?, ?, ?, ?, ?)";
            $ps = $conn->prepare($sql);
            $ps->bind_param("issssii", $user_id, $roll_no, $student_name, $email, $mobile, $course_id, $semester);
            $ps->execute();

            $conn->commit();
            $msg = "Student Added Successfully. Default password is same as username.";
            $error = false;
        }
    } catch(mysqli_sql_exception $se){
        $conn->rollback();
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
                    <h3>Add Student</h3>
                </div>
                <div class="card-body">
                    <?php if($msg != ""){ ?>
                        <p class="<?php echo $error ? "text-danger" : "text-success"; ?>"><?php echo $msg; ?></p>
                    <?php } ?>

                    <form action="student_add.php" method="post">
                        <label>Username (Used for Login & Default Password)</label>
                        <input type="text" name="username" class="form-control mb-2" required>

                        <label>Roll Number</label>
                        <input type="text" name="roll_no" class="form-control mb-2" required>

                        <label>Student Name</label>
                        <input type="text" name="student_name" class="form-control mb-2" required>

                        <label>Email</label>
                        <input type="email" name="email" class="form-control mb-2">

                        <label>Mobile</label>
                        <input type="text" name="mobile" class="form-control mb-2">

                        <label>Course</label>
                        <select name="course_id" class="form-select mb-2" required>
                            <option value="">Select Course</option>
                            <?php while($c = $courses_rs->fetch_assoc()){ ?>
                                <option value="<?php echo $c['course_id']; ?>">
                                    <?php echo $c['course_name']; ?> (<?php echo $c['total_semesters']; ?> Semesters)
                                </option>
                            <?php } ?>
                        </select>

                        <label>Semester</label>
                        <input type="number" name="semester" class="form-control mb-3" min="1" value="1" required>

                        <input type="submit" class="btn btn-primary" value="Add Student">
                        <a href="students.php" class="btn btn-secondary">View Students</a>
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
