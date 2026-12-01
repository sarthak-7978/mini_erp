<?php
$base = "../../";
$required_role = "student";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$user_id = $_SESSION['user_id'];
$conn = get_connection();

$sql = "SELECT s.*, c.course_name, c.total_semesters
        FROM students s
        LEFT JOIN courses c ON c.course_id = s.course_id
        WHERE s.user_id = ?";
$ps = $conn->prepare($sql);
$ps->bind_param("i", $user_id);
$ps->execute();
$student = $ps->get_result()->fetch_assoc();

$sql = "SELECT sub.*, c.course_name, f.faculty_name
        FROM students st
        JOIN subjects sub ON sub.course_id = st.course_id AND sub.semester = st.semester
        LEFT JOIN courses c ON c.course_id = sub.course_id
        LEFT JOIN faculty f ON f.faculty_id = sub.faculty_id
        WHERE st.user_id = ?
        ORDER BY sub.subject_code";
$ps = $conn->prepare($sql);
$ps->bind_param("i", $user_id);
$ps->execute();
$rs = $ps->get_result();
?>

<main class="container py-4 min-vh-75">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Academic Details</h1>
        <a href="../dashboard.php" class="btn btn-secondary">Back</a>
    </div>

    <?php if($student){ ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Enrolled Course &amp; Semester Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4"><strong>Course:</strong> <?php echo $student['course_name'] ? $student['course_name'] : 'Not Assigned'; ?></div>
                    <div class="col-md-4"><strong>Current Semester:</strong> <?php echo $student['semester']; ?></div>
                    <div class="col-md-4"><strong>Total Semesters:</strong> <?php echo $student['total_semesters']; ?></div>
                </div>
            </div>
        </div>
    <?php } ?>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">My Subjects</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped table-bordered mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>Subject Code</th>
                        <th>Subject Name</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Faculty</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($rs->num_rows == 0){ ?>
                        <tr>
                            <td colspan="5" class="text-center">No subjects found for your course and semester</td>
                        </tr>
                    <?php } ?>

                    <?php while($s = $rs->fetch_assoc()){ ?>
                        <tr>
                            <td><?php echo $s['subject_code']; ?></td>
                            <td><?php echo $s['subject_name']; ?></td>
                            <td><?php echo $s['course_name']; ?></td>
                            <td><?php echo $s['semester']; ?></td>
                            <td><?php echo $s['faculty_name'] ? $s['faculty_name'] : 'Not Assigned'; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php
$conn->close();
include_once "../../config/footer.php";
?>
