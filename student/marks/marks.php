<?php
$base = "../../";
$required_role = "student";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$user_id = $_SESSION['user_id'];
$conn = get_connection();

$sql = "SELECT s.subject_code, s.subject_name, m.exam_type, m.marks_obtained, m.total_marks
        FROM marks m
        JOIN students st ON st.student_id = m.student_id
        JOIN subjects s ON s.subject_id = m.subject_id
        WHERE st.user_id = ?
        ORDER BY s.subject_code, m.exam_type";
$ps = $conn->prepare($sql);
$ps->bind_param("i", $user_id);
$ps->execute();
$rs = $ps->get_result();

function get_grade($pct){
    if($pct >= 90) return "A+";
    if($pct >= 80) return "A";
    if($pct >= 70) return "B+";
    if($pct >= 60) return "B";
    if($pct >= 50) return "C";
    if($pct >= 40) return "D";
    return "F";
}

$grand_obtained = 0;
$grand_total = 0;
?>

<main class="container py-4 min-vh-75">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">My Results</h1>
        <a href="../dashboard.php" class="btn btn-secondary">Back</a>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>Subject Code</th>
                <th>Subject Name</th>
                <th>Exam Type</th>
                <th>Marks Obtained</th>
                <th>Total Marks</th>
                <th>Percentage</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            <?php if($rs->num_rows == 0){ ?>
                <tr>
                    <td colspan="7" class="text-center">No marks uploaded yet</td>
                </tr>
            <?php } ?>

            <?php while($row = $rs->fetch_assoc()){ ?>
                <?php
                    $obtained = $row['marks_obtained'];
                    $total = $row['total_marks'];
                    $pct = $total > 0 ? round(($obtained * 100) / $total, 2) : 0;
                    $grade = get_grade($pct);

                    $grand_obtained += $obtained;
                    $grand_total += $total;
                ?>
                <tr>
                    <td><?php echo $row['subject_code']; ?></td>
                    <td><?php echo $row['subject_name']; ?></td>
                    <td><?php echo $row['exam_type']; ?></td>
                    <td><?php echo $obtained; ?></td>
                    <td><?php echo $total; ?></td>
                    <td><?php echo $pct; ?>%</td>
                    <td><strong><?php echo $grade; ?></strong></td>
                </tr>
            <?php } ?>

            <?php if($grand_total > 0){ ?>
                <?php
                    $overall_pct = round(($grand_obtained * 100) / $grand_total, 2);
                    $overall_grade = get_grade($overall_pct);
                ?>
                <tr class="table-secondary fw-bold">
                    <td colspan="3" class="text-end">Overall Total:</td>
                    <td><?php echo $grand_obtained; ?></td>
                    <td><?php echo $grand_total; ?></td>
                    <td><?php echo $overall_pct; ?>%</td>
                    <td><?php echo $overall_grade; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</main>

<?php
$conn->close();
include_once "../../config/footer.php";
?>
