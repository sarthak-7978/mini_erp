<?php
if(!isset($_GET['subject_id']) || !isset($_GET['student_id'])){
    header("location:attendance.php");
}
$subject_id = $_GET['subject_id'];
$student_id = $_GET['student_id'];

$base = "../../";
$required_role = "faculty";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$user_id = $_SESSION['user_id'];
$conn = get_connection();

$sql = "SELECT s.subject_code, s.subject_name
        FROM subjects s
        JOIN faculty f ON f.faculty_id = s.faculty_id
        WHERE s.subject_id = ? AND f.user_id = ?";
$ps = $conn->prepare($sql);
$ps->bind_param("ii", $subject_id, $user_id);
$ps->execute();
$subject = $ps->get_result()->fetch_assoc();

$sql = "SELECT roll_no, student_name FROM students WHERE student_id = ?";
$ps = $conn->prepare($sql);
$ps->bind_param("i", $student_id);
$ps->execute();
$student = $ps->get_result()->fetch_assoc();

if(!$subject || !$student){
    $conn->close();
    header("location:attendance.php");
}

$sql = "SELECT attendance_date, status
        FROM attendance
        WHERE subject_id = ? AND student_id = ?
        ORDER BY attendance_date DESC";
$ps = $conn->prepare($sql);
$ps->bind_param("ii", $subject_id, $student_id);
$ps->execute();
$rs = $ps->get_result();
?>

<main class="container py-4 min-vh-75">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-0">Attendance Details</h1>
            <p class="text-muted mb-0">
                Student: <?php echo $student['roll_no']; ?> - <?php echo $student['student_name']; ?> |
                Subject: <?php echo $subject['subject_code']; ?> - <?php echo $subject['subject_name']; ?>
            </p>
        </div>
        <a href="attendance.php?subject_id=<?php echo $subject_id; ?>" class="btn btn-secondary">Back</a>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if($rs->num_rows == 0){ ?>
                <tr>
                    <td colspan="2" class="text-center">No attendance records found</td>
                </tr>
            <?php } ?>

            <?php while($row = $rs->fetch_assoc()){ ?>
                <tr>
                    <td><?php echo $row['attendance_date']; ?></td>
                    <td class="<?php echo $row['status'] == 'Present' ? 'text-success fw-bold' : 'text-danger fw-bold'; ?>">
                        <?php echo $row['status']; ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</main>

<?php
$conn->close();
include_once "../../config/footer.php";
?>
