<?php
$base = "../../";
$required_role = "student";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$user_id = $_SESSION['user_id'];
$conn = get_connection();

$sql = "SELECT sub.subject_id, sub.subject_code, sub.subject_name,
               COUNT(a.attendance_id) AS total_classes,
               SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) AS present_classes,
               SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END) AS absent_classes
        FROM students st
        JOIN subjects sub ON sub.course_id = st.course_id AND sub.semester = st.semester
        LEFT JOIN attendance a ON a.student_id = st.student_id AND a.subject_id = sub.subject_id
        WHERE st.user_id = ?
        GROUP BY sub.subject_id, sub.subject_code, sub.subject_name
        ORDER BY sub.subject_code";
$ps = $conn->prepare($sql);
$ps->bind_param("i", $user_id);
$ps->execute();
$rs = $ps->get_result();
?>

<main class="container py-4 min-vh-75">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">My Attendance</h1>
        <a href="../dashboard.php" class="btn btn-secondary">Back</a>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>Subject Code</th>
                <th>Subject Name</th>
                <th>Total Classes</th>
                <th>Present</th>
                <th>Absent</th>
                <th>Attendance %</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if($rs->num_rows == 0){ ?>
                <tr>
                    <td colspan="7" class="text-center">No subjects found for your course and semester</td>
                </tr>
            <?php } ?>

            <?php while($row = $rs->fetch_assoc()){ ?>
                <?php
                    $total = $row['total_classes'];
                    $present = $row['present_classes'] ?? 0;
                    $absent = $row['absent_classes'] ?? 0;
                    $pct = $total > 0 ? round(($present * 100) / $total, 2) : 0;
                ?>
                <tr>
                    <td><?php echo $row['subject_code']; ?></td>
                    <td><?php echo $row['subject_name']; ?></td>
                    <td><?php echo $total; ?></td>
                    <td><?php echo $present; ?></td>
                    <td><?php echo $absent; ?></td>
                    <td><?php echo $pct; ?>%</td>
                    <td>
                        <a href="attendance_details.php?subject_id=<?php echo $row['subject_id']; ?>"
                           class="btn btn-primary btn-sm">View Details</a>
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
