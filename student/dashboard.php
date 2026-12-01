<?php
$base = "../";
$required_role = "student";
include_once $base . "config/navbar.php";
require_once "../config/db.php";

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

$notices_rs = $conn->query("SELECT * FROM notices ORDER BY notice_date DESC, notice_id DESC LIMIT 5");
?>

<main class="container py-4 min-vh-75">
    <h1 class="h3 mb-4">Student Dashboard</h1>

    <?php if(!$student){ ?>
        <p class="text-danger">Student profile not found.</p>
    <?php } else { ?>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Personal Profile</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered mb-0">
                            <tr>
                                <th>Roll No</th>
                                <td><?php echo $student['roll_no']; ?></td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td><?php echo $student['student_name']; ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?php echo $student['email']; ?></td>
                            </tr>
                            <tr>
                                <th>Mobile</th>
                                <td><?php echo $student['mobile']; ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Course &amp; Semester Details</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><strong>Enrolled Course:</strong> <?php echo $student['course_name'] ? $student['course_name'] : 'Not Assigned'; ?></p>
                        <p class="mb-2"><strong>Current Semester:</strong> <?php echo $student['semester']; ?></p>
                        <p class="mb-3"><strong>Total Semesters:</strong> <?php echo $student['total_semesters']; ?></p>
                        <a href="subjects/subjects.php" class="btn btn-primary btn-sm">Academic Details</a>
                        <a href="attendance/attendance.php" class="btn btn-success btn-sm">Attendance</a>
                        <a href="marks/marks.php" class="btn btn-warning btn-sm">Results</a>
                    </div>
                </div>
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
