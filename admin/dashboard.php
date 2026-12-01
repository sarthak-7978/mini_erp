<?php
$base = "../";
$required_role = "admin";
include_once $base . "config/navbar.php";
require_once "../config/db.php";

$msg = "";
$totals = [
    "students" => 0,
    "faculty" => 0,
    "courses" => 0,
    "subjects" => 0,
    "notices" => 0
];
$notices_rs = null;
$conn = null;

try{
    $conn = get_connection();
    $sql = "SELECT
                (SELECT COUNT(*) FROM students) AS students,
                (SELECT COUNT(*) FROM faculty) AS faculty,
                (SELECT COUNT(*) FROM courses) AS courses,
                (SELECT COUNT(*) FROM subjects) AS subjects,
                (SELECT COUNT(*) FROM notices) AS notices";
    $ps = $conn->prepare($sql);
    $ps->execute();
    $totals = $ps->get_result()->fetch_assoc();

    $notices_rs = $conn->query("SELECT * FROM notices ORDER BY notice_date DESC, notice_id DESC LIMIT 5");
} catch(mysqli_sql_exception $se){
    $msg = "DB Error: " . $se->getMessage();
}
?>

<main class="container py-4 min-vh-75">
    <h1 class="h3 mb-4">Admin Dashboard</h1>

    <?php if($msg != ""){ ?>
        <p class="text-danger"><?php echo $msg; ?></p>
    <?php } ?>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-center h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Total Students</h5>
                </div>
                <div class="card-body">
                    <p class="fs-2 fw-bold text-primary mb-3"><?php echo $totals['students']; ?></p>
                    <a href="students/students.php" class="btn btn-outline-primary btn-sm">Manage Students</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Total Faculty</h5>
                </div>
                <div class="card-body">
                    <p class="fs-2 fw-bold text-success mb-3"><?php echo $totals['faculty']; ?></p>
                    <a href="faculty/faculty.php" class="btn btn-outline-success btn-sm">Manage Faculty</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center h-100">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Total Courses</h5>
                </div>
                <div class="card-body">
                    <p class="fs-2 fw-bold text-warning mb-3"><?php echo $totals['courses']; ?></p>
                    <a href="courses/courses.php" class="btn btn-outline-warning btn-sm">Manage Courses</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center h-100">
                <div class="card-header bg-info text-dark">
                    <h5 class="mb-0">Total Subjects</h5>
                </div>
                <div class="card-body">
                    <p class="fs-2 fw-bold text-info mb-3"><?php echo $totals['subjects']; ?></p>
                    <a href="subjects/subjects.php" class="btn btn-outline-info btn-sm">Manage Subjects</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Recent Notices (<?php echo $totals['notices']; ?>)</h5>
            <a href="notices/notices.php" class="btn btn-primary btn-sm">Manage Notices</a>
        </div>
        <div class="card-body">
            <table class="table table-striped table-bordered mb-0">
                <thead class="table-success">
                    <tr>
                        <th>Date</th>
                        <th>Title</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!$notices_rs || $notices_rs->num_rows == 0){ ?>
                        <tr>
                            <td colspan="3" class="text-center">No notices found</td>
                        </tr>
                    <?php } else { ?>
                        <?php while($n = $notices_rs->fetch_assoc()){ ?>
                            <tr>
                                <td><?php echo $n['notice_date']; ?></td>
                                <td><?php echo $n['title']; ?></td>
                                <td><?php echo $n['description']; ?></td>
                            </tr>
                        <?php } ?>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php
if($conn){
    $conn->close();
}
include_once "../config/footer.php";
?>
