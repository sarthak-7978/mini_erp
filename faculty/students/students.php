<?php
if(!isset($_GET['subject_id'])){
    header("location:../dashboard.php");
}
$subject_id = $_GET['subject_id'];

$base = "../../";
$required_role = "faculty";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$user_id = $_SESSION['user_id'];
$conn = get_connection();

$sql = "SELECT s.*, c.course_name
        FROM subjects s
        JOIN faculty f ON f.faculty_id = s.faculty_id
        LEFT JOIN courses c ON c.course_id = s.course_id
        WHERE s.subject_id = ? AND f.user_id = ?";
$ps = $conn->prepare($sql);
$ps->bind_param("ii", $subject_id, $user_id);
$ps->execute();
$subject = $ps->get_result()->fetch_assoc();

if(!$subject){
    $conn->close();
    header("location:../dashboard.php");
}

$sql = "SELECT st.*, c.course_name
        FROM students st
        LEFT JOIN courses c ON c.course_id = st.course_id
        WHERE st.course_id = ? AND st.semester = ?
        ORDER BY st.roll_no";
$ps = $conn->prepare($sql);
$ps->bind_param("ii", $subject['course_id'], $subject['semester']);
$ps->execute();
$rs = $ps->get_result();
?>

<main class="container py-4 min-vh-75">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-0">Assigned Students</h1>
            <p class="text-muted mb-0">
                <?php echo $subject['subject_code']; ?> - <?php echo $subject['subject_name']; ?>
                (<?php echo $subject['course_name']; ?>, Sem <?php echo $subject['semester']; ?>)
            </p>
        </div>
        <a href="../dashboard.php" class="btn btn-secondary">Back</a>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>Roll No</th>
                <th>Student Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Course</th>
                <th>Semester</th>
            </tr>
        </thead>
        <tbody>
            <?php if($rs->num_rows == 0){ ?>
                <tr>
                    <td colspan="6" class="text-center">No students found for this course and semester</td>
                </tr>
            <?php } ?>

            <?php while($st = $rs->fetch_assoc()){ ?>
                <tr>
                    <td><?php echo $st['roll_no']; ?></td>
                    <td><?php echo $st['student_name']; ?></td>
                    <td><?php echo $st['email']; ?></td>
                    <td><?php echo $st['mobile']; ?></td>
                    <td><?php echo $st['course_name']; ?></td>
                    <td><?php echo $st['semester']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</main>

<?php
$conn->close();
include_once "../../config/footer.php";
?>
