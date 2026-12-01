<?php
$base = "../";
$required_role = "faculty";
include_once $base . "config/navbar.php";
require_once "../config/db.php";

$user_id = $_SESSION['user_id'];
$conn = get_connection();

$sql = "SELECT * FROM faculty WHERE user_id = ?";
$ps = $conn->prepare($sql);
$ps->bind_param("i", $user_id);
$ps->execute();
$faculty = $ps->get_result()->fetch_assoc();

$subjects_rs = null;
$total_students = 0;

if($faculty){
    $sql = "SELECT s.*, c.course_name
            FROM subjects s
            LEFT JOIN courses c ON c.course_id = s.course_id
            WHERE s.faculty_id = ?
            ORDER BY c.course_name, s.semester, s.subject_code";
    $ps = $conn->prepare($sql);
    $ps->bind_param("i", $faculty['faculty_id']);
    $ps->execute();
    $subjects_rs = $ps->get_result();

    $sql = "SELECT COUNT(DISTINCT st.student_id) AS total
            FROM students st
            JOIN subjects s ON s.course_id = st.course_id AND s.semester = st.semester
            WHERE s.faculty_id = ?";
    $ps = $conn->prepare($sql);
    $ps->bind_param("i", $faculty['faculty_id']);
    $ps->execute();
    $total_students = $ps->get_result()->fetch_assoc()['total'];
}

$notices_rs = $conn->query("SELECT * FROM notices ORDER BY notice_date DESC, notice_id DESC LIMIT 5");
?>

<main class="container py-4 min-vh-75">
    <h1 class="h3 mb-4">Faculty Dashboard</h1>

    <?php if(!$faculty){ ?>
        <p class="text-danger">Faculty profile not found.</p>
    <?php } else { ?>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card text-center h-100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Faculty Profile</h5>
                    </div>
                    <div class="card-body">
                        <p class="fs-5 fw-bold mb-1"><?php echo $faculty['faculty_name']; ?></p>
                        <p class="text-muted mb-0"><?php echo $faculty['department']; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center h-100">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Assigned Subjects</h5>
                    </div>
                    <div class="card-body">
                        <p class="fs-2 fw-bold text-success mb-0"><?php echo $subjects_rs ? $subjects_rs->num_rows : 0; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center h-100">
                    <div class="card-header bg-info text-dark">
                        <h5 class="mb-0">Total Students</h5>
                    </div>
                    <div class="card-body">
                        <p class="fs-2 fw-bold text-info mb-0"><?php echo $total_students; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">My Assigned Subjects</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped table-bordered mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>Subject Code</th>
                            <th>Subject Name</th>
                            <th>Course</th>
                            <th>Semester</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!$subjects_rs || $subjects_rs->num_rows == 0){ ?>
                            <tr>
                                <td colspan="5" class="text-center">No subjects assigned</td>
                            </tr>
                        <?php } else { ?>
                            <?php while($s = $subjects_rs->fetch_assoc()){ ?>
                                <tr>
                                    <td><?php echo $s['subject_code']; ?></td>
                                    <td><?php echo $s['subject_name']; ?></td>
                                    <td><?php echo $s['course_name']; ?></td>
                                    <td><?php echo $s['semester']; ?></td>
                                    <td>
                                        <a href="students/students.php?subject_id=<?php echo $s['subject_id']; ?>" class="btn btn-primary btn-sm">Students</a>
                                        <a href="attendance/attendance.php?subject_id=<?php echo $s['subject_id']; ?>" class="btn btn-success btn-sm">Attendance</a>
                                        <a href="marks/marks.php?subject_id=<?php echo $s['subject_id']; ?>" class="btn btn-warning btn-sm">Marks</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Notices</h5>
                <a href="notices/notices.php" class="btn btn-primary btn-sm">View All</a>
            </div>
            <div class="card-body">
                <table class="table table-striped table-bordered mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>Date</th>
                            <th>Title</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($notices_rs->num_rows == 0){ ?>
                            <tr>
                                <td colspan="3" class="text-center">No notices found</td>
                            </tr>
                        <?php } ?>
                        <?php while($n = $notices_rs->fetch_assoc()){ ?>
                            <tr>
                                <td><?php echo $n['notice_date']; ?></td>
                                <td><?php echo $n['title']; ?></td>
                                <td><?php echo $n['description']; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php } ?>
</main>

<?php
$conn->close();
include_once "../config/footer.php";
?>
