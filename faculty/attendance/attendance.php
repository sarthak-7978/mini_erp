<?php
$base = "../../";
$required_role = "faculty";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$user_id = $_SESSION['user_id'];
$subject_id = $_GET['subject_id'] ?? 0;
$date = $_GET['date'] ?? date("Y-m-d");
$msg = "";
$error = false;

$conn = get_connection();

$sql = "SELECT s.*, c.course_name
        FROM subjects s
        JOIN faculty f ON f.faculty_id = s.faculty_id
        LEFT JOIN courses c ON c.course_id = s.course_id
        WHERE f.user_id = ?
        ORDER BY s.subject_code";
$ps = $conn->prepare($sql);
$ps->bind_param("i", $user_id);
$ps->execute();
$subjects_rs = $ps->get_result();

$subjects = [];
while($row = $subjects_rs->fetch_assoc()){
    $subjects[$row['subject_id']] = $row;
}

if($_SERVER['REQUEST_METHOD'] == "POST" && isset($subjects[$subject_id])){
    try{
        $post_date = $_POST['attendance_date'] ?? $date;
        $date = $post_date;
        $statuses = $_POST['status'] ?? [];

        $sql = "INSERT INTO attendance(student_id, subject_id, attendance_date, status)
                VALUES(?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE status = ?";
        $ps = $conn->prepare($sql);

        foreach($statuses as $student_id => $status){
            $ps->bind_param("iisss", $student_id, $subject_id, $post_date, $status, $status);
            $ps->execute();
        }
        $msg = "Attendance Saved Successfully for " . $post_date;
        $error = false;
    } catch(mysqli_sql_exception $se){
        $msg = "DB Error: " . $se->getMessage();
        $error = true;
    }
}

$students_rs = null;
$summary_rs = null;

if($subject_id && isset($subjects[$subject_id])){
    $sub = $subjects[$subject_id];

    $sql = "SELECT st.student_id, st.roll_no, st.student_name, a.status
            FROM students st
            LEFT JOIN attendance a ON a.student_id = st.student_id
                AND a.subject_id = ? AND a.attendance_date = ?
            WHERE st.course_id = ? AND st.semester = ?
            ORDER BY st.roll_no";
    $ps = $conn->prepare($sql);
    $ps->bind_param("isii", $subject_id, $date, $sub['course_id'], $sub['semester']);
    $ps->execute();
    $students_rs = $ps->get_result();

    $sql = "SELECT st.student_id, st.roll_no, st.student_name,
                   COUNT(a.attendance_id) AS total_classes,
                   SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) AS present_classes,
                   SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END) AS absent_classes
            FROM students st
            LEFT JOIN attendance a ON a.student_id = st.student_id AND a.subject_id = ?
            WHERE st.course_id = ? AND st.semester = ?
            GROUP BY st.student_id, st.roll_no, st.student_name
            ORDER BY st.roll_no";
    $ps = $conn->prepare($sql);
    $ps->bind_param("iii", $subject_id, $sub['course_id'], $sub['semester']);
    $ps->execute();
    $summary_rs = $ps->get_result();
}
?>

<main class="container py-4 min-vh-75">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Attendance Management</h1>
        <a href="../dashboard.php" class="btn btn-secondary">Back</a>
    </div>

    <form action="attendance.php" method="get" class="row g-2 mb-4">
        <div class="col-md-5">
            <label>Subject</label>
            <select name="subject_id" class="form-select" required>
                <option value="">Select Subject</option>
                <?php foreach($subjects as $s){ ?>
                    <option value="<?php echo $s['subject_id']; ?>"
                        <?php if($subject_id == $s['subject_id']) echo "selected"; ?>>
                        <?php echo $s['subject_code']; ?> - <?php echo $s['subject_name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="col-md-3">
            <label>Date</label>
            <input type="date" name="date" value="<?php echo $date; ?>" class="form-control" required>
        </div>
        <div class="col-md-auto align-self-end">
            <input type="submit" class="btn btn-primary" value="Load Students">
        </div>
    </form>

    <?php if($msg != ""){ ?>
        <p class="<?php echo $error ? "text-danger" : "text-success"; ?>"><?php echo $msg; ?></p>
    <?php } ?>

    <?php if($subject_id && isset($subjects[$subject_id])){ ?>
        <?php if(!$students_rs || $students_rs->num_rows == 0){ ?>
            <p class="text-muted">No students found for this subject.</p>
        <?php } else { ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Mark Attendance (Date: <?php echo $date; ?>)</h5>
                </div>
                <div class="card-body">
                    <form action="attendance.php?subject_id=<?php echo $subject_id; ?>&date=<?php echo $date; ?>" method="post">
                        <input type="hidden" name="attendance_date" value="<?php echo $date; ?>">
                        <table class="table table-striped table-bordered">
                            <thead class="table-primary">
                                <tr>
                                    <th>Roll No</th>
                                    <th>Student Name</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($st = $students_rs->fetch_assoc()){ ?>
                                    <tr>
                                        <td><?php echo $st['roll_no']; ?></td>
                                        <td><?php echo $st['student_name']; ?></td>
                                        <td>
                                            <select name="status[<?php echo $st['student_id']; ?>]" class="form-select" required>
                                                <option value="Present" <?php if($st['status'] == "Present") echo "selected"; ?>>Present</option>
                                                <option value="Absent" <?php if($st['status'] == "Absent") echo "selected"; ?>>Absent</option>
                                            </select>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <input type="submit" class="btn btn-success" value="Save Attendance">
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Attendance Records &amp; Percentage</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th>Roll No</th>
                                <th>Student Name</th>
                                <th>Total Classes</th>
                                <th>Present</th>
                                <th>Absent</th>
                                <th>Percentage</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $summary_rs->fetch_assoc()){ ?>
                                <?php
                                    $total = $row['total_classes'];
                                    $present = $row['present_classes'] ?? 0;
                                    $absent = $row['absent_classes'] ?? 0;
                                    $pct = $total > 0 ? round(($present * 100) / $total, 2) : 0;
                                ?>
                                <tr>
                                    <td><?php echo $row['roll_no']; ?></td>
                                    <td><?php echo $row['student_name']; ?></td>
                                    <td><?php echo $total; ?></td>
                                    <td><?php echo $present; ?></td>
                                    <td><?php echo $absent; ?></td>
                                    <td><?php echo $pct; ?>%</td>
                                    <td>
                                        <a href="attendance_details.php?subject_id=<?php echo $subject_id; ?>&student_id=<?php echo $row['student_id']; ?>"
                                           class="btn btn-primary btn-sm">View Details</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
</main>

<?php
$conn->close();
include_once "../../config/footer.php";
?>
