<?php
// Class Information Portal - Students Page
$page_title = "Students";
$current_page = "students";
include 'includes/data.php';
include 'includes/header.php';
?>

<main class="container">
    <section class="page-header">
        <h1>👥 Student Roster</h1>
        <p class="lead">Complete list of students enrolled in <?php echo $class_info['code']; ?></p>
        <div class="stats-inline">
            <span><strong>Total Students:</strong> <?php echo getStudentCount(); ?></span>
            <span><strong>Class Average GPA:</strong> <?php echo getClassAverageGPA(); ?></span>
        </div>
    </section>

    <section class="students-section">
        <div class="students-grid">
            <?php foreach ($students as $student): ?>
                <div class="student-card">
                    <div class="student-avatar">
                        <?php echo strtoupper(substr($student['name'], 0, 1)); ?>
                    </div>
                    <div class="student-info">
                        <h3><?php echo htmlspecialchars($student['name']); ?></h3>
                        <p class="student-email">📧 <?php echo htmlspecialchars($student['email']); ?></p>
                        <div class="student-details">
                            <span class="badge"><?php echo $student['major']; ?></span>
                            <span class="badge"><?php echo $student['year']; ?></span>
                        </div>
                        <div class="student-gpa">
                            <strong>GPA:</strong> 
                            <span class="gpa-value <?php echo $student['gpa'] >= 3.5 ? 'high-gpa' : ''; ?>">
                                <?php echo $student['gpa']; ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="major-distribution">
        <h2>Major Distribution</h2>
        <div class="distribution-grid">
            <?php
            // Calculate major distribution
            $majors = array_count_values(array_column($students, 'major'));
            arsort($majors);
            foreach ($majors as $major => $count):
                $percentage = round(($count / getStudentCount()) * 100);
            ?>
                <div class="distribution-item">
                    <div class="distribution-label">
                        <strong><?php echo $major; ?></strong>
                        <span><?php echo $count; ?> students (<?php echo $percentage; ?>%)</span>
                    </div>
                    <div class="distribution-bar">
                        <div class="distribution-fill" style="width: <?php echo $percentage; ?>%"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
